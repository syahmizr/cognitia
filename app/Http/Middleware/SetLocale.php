<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the interface language for each request: the signed-in user's saved choice,
 * then the visitor's cookie, then the browser's preferred language, and finally Malay.
 */
class SetLocale
{
    /**
     * The interface languages Cognitia offers.
     */
    public const SUPPORTED = ['ms', 'en'];

    /**
     * Name of the cookie that remembers a visitor's choice.
     */
    public const COOKIE = 'locale';

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = self::resolve($request);

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }

    /**
     * Work out the language for a request.
     */
    public static function resolve(Request $request): string
    {
        $candidates = [
            $request->user()?->locale,
            $request->cookie(self::COOKIE),
            self::prefersEnglish($request) ? 'en' : null,
        ];

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && in_array($candidate, self::SUPPORTED, true)) {
                return $candidate;
            }
        }

        $fallback = config('app.interface_locale');

        return is_string($fallback) && in_array($fallback, self::SUPPORTED, true) ? $fallback : 'ms';
    }

    /**
     * True when the browser lists English ahead of Malay (or lists only English).
     */
    private static function prefersEnglish(Request $request): bool
    {
        foreach ($request->getLanguages() as $language) {
            $primary = strtolower(substr($language, 0, 2));

            if ($primary === 'ms') {
                return false;
            }

            if ($primary === 'en') {
                return true;
            }
        }

        return false;
    }
}
