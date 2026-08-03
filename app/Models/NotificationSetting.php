<?php

namespace App\Models;

use App\Support\NotificationSchedule;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $fillable = [
        'notifications_enabled',
        'prompt_on_load',
        'auto_weekly_pembangunan_enabled',
        'auto_weekly_pembangunan_day',
        'auto_weekly_pembangunan_time',
        'auto_routine_reminder_enabled',
        'auto_routine_reminder_time',
        'default_target_audience',
        'default_click_action_url',
        'default_icon_url',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'notifications_enabled' => 'bool',
            'prompt_on_load' => 'bool',
            'auto_weekly_pembangunan_enabled' => 'bool',
            'auto_weekly_pembangunan_day' => 'integer',
            'auto_routine_reminder_enabled' => 'bool',
        ];
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create(self::defaultAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'notifications_enabled' => true,
            'prompt_on_load' => true,
            'auto_weekly_pembangunan_enabled' => true,
            'auto_weekly_pembangunan_day' => NotificationSchedule::DEFAULT_WEEKLY_PEMBANGUNAN_DAY,
            'auto_weekly_pembangunan_time' => '09:00',
            'auto_routine_reminder_enabled' => true,
            'auto_routine_reminder_time' => '08:00',
            'default_target_audience' => PushNotification::AUDIENCE_ALL,
            'default_click_action_url' => 'home',
            'default_icon_url' => null,
        ];
    }
}
