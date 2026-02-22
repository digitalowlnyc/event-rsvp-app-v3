<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'image_path',
        'starts_at',
        'ends_at',
        'location',
        'capacity',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Event $event) {
            if (empty($event->slug)) {
                $event->slug = static::generateUniqueSlug($event->title);
            }
        });
    }

    public static function generateUniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rsvps()
    {
        return $this->hasMany(Rsvp::class);
    }

    public function confirmedRsvps()
    {
        return $this->rsvps()->where('status', 'going')->where('is_waitlisted', false);
    }

    public function waitlistedRsvps()
    {
        return $this->rsvps()->where('is_waitlisted', true)->orderBy('waitlisted_at');
    }

    public function getConfirmedCountAttribute(): int
    {
        return $this->confirmedRsvps()->count();
    }

    public function getSpotsRemainingAttribute(): ?int
    {
        if ($this->capacity === null) {
            return null;
        }
        return max(0, $this->capacity - $this->confirmed_count);
    }

    public function getIsAtCapacityAttribute(): bool
    {
        if ($this->capacity === null) {
            return false;
        }
        return $this->confirmed_count >= $this->capacity;
    }

    public function getRsvpCountsAttribute(): array
    {
        return [
            'going' => $this->rsvps()->where('status', 'going')->where('is_waitlisted', false)->count(),
            'maybe' => $this->rsvps()->where('status', 'maybe')->count(),
            'interested' => $this->rsvps()->where('status', 'interested')->count(),
            'not_going' => $this->rsvps()->where('status', 'not_going')->count(),
            'waitlisted' => $this->rsvps()->where('is_waitlisted', true)->count(),
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>=', now());
    }

    public function scopePast($query)
    {
        return $query->where('starts_at', '<', now());
    }
}
