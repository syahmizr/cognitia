<?php

namespace App\Http\Controllers;

use App\Enums\ActivityArea;
use App\Enums\ResourceCategory;
use App\Models\LearningResource;
use App\Models\ParentActivity;
use App\Support\LearningHub;
use Illuminate\Contracts\View\View;

/**
 * The public parent library: links to trusted publishers, everyday activities, and the
 * "Learn how to support your child" page built on WHO Caregiver Skills Training. Filtering
 * happens in the browser, so the pages also work when saved for offline reading.
 */
class LearningLibraryController extends Controller
{
    /**
     * The searchable resource library.
     */
    public function resources(): View
    {
        return view('learn.library', [
            'resources' => LearningResource::query()->published()->get(),
            'categories' => ResourceCategory::cases(),
            ...$this->shared(),
        ]);
    }

    /**
     * The everyday activity library.
     */
    public function activities(): View
    {
        return view('learn.activities', [
            'activities' => ParentActivity::query()->published()->orderBy('min_age_months')->get(),
            'areas' => ActivityArea::cases(),
            ...$this->shared(),
        ]);
    }

    /**
     * Learn how to support your child: WHO Caregiver Skills Training topics, linked to WHO.
     */
    public function caregiverSkills(): View
    {
        return view('learn.support-your-child', [
            'resources' => LearningResource::query()->published()->where('collection', LearningResource::CAREGIVER_SKILLS)->get(),
            ...$this->shared(),
        ]);
    }

    /**
     * What every library page needs for the Learning Hub bar.
     *
     * @return array{sections: mixed, searchIndex: mixed}
     */
    private function shared(): array
    {
        return [
            'sections' => LearningHub::sections(),
            'searchIndex' => LearningHub::searchIndex(),
        ];
    }
}
