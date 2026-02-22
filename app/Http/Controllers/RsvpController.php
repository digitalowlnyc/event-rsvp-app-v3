<?php

namespace App\Http\Controllers;

use App\Mail\RsvpLoginMail;
use App\Models\Event;
use App\Models\Rsvp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class RsvpController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_initial' => 'required|string|size:1|alpha',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:going,maybe,interested,not_going',
        ]);

        // Check if user already has an RSVP via email
        if (!empty($validated['email'])) {
            $existingRsvp = Rsvp::findByEmail($validated['email'], $event->id);
            if ($existingRsvp) {
                return back()->withErrors([
                    'email' => 'You have already RSVP\'d to this event. Check your email to update your response.',
                ]);
            }
        }

        // Determine if user should be waitlisted
        $isWaitlisted = false;
        $waitlistedAt = null;

        if ($validated['status'] === 'going' && $event->is_at_capacity) {
            $isWaitlisted = true;
            $waitlistedAt = now();
        }

        // Create RSVP
        $rsvp = Rsvp::create([
            'event_id' => $event->id,
            'first_name' => $validated['first_name'],
            'last_initial' => strtoupper($validated['last_initial']),
            'email' => $validated['email'] ?? null,
            'status' => $validated['status'],
            'is_waitlisted' => $isWaitlisted,
            'waitlisted_at' => $waitlistedAt,
        ]);

        // Generate session token for cookie-based updates
        $sessionToken = $rsvp->generateSessionToken();

        $cookieName = 'rsvp_' . $event->id;
        $cookie = Cookie::make($cookieName, $sessionToken, 60 * 24 * 365); // 1 year

        $message = $isWaitlisted
            ? 'You\'ve been added to the waitlist! We\'ll notify you if a spot opens up.'
            : 'Your RSVP has been recorded. Thank you!';

        return back()
            ->with('success', $message)
            ->with('rsvp', $rsvp->toArray())
            ->withCookie($cookie);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_initial' => 'required|string|size:1|alpha',
            'status' => 'required|in:going,maybe,interested,not_going',
        ]);

        // Find existing RSVP via cookie or session
        $rsvp = $this->findUserRsvp($request, $event);

        if (!$rsvp) {
            return back()->withErrors(['general' => 'Unable to find your RSVP. Please submit a new one.']);
        }

        $wasGoing = $rsvp->status === 'going' && !$rsvp->is_waitlisted;
        $isNowGoing = $validated['status'] === 'going';

        $updateData = [
            'first_name' => $validated['first_name'],
            'last_initial' => strtoupper($validated['last_initial']),
            'status' => $validated['status'],
        ];

        // Handle waitlist logic
        if ($isNowGoing && !$wasGoing) {
            if ($event->is_at_capacity && !$rsvp->is_waitlisted) {
                $updateData['is_waitlisted'] = true;
                $updateData['waitlisted_at'] = now();
            }
        } elseif (!$isNowGoing && $rsvp->is_waitlisted) {
            $updateData['is_waitlisted'] = false;
            $updateData['waitlisted_at'] = null;
        }

        $rsvp->update($updateData);

        // If someone left "going", promote from waitlist
        if ($wasGoing && !$isNowGoing) {
            $this->promoteNextFromWaitlist($event);
        }

        return back()->with('success', 'Your RSVP has been updated!');
    }

    public function requestLoginLink(Request $request, string $slug): RedirectResponse
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $rsvp = Rsvp::findByEmail($validated['email'], $event->id);

        if ($rsvp) {
            $token = $rsvp->generateLoginToken();
            Mail::to($rsvp->email)->send(new RsvpLoginMail($rsvp, $token));
        }

        // Always show success to prevent email enumeration
        return back()->with('status', 'If you\'ve RSVP\'d with this email, we\'ve sent you a link to update your response.');
    }

    public function verifyLoginToken(Request $request, string $slug, string $token): RedirectResponse
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $rsvp = Rsvp::findByLoginToken($token);

        if (!$rsvp || $rsvp->event_id !== $event->id) {
            return redirect()->route('events.public', $slug)
                ->with('error', 'This link is invalid or has expired. Please request a new one.');
        }

        $rsvp->clearLoginToken();

        // Set session token cookie
        $sessionToken = $rsvp->generateSessionToken();
        $cookieName = 'rsvp_' . $event->id;
        $cookie = Cookie::make($cookieName, $sessionToken, 60 * 24 * 365);

        return redirect()->route('events.public', $slug)
            ->with('success', 'You can now update your RSVP!')
            ->with('rsvp', $rsvp->toArray())
            ->withCookie($cookie);
    }

    public function getUserRsvp(Request $request, string $slug): \Illuminate\Http\JsonResponse
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $rsvp = $this->findUserRsvp($request, $event);

        return response()->json([
            'rsvp' => $rsvp,
        ]);
    }

    private function findUserRsvp(Request $request, Event $event): ?Rsvp
    {
        $cookieName = 'rsvp_' . $event->id;
        $sessionToken = $request->cookie($cookieName);

        if ($sessionToken) {
            return Rsvp::findBySessionToken($sessionToken, $event->id);
        }

        return null;
    }

    private function promoteNextFromWaitlist(Event $event): void
    {
        if ($event->is_at_capacity) {
            return;
        }

        $nextInLine = $event->waitlistedRsvps()->first();

        if ($nextInLine) {
            $nextInLine->promoteFromWaitlist();

            // TODO: Send notification email to promoted user if they have email
            // if ($nextInLine->email) {
            //     Mail::to($nextInLine->email)->send(new WaitlistPromotedMail($nextInLine));
            // }
        }
    }
}
