<?php

namespace App\Http\Controllers;

use App\Models\LearningActivity;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Stores a signed-in user's saved, viewed and finished Learning Hub items. Only public items
 * (topics, library resources, activities and glossary words) can be recorded, and only links to
 * Cognitia's own public pages or to https addresses are accepted.
 */
class LearningProgressController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['add', 'remove'])],
            'kind' => ['required', Rule::in(LearningActivity::KINDS)],
            'type' => ['required', Rule::in(LearningActivity::ITEM_TYPES)],
            'key' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/'],
            'title' => ['nullable', 'string', 'max:200'],
            'url' => ['nullable', 'string', 'max:500', function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                if (! $this->isPublicLink((string) $value, $request->getSchemeAndHttpHost())) {
                    $fail(__('Only public Learning Hub pages and https links can be saved.'));
                }
            }],
        ]);

        /** @var User $user */
        $user = $request->user();
        $identity = ['kind' => $validated['kind'], 'item_type' => $validated['type'], 'item_key' => $validated['key']];

        if ($validated['action'] === 'remove') {
            $user->learningActivities()->where($identity)->delete();

            return response()->json(['ok' => true]);
        }

        $user->learningActivities()->updateOrCreate($identity, ['title' => $validated['title'] ?? null, 'url' => $validated['url'] ?? null])->touch();

        if ($validated['kind'] === 'viewed') {
            $keep = $user->learningActivities()->where('kind', 'viewed')->latest('updated_at')->limit(LearningActivity::RECENT_LIMIT)->pluck('id');
            $user->learningActivities()->where('kind', 'viewed')->whereNotIn('id', $keep)->delete();
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Whether a link points at a public Learning Hub page on this site, or at an https page elsewhere.
     */
    private function isPublicLink(string $url, string $host): bool
    {
        $path = str_starts_with($url, $host) ? substr($url, strlen($host)) : $url;

        return preg_match('#^/learn(/|$|\?|\#)#', $path) === 1 || str_starts_with($url, 'https://');
    }
}
