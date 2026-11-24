<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Switches the interface between Bahasa Malaysia and English. The choice is saved on the
 * account when someone is signed in, and in a long-lived cookie for every visitor.
 */
class LocaleController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(SetLocale::SUPPORTED)],
        ]);

        $request->user()?->forceFill(['locale' => $validated['locale']])->save();

        return redirect()->back()->withCookie(cookie()->forever(SetLocale::COOKIE, $validated['locale']));
    }
}
