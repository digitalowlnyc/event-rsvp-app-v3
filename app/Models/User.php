<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_organizer',
        'magic_link_token',
        'magic_link_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'magic_link_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'magic_link_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_organizer' => 'boolean',
        ];
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function generateMagicLinkToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->update([
            'magic_link_token' => hash('sha256', $token),
            'magic_link_expires_at' => now()->addMinutes(15),
        ]);
        return $token;
    }

    public static function findByMagicLinkToken(string $token): ?self
    {
        return static::where('magic_link_token', hash('sha256', $token))
            ->where('magic_link_expires_at', '>', now())
            ->first();
    }

    public function clearMagicLinkToken(): void
    {
        $this->update([
            'magic_link_token' => null,
            'magic_link_expires_at' => null,
        ]);
    }
}
