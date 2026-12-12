<?php

namespace App\Support;

/** Locale-aware presentation helpers for the student learning area. */
class LearningFormatter
{
    public static function duration(?int $seconds, bool $long = true): string
    {
        $seconds = max(0, (int) $seconds);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        if (! $long) {
            $remainingSeconds = $seconds % 60;

            return $hours > 0
                ? sprintf('%d:%02d:%02d', $hours, $minutes, $remainingSeconds)
                : sprintf('%d:%02d', $minutes, $remainingSeconds);
        }

        if ($hours > 0) {
            return $minutes > 0
                ? __(sprintf('learning.duration.%s', $hours === 1 ? 'hour' : 'hours'), ['count' => $hours]).' '.__(sprintf('learning.duration.%s', $minutes === 1 ? 'minute' : 'minutes'), ['count' => $minutes])
                : __(sprintf('learning.duration.%s', $hours === 1 ? 'hour' : 'hours'), ['count' => $hours]);
        }

        return __(sprintf('learning.duration.%s', max($minutes, 1) === 1 ? 'minute' : 'minutes'), ['count' => max($minutes, 1)]);
    }
}
