<?php

namespace App\Livewire\Admin;

use App\Enums\ActivityArea;
use App\Enums\ContentStatus;
use App\Enums\ResourceCategory;
use App\Models\AuditLog;
use App\Models\LearningResource;
use App\Models\ParentActivity;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * The parent resource library and activity library. Every item names its source; only
 * published items are shown to families. Items are archived, never deleted.
 */
#[Title('Resources and activities')]
class LibraryManager extends Component
{
    #[Url]
    public string $tab = 'resources';

    #[Url]
    public string $statusFilter = '';

    public ?int $editingResourceId = null;

    /** @var array<string, mixed> */
    public array $resource = [];

    public ?int $editingActivityId = null;

    /** @var array<string, mixed> */
    public array $activity = [];

    /**
     * Open the resource editor.
     */
    public function editResource(?int $resourceId = null): void
    {
        $item = $resourceId !== null ? LearningResource::query()->findOrFail($resourceId) : null;

        $this->resetValidation();
        $this->editingResourceId = $item?->id;
        $this->resource = [
            'collection' => $item->collection ?? '',
            'category' => $item?->category->value ?? ResourceCategory::ChildDevelopment->value,
            'title_en' => $item->title['en'] ?? '', 'title_ms' => $item->title['ms'] ?? '',
            'description_en' => $item->description['en'] ?? '', 'description_ms' => $item->description['ms'] ?? '',
            'audience_en' => $item->audience['en'] ?? '', 'audience_ms' => $item->audience['ms'] ?? '',
            'publisher' => $item->publisher ?? '', 'url' => $item->url ?? '', 'language' => $item->language ?? 'en',
            'published_on' => $item?->published_on?->toDateString() ?? '', 'verified_on' => $item?->verified_on->toDateString() ?? now()->toDateString(),
            'licence_note' => $item->licence_note ?? '', 'status' => $item?->status->value ?? ContentStatus::Draft->value, 'sort_order' => $item->sort_order ?? 100,
        ];

        Flux::modal('edit-resource')->show();
    }

    /**
     * Save the resource.
     */
    public function saveResource(): void
    {
        $data = $this->validate([
            'resource.collection' => ['nullable', Rule::in([LearningResource::CAREGIVER_SKILLS, LearningResource::CHILD_DEVELOPMENT])],
            'resource.category' => ['required', Rule::enum(ResourceCategory::class)],
            'resource.title_en' => ['required', 'string', 'max:200'],
            'resource.title_ms' => ['nullable', 'string', 'max:200'],
            'resource.description_en' => ['required', 'string', 'max:1000'],
            'resource.description_ms' => ['nullable', 'string', 'max:1000'],
            'resource.audience_en' => ['nullable', 'string', 'max:200'],
            'resource.audience_ms' => ['nullable', 'string', 'max:200'],
            'resource.publisher' => ['required', 'string', 'max:150'],
            'resource.url' => ['required', 'url:https', 'max:500'],
            'resource.language' => ['required', Rule::in(array_keys(LearningResource::LANGUAGES))],
            'resource.published_on' => ['nullable', 'date'],
            'resource.verified_on' => ['required', 'date', 'before_or_equal:today'],
            'resource.licence_note' => ['nullable', 'string', 'max:300'],
            'resource.status' => ['required', Rule::enum(ContentStatus::class)],
            'resource.sort_order' => ['required', 'integer', 'between:0,65535'],
        ])['resource'];

        $item = LearningResource::query()->updateOrCreate(['id' => $this->editingResourceId], [
            'collection' => $data['collection'] ?: null,
            'category' => $data['category'],
            'title' => ['en' => $data['title_en'], 'ms' => $data['title_ms'] ?? ''],
            'description' => ['en' => $data['description_en'], 'ms' => $data['description_ms'] ?? ''],
            'audience' => ($data['audience_en'] ?? '') !== '' ? ['en' => $data['audience_en'], 'ms' => $data['audience_ms'] ?? ''] : null,
            'publisher' => $data['publisher'],
            'url' => $data['url'],
            'language' => $data['language'],
            'published_on' => $data['published_on'] ?: null,
            'verified_on' => $data['verified_on'],
            'licence_note' => $data['licence_note'] ?: null,
            'status' => $data['status'],
            'sort_order' => $data['sort_order'],
            'updated_by_user_id' => $this->admin()->id,
        ]);

        AuditLog::record('learning_resource.saved', $item, null, ['status' => $data['status']], $this->admin());
        Flux::modal('edit-resource')->close();
        Flux::toast(variant: 'success', text: __('Resource saved.'));
    }

    /**
     * Open the activity editor. Lists (materials, steps) are edited one item per line.
     */
    public function editActivity(?int $activityId = null): void
    {
        $item = $activityId !== null ? ParentActivity::query()->findOrFail($activityId) : null;
        $lines = fn (?array $values, string $locale): string => implode("\n", $values[$locale] ?? []);

        $this->resetValidation();
        $this->editingActivityId = $item?->id;
        $this->activity = [
            'slug' => $item->slug ?? '',
            'title_en' => $item->title['en'] ?? '', 'title_ms' => $item->title['ms'] ?? '',
            'summary_en' => $item->summary['en'] ?? '', 'summary_ms' => $item->summary['ms'] ?? '',
            'area' => $item?->area->value ?? ActivityArea::Play->value, 'setting' => $item->setting ?? 'home',
            'min_age_months' => $item->min_age_months ?? 12, 'max_age_months' => $item->max_age_months ?? 36, 'duration_minutes' => $item->duration_minutes ?? 10,
            'materials_en' => $lines($item?->materials, 'en'), 'materials_ms' => $lines($item?->materials, 'ms'),
            'instructions_en' => $lines($item?->instructions, 'en'), 'instructions_ms' => $lines($item?->instructions, 'ms'),
            'guidance_en' => $item->guidance['en'] ?? '', 'guidance_ms' => $item->guidance['ms'] ?? '',
            'safety_en' => $item->safety['en'] ?? '', 'safety_ms' => $item->safety['ms'] ?? '',
            'source_title' => $item->source_title ?? '', 'source_url' => $item->source_url ?? '',
            'reviewed_by' => $item->reviewed_by ?? '', 'reviewed_on' => $item?->reviewed_on?->toDateString() ?? '',
            'status' => $item?->status->value ?? ContentStatus::Draft->value,
        ];

        Flux::modal('edit-activity')->show();
    }

    /**
     * Save the activity. An activity cannot be published without a source and a review date.
     */
    public function saveActivity(): void
    {
        $publishing = ($this->activity['status'] ?? '') === ContentStatus::Published->value;

        $data = $this->validate([
            'activity.slug' => ['nullable', 'alpha_dash', 'max:80', Rule::unique('parent_activities', 'slug')->ignore($this->editingActivityId)],
            'activity.title_en' => ['required', 'string', 'max:150'],
            'activity.title_ms' => ['nullable', 'string', 'max:150'],
            'activity.summary_en' => ['required', 'string', 'max:500'],
            'activity.summary_ms' => ['nullable', 'string', 'max:500'],
            'activity.area' => ['required', Rule::enum(ActivityArea::class)],
            'activity.setting' => ['required', Rule::in(ParentActivity::SETTINGS)],
            'activity.min_age_months' => ['required', 'integer', 'between:0,144'],
            'activity.max_age_months' => ['required', 'integer', 'between:1,155', 'gte:activity.min_age_months'],
            'activity.duration_minutes' => ['required', 'integer', 'between:1,120'],
            'activity.materials_en' => ['nullable', 'string', 'max:1000'],
            'activity.materials_ms' => ['nullable', 'string', 'max:1000'],
            'activity.instructions_en' => ['required', 'string', 'max:3000'],
            'activity.instructions_ms' => ['nullable', 'string', 'max:3000'],
            'activity.guidance_en' => ['required', 'string', 'max:1000'],
            'activity.guidance_ms' => ['nullable', 'string', 'max:1000'],
            'activity.safety_en' => ['required', 'string', 'max:1000'],
            'activity.safety_ms' => ['nullable', 'string', 'max:1000'],
            'activity.source_title' => ['required', 'string', 'max:200'],
            'activity.source_url' => ['required', 'url:https', 'max:500'],
            'activity.reviewed_by' => [Rule::requiredIf($publishing), 'nullable', 'string', 'max:150'],
            'activity.reviewed_on' => [Rule::requiredIf($publishing), 'nullable', 'date', 'before_or_equal:today'],
            'activity.status' => ['required', Rule::enum(ContentStatus::class)],
        ], [
            'activity.reviewed_by.required' => __('Record who reviewed the activity before publishing it.'),
            'activity.reviewed_on.required' => __('Record when the activity was reviewed before publishing it.'),
        ])['activity'];

        $list = fn (?string $text): array => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text) ?: []), fn (string $line): bool => $line !== ''));

        $item = ParentActivity::query()->updateOrCreate(['id' => $this->editingActivityId], [
            'slug' => $data['slug'] ?: Str::slug($data['title_en']),
            'title' => ['en' => $data['title_en'], 'ms' => $data['title_ms'] ?? ''],
            'summary' => ['en' => $data['summary_en'], 'ms' => $data['summary_ms'] ?? ''],
            'area' => $data['area'],
            'setting' => $data['setting'],
            'min_age_months' => $data['min_age_months'],
            'max_age_months' => $data['max_age_months'],
            'duration_minutes' => $data['duration_minutes'],
            'materials' => ['en' => $list($data['materials_en'] ?? ''), 'ms' => $list($data['materials_ms'] ?? '')],
            'instructions' => ['en' => $list($data['instructions_en']), 'ms' => $list($data['instructions_ms'] ?? '')],
            'guidance' => ['en' => $data['guidance_en'], 'ms' => $data['guidance_ms'] ?? ''],
            'safety' => ['en' => $data['safety_en'], 'ms' => $data['safety_ms'] ?? ''],
            'source_title' => $data['source_title'],
            'source_url' => $data['source_url'],
            'reviewed_by' => $data['reviewed_by'] ?: null,
            'reviewed_on' => $data['reviewed_on'] ?: null,
            'status' => $data['status'],
            'updated_by_user_id' => $this->admin()->id,
        ]);

        AuditLog::record('parent_activity.saved', $item, null, ['status' => $data['status']], $this->admin());
        Flux::modal('edit-activity')->close();
        Flux::toast(variant: 'success', text: __('Activity saved.'));
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $status = ContentStatus::tryFrom($this->statusFilter);

        return view('livewire.admin.library-manager', [
            'activeTab' => $this->tab === 'activities' ? 'activities' : 'resources',
            'resources' => LearningResource::query()->when($status, fn ($query, ContentStatus $value) => $query->where('status', $value))->orderBy('collection')->orderBy('sort_order')->get(),
            'activities' => ParentActivity::query()->when($status, fn ($query, ContentStatus $value) => $query->where('status', $value))->orderBy('min_age_months')->get(),
            'statuses' => ContentStatus::cases(),
            'categories' => ResourceCategory::cases(),
            'areas' => ActivityArea::cases(),
            'languages' => LearningResource::LANGUAGES,
        ]);
    }

    /**
     * Get the signed-in administrator.
     */
    private function admin(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }
}
