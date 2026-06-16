<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PushNotification extends Model
{
    public const AUDIENCE_ALL = 'all';

    public const AUDIENCE_AUTHENTICATED = 'authenticated';

    public const AUDIENCE_ADMINS = 'admins';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_QUEUED = 'queued';

    public const STATUS_SENT = 'sent';

    public const STATUS_PARTIAL = 'partial';

    public const STATUS_FAILED = 'failed';

    public const TYPE_MANUAL = 'manual';

    public const TYPE_WEEKLY_PEMBANGUNAN = 'weekly_pembangunan';

    public const TYPE_ROUTINE_H1 = 'routine_h1';

    protected $fillable = [
        'created_by_user_id',
        'title',
        'body',
        'image_url',
        'click_action_url',
        'target_audience',
        'status',
        'scheduled_at',
        'queued_at',
        'sent_at',
        'total_recipients',
        'success_count',
        'failure_count',
        'last_error',
        'payload',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'queued_at' => 'datetime',
            'sent_at' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * @return array<string, string>
     */
    public static function audienceOptions(): array
    {
        return [
            self::AUDIENCE_ALL => 'Semua perangkat aktif',
            self::AUDIENCE_AUTHENTICATED => 'Hanya pengguna yang login',
            self::AUDIENCE_ADMINS => 'Hanya admin',
        ];
    }

    public function scopeDueForDispatch(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_SCHEDULED)
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now());
    }
}
