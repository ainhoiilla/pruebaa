<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginAttempt extends Model
{
    protected $fillable = [
        'email',
        'ip_address',
        'attempts',
        'blocked',
        'blocked_at',
    ];

    protected $casts = [
        'blocked' => 'boolean',
        'blocked_at' => 'datetime',
    ];

    /**
     * Registrar un intento fallido de login.
     * Bloquea la IP si se superan los intentos máximos.
     */
    public static function registerFailedAttempt(string $email, string $ipAddress, int $maxAttempts = 4): self
    {
        $record = self::firstOrCreate(
            ['email' => strtolower($email), 'ip_address' => $ipAddress],
            ['attempts' => 0]
        );

        $record->increment('attempts');

        if ($record->attempts >= $maxAttempts) {
            $record->update([
                'blocked' => true,
                'blocked_at' => now(),
            ]);
        }

        return $record;
    }

    /**
     * Resetear los intentos tras un login exitoso.
     */
    public static function resetAttempts(string $email, string $ipAddress): void
    {
        self::where('email', strtolower($email))
            ->where('ip_address', $ipAddress)
            ->update(['attempts' => 0, 'blocked' => false, 'blocked_at' => null]);
    }

    /**
     * Comprobar si una IP está bloqueada para un email dado.
     */
    public static function isBlocked(string $email, string $ipAddress): bool
    {
        return self::where('email', strtolower($email))
            ->where('ip_address', $ipAddress)
            ->where('blocked', true)
            ->exists();
    }

    /**
     * Comprobar si una IP está bloqueada (independientemente del email).
     */
    public static function isIpBlocked(string $ipAddress): bool
    {
        return self::where('ip_address', $ipAddress)
            ->where('blocked', true)
            ->exists();
    }
}
