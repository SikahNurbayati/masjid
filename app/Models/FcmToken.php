<?php

namespace App\Models;

use App\Support\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FcmToken extends Model
{
    protected $fillable = [
        'user_id',
        'token',
        'token_hash',
        'user_agent',
        'platform',
        'is_active',
        'last_seen_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'bool',
            'last_seen_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForAudience(Builder $query, string $audience): Builder
    {
        return match ($audience) {
            PushNotification::AUDIENCE_AUTHENTICATED => $query->whereNotNull('user_id'),
            PushNotification::AUDIENCE_ADMINS => $query->whereHas('user', fn (Builder $userQuery): Builder => $userQuery->whereIn('role', UserRole::panelRoles())),
            default => $query,
        };
    }

    public static function hashToken(string $token): string
    {
        return hash('sha256', trim($token));
    }
}
