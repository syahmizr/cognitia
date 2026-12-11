<?php

namespace App\Http\Controllers;

use App\Models\LearningResource;
use App\Models\User;
use App\Support\LearningHub;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * The public Learning Hub. Anyone can read it without an account; only the "try it in
 * Cognitia" links lead into the private, signed-in part of the application.
 */
class LearningHubController extends Controller
{
    /**
     * For each section, the private feature it naturally leads to: the route a signed-in member
     * opens, the button label, and the reason an account is needed.
     *
     * @var array<string, array{0: string, 1: string, 2: string}>
     */
    private const ACCOUNT_STEPS = [
        'child-development' => ['child.create', 'Create your child\'s profile', 'Keep your child\'s development, appointments and notes in one private place.'],
        'what-have-you-noticed' => ['observations.create', 'Write down what you notice', 'Record observations with the date and setting, and invite a caregiver or teacher to add their own.'],
        'understanding-screening' => ['screening.create', 'Start the M-CHAT-R screening', 'For children aged 16 to 30 months. The answers are saved to your child\'s private record.'],
        'what-happens-next' => ['support.index', 'Find professional support', 'Find Klinik Kesihatan and hospitals near you, grouped by step.'],
        'family-learning' => ['child.members', 'Invite family and educators', 'Let a grandparent, caregiver or teacher record what they see, separately from you.'],
    ];

    /**
     * The hub's front page with every section and a search box.
     */
    public function index(): View
    {
        return view('learn.index', [
            'sections' => LearningHub::sections(),
            'searchIndex' => LearningHub::searchIndex(),
            'journeys' => LearningHub::journeys(),
            'quickFacts' => LearningHub::quickFacts(),
            'glossary' => LearningHub::glossary(),
            'checkedOn' => LearningHub::CHECKED_ON,
        ]);
    }

    /**
     * One section with all of its articles.
     */
    public function show(Request $request, string $section): View
    {
        $current = LearningHub::section($section);
        abort_if($current === null, 404);

        $slugs = LearningHub::slugs();
        $position = array_search($section, $slugs, true);

        return view('learn.show', [
            'section' => $current,
            'sections' => LearningHub::sections(),
            'sources' => LearningHub::sources(),
            'searchIndex' => LearningHub::searchIndex(),
            'nextSection' => LearningHub::section($current['next']),
            'previousSection' => $position > 0 ? LearningHub::section($slugs[$position - 1]) : null,
            'accountStep' => $this->accountStep($section, $request->user()),
            'developmentResources' => $section === 'child-development'
                ? LearningResource::query()->published()->where('collection', LearningResource::CHILD_DEVELOPMENT)->get()
                : collect(),
            'checkedOn' => LearningHub::CHECKED_ON,
        ]);
    }

    /**
     * Where the section's "try it in Cognitia" button goes. Visitors are asked to create an
     * account; signed-in members go to the feature if their role allows it, or to Home.
     *
     * @return array{url: string, label: string, text: string, needsAccount: bool}|null
     */
    private function accountStep(string $section, ?User $user): ?array
    {
        if (! isset(self::ACCOUNT_STEPS[$section])) {
            return null;
        }

        [$route, $label, $text] = self::ACCOUNT_STEPS[$section];

        $url = match (true) {
            $user === null => route('register'),
            $user->isAdmin() => route('admin.dashboard'),
            $user->activeMembership?->isParent() ?? false => route($route),
            $route === 'observations.create' && $user->activeMembership !== null => route($route),
            default => route('dashboard'),
        };

        return ['url' => $url, 'label' => __($label), 'text' => __($text), 'needsAccount' => $user === null];
    }
}
