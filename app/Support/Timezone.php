<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Converts dates to the logged-in user's timezone for display.
 *
 * Replaces jamesmills/laravel-timezone (abandoned, no Laravel 11+ support)
 * with the same public API: convertToLocal() and convertFromLocal().
 * The IP geolocation that package did on every login is intentionally dropped.
 */
class Timezone
{
    public function convertToLocal(?CarbonInterface $date, ?string $format = null, bool $formatTimezone = false, ?bool $enableTranslation = null): string
    {
        if ($date === null) {
            return __('Empty');
        }

        $enableTranslation ??= (bool) config('timezone.enableTranslation', false);
        $date = $date->copy()->setTimezone($this->userTimezone());
        $format ??= config('timezone.format', 'l, F jS Y, g:i A T');

        $formatted = $enableTranslation ? $date->translatedFormat($format) : $date->format($format);

        return $formatTimezone ? $formatted.' '.$this->formatTimezone($date) : $formatted;
    }

    public function convertFromLocal($date): Carbon
    {
        return Carbon::parse($date, $this->userTimezone())->setTimezone('UTC');
    }

    protected function userTimezone(): string
    {
        return auth()->user()?->timezone ?: config('app.timezone');
    }

    private function formatTimezone(CarbonInterface $date): string
    {
        $parts = explode('/', $date->format('e'));

        if (count($parts) > 1) {
            return str_replace('_', ' ', $parts[1]).', '.$parts[0];
        }

        return str_replace('_', ' ', $parts[0]);
    }
}
