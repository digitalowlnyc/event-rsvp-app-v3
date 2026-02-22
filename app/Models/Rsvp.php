<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rsvp extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'first_name',
        'last_initial',
        'email',
        'status',
        'session_token',
        'login_token',
        'login_token_expires_at',
        'is_waitlisted',
        'waitlisted_at',
    ];

    protected function casts(): array
    {
        return [
            'is_waitlisted' => 'boolean',
            'waitlisted_at' => 'datetime',
            'login_token_expires_at' => 'datetime',
        ];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->first_name . ' ' . strtoupper($this->last_initial) . '.';
    }

    public function generateSessionToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->update(['session_token' => $token]);
        return $token;
    }

    public function generateLoginToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->update([
            'login_token' => hash('sha256', $token),
            'login_token_expires_at' => now()->addMinutes(30),
        ]);
        return $token;
    }

    public static function findByLoginToken(string $token): ?self
    {
        return static::where('login_token', hash('sha256', $token))
            ->where('login_token_expires_at', '>', now())
            ->first();
    }

    public function clearLoginToken(): void
    {
        $this->update([
            'login_token' => null,
            'login_token_expires_at' => null,
        ]);
    }

    public static function findBySessionToken(string $token, int $eventId): ?self
    {
        return static::where('session_token', $token)
            ->where('event_id', $eventId)
            ->first();
    }

    public static function findByEmail(string $email, int $eventId): ?self
    {
        return static::where('email', $email)
            ->where('event_id', $eventId)
            ->first();
    }

    public function promoteFromWaitlist(): bool
    {
        if (!$this->is_waitlisted) {
            return false;
        }

        $event = $this->event;
        if ($event->is_at_capacity) {
            return false;
        }

        $this->update([
            'is_waitlisted' => false,
            'waitlisted_at' => null,
            'status' => 'going',
        ]);

        return true;
    }

    public function scopeForEvent($query, int $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'going')->where('is_waitlisted', false);
    }

    public function scopeWaitlisted($query)
    {
        return $query->where('is_waitlisted', true)->orderBy('waitlisted_at');
    }
}
