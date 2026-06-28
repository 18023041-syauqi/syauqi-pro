<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * VALE — the assistant's voice. Picks time-appropriate greetings and
 * status lines, all sourced from app/Data/AppContent.php (content_v2.md).
 */
class Vale
{
    /**
     * Time-of-day slot key used by greeting content + mood time_of_day.
     */
    public static function slot(?Carbon $now = null): string
    {
        $h = ($now ?? Carbon::now(config('app.timezone')))->hour;

        return match (true) {
            $h >= 5  && $h < 9   => 'morning',
            $h >= 9  && $h < 12  => 'forenoon',
            $h >= 12 && $h < 15  => 'midday',
            $h >= 15 && $h < 18  => 'afternoon',
            $h >= 18 && $h < 21  => 'evening',
            $h >= 21 && $h < 24  => 'night',
            default              => 'latenight',
        };
    }

    /**
     * mood_checkins.time_of_day enum: morning|midday|afternoon|evening|night
     */
    public static function moodTimeOfDay(?Carbon $now = null): string
    {
        return match (self::slot($now)) {
            'morning'           => 'morning',
            'forenoon', 'midday'=> 'midday',
            'afternoon'         => 'afternoon',
            'evening'           => 'evening',
            default             => 'night',
        };
    }

    /**
     * A greeting line for the current slot. Rotates daily so it feels fresh
     * but stays stable within a day.
     */
    public static function greeting(?Carbon $now = null): string
    {
        $now ??= Carbon::now(config('app.timezone'));
        $lines = app_content('greeting.' . self::slot($now), []);

        if (! $lines) {
            return 'Hei, Syauqi.';
        }

        return $lines[(int) $now->dayOfYear % count($lines)];
    }

    /**
     * One-line VALE status for the sidebar, reacting to today's state.
     */
    public static function status(?int $energy = null, int $overdue = 0, int $todayCount = 0): string
    {
        if ($overdue > 0) {
            return "Ada {$overdue} yang lewat deadline. Lo tau apa yang harus dilakukan.";
        }
        if ($energy !== null && $energy <= 2) {
            return 'Gue lihat lo lagi berat. Satu langkah. Cuma satu.';
        }
        if ($todayCount === 0) {
            return 'Lo bangun. Bagus. Sekarang pilih satu hal.';
        }

        return "{$todayCount} hal hari ini. Satu-satu aja.";
    }
}
