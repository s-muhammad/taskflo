<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationCode extends Model
{
    public const CHANNEL_PHONE = 'phone';

    public const CHANNEL_EMAIL = 'email';

    protected $fillable = [
        'token',
        'identifier',
        'channel',
        'code',
        'type',
        'data',
        'expires_at',
    ];

    protected $casts = [
        'data' => 'array',
        'expires_at' => 'datetime',
    ];

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
}
