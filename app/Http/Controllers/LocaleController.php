<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Localization\LanguageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;

class LocaleController extends Controller
{
    public function __construct(
        private readonly LanguageService $languages,
        private readonly UserRepositoryInterface $users
    ) {}

    /**
     * Change the current user's interface language.
     */
    public function update(Request $request): RedirectResponse
    {
        // 1. Validate the requested locale.
        $validated = $request->validate([
            'locale' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9_-]+$/',
                'in:vi,en'
            ],
        ]);

        // 2. Find the installed language.
        $language = $this->languages->findByLocale(
            $validated['locale']
        );

        // 3. Only active languages can be selected.
        if (! $language || ! $language->is_active) {
            throw ValidationException::withMessages([
                'locale' => __('flash.errors.locale_unavailable'),
            ]);
        }

        // 4. Save language for authenticated users.
        $user = $request->user();

        if ($user) {
            $this->users->update($user, [
                'preferred_locale' => $language->locale,
            ]);
        } else {
            // 5. Save language for guests in session.
            $request->session()->put(
                'locale',
                $language->locale
            );
        }

        // 6. Apply the new locale to the current request.
        App::setLocale($language->locale);
        Carbon::setLocale($language->locale);

        return redirect()->back()->with(
            'success',
            __('flash.locale.updated', [
                'language' => $language->native_name,
            ])
        );
    }
}
