<?php

namespace App\Http\Middleware;

use App\Services\Localization\LocaleResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function __construct(
        private readonly LocaleResolver $locales
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $sessionLocale = $request->hasSession()
            ? $request->session()->get('locale')
            : null;

        $locale = $this->locales->forRequest($user, $sessionLocale);

        App::setLocale($locale);
        Carbon::setLocale($locale);

        // A guest's selected locale must survive the next request. Authenticated
        // users persist their choice in users.preferred_locale instead.
        if (! $user && $request->hasSession()) {
            $request->session()->put('locale', $locale);
        }

        return $next($request);
    }
}
