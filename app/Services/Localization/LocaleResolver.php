<?php

namespace App\Services\Localization;

use App\Models\Language;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Resolves the application locale consistently for web requests and notifications.
 *
 * Priority:
 *  - authenticated user: active preferred locale;
 *  - guest: active session locale;
 *  - active database default language;
 *  - configured application locale;
 *  - configured fallback locale.
 */
class LocaleResolver
{
    public function forRequest(?User $user, ?string $sessionLocale = null): string
    {
        return $this->resolve(
            $user?->preferred_locale,
            $user ? null : $sessionLocale
        );
    }

    public function forUser(User $user): string
    {
        return $this->resolve($user->preferred_locale);
    }

    public function resolve(?string $preferredLocale = null, ?string $sessionLocale = null): string
    {
        foreach ([$preferredLocale, $sessionLocale] as $candidate) {
            if ($this->isActive($candidate)) {
                return $candidate;
            }
        }

        if ($default = $this->activeDefaultLocale()) {
            return $default;
        }

        foreach ([config('app.locale'), config('app.fallback_locale'), 'en'] as $candidate) {
            if ($this->hasCatalog($candidate)) {
                return $candidate;
            }
        }

        return 'en';
    }

    private function isActive(?string $locale): bool
    {
        if (! $this->isValidLocale($locale)) {
            return false;
        }

        try {
            if (Schema::hasTable('languages')) {
                return Language::query()
                    ->where('locale', $locale)
                    ->where('is_active', true)
                    ->exists();
            }
        } catch (Throwable) {
            // During installation or a database outage, fall back to local language files.
        }

        return $this->hasCatalog($locale);
    }

    private function activeDefaultLocale(): ?string
    {
        try {
            if (! Schema::hasTable('languages')) {
                return null;
            }

            $default = Language::query()
                ->where('is_active', true)
                ->where('is_default', true)
                ->value('locale');

            if ($this->isValidLocale($default)) {
                return $default;
            }

            $firstActive = Language::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->value('locale');

            return $this->isValidLocale($firstActive) ? $firstActive : null;
        } catch (Throwable) {
            return null;
        }
    }

    private function hasCatalog(?string $locale): bool
    {
        if (! $this->isValidLocale($locale)) {
            return false;
        }

        return is_dir(lang_path($locale)) || is_file(lang_path($locale.'.json'));
    }

    private function isValidLocale(?string $locale): bool
    {
        return is_string($locale)
            && $locale !== ''
            && preg_match('/^[A-Za-z0-9_-]{2,20}$/', $locale) === 1;
    }
}
