<?php

namespace App\Livewire\Admin;

use App\Enums\CorrectionStatus;
use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use App\Enums\SourcePermission;
use App\Enums\SupportSpecialty;
use App\Models\AuditLog;
use App\Models\SupportImport;
use App\Models\SupportProvider;
use App\Models\SupportProviderCorrection;
use App\Models\SupportSource;
use App\Models\User;
use App\Services\Support\DirectoryCsvImporter;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/**
 * The support directory: listings, families' correction reports, authorised CSV imports and
 * the sources listings come from. A correction report never changes a listing by itself, and
 * an import never overwrites a listing an administrator has verified.
 */
#[Title('Support directory')]
class SupportDirectory extends Component
{
    use WithFileUploads;
    use WithPagination;

    /**
     * The tabs of the page.
     *
     * @var list<string>
     */
    public const TABS = ['listings', 'corrections', 'import', 'sources'];

    #[Url]
    public string $tab = 'listings';

    #[Url]
    public string $search = '';

    #[Url]
    public string $typeFilter = '';

    #[Url]
    public string $sourceFilter = '';

    #[Url]
    public string $activeFilter = 'active';

    public ?int $editingId = null;

    /** @var array<string, mixed> */
    public array $form = [];

    /** @var list<string> */
    public array $specialties = [];

    public ?int $reviewingId = null;

    public string $reviewNote = '';

    public ?int $importSourceId = null;

    /** @var TemporaryUploadedFile|null */
    public $csv = null;

    public bool $markMissingInactive = false;

    /** @var array{rows: int, valid: int, errors: list<string>}|null */
    public ?array $checkResult = null;

    public ?int $editingSourceId = null;

    /** @var array<string, mixed> */
    public array $sourceForm = [];

    /**
     * Start on the first page whenever a filter changes.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'typeFilter', 'sourceFilter', 'activeFilter', 'tab'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Open the editor for a new listing.
     */
    public function createListing(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->specialties = [];
        $this->form = [
            'support_source_id' => SupportSource::query()->where('key', SupportSource::CURATED)->value('id'),
            'name' => '', 'provider_type' => ProviderType::CommunityOrganisation->value, 'address' => '', 'postcode' => '', 'district' => '', 'state' => '',
            'phone' => '', 'website' => '', 'operating_hours' => '', 'services_summary' => '', 'latitude' => '', 'longitude' => '',
            'verification_status' => ProviderVerification::CommunityUnverified->value, 'register_name' => '', 'register_number' => '', 'notes' => '',
        ];

        Flux::modal('edit-listing')->show();
    }

    /**
     * Open the editor for an existing listing.
     */
    public function editListing(int $providerId): void
    {
        $provider = SupportProvider::query()->with('services')->findOrFail($providerId);

        $this->resetValidation();
        $this->editingId = $provider->id;
        $this->specialties = array_values($provider->services->map(fn ($service): string => $service->specialty->value)->all());
        $this->form = [
            'support_source_id' => $provider->support_source_id,
            'name' => $provider->name, 'provider_type' => $provider->provider_type->value, 'address' => $provider->address ?? '', 'postcode' => $provider->postcode ?? '',
            'district' => $provider->district ?? '', 'state' => $provider->state ?? '', 'phone' => $provider->phone ?? '', 'website' => $provider->website ?? '',
            'operating_hours' => $provider->operating_hours ?? '', 'services_summary' => $provider->services_summary ?? '',
            'latitude' => (string) $provider->latitude, 'longitude' => (string) $provider->longitude,
            'verification_status' => $provider->verification_status->value, 'register_name' => $provider->register_name ?? '',
            'register_number' => $provider->register_number ?? '', 'notes' => $provider->notes ?? '',
        ];

        Flux::modal('edit-listing')->show();
    }

    /**
     * Save the listing and its services.
     */
    public function saveListing(): void
    {
        $listingSources = SupportSource::query()->get()->filter(fn (SupportSource $source): bool => $source->permission_status->allowsListings())->pluck('id')->all();

        $validated = $this->validate([
            'form.support_source_id' => ['required', Rule::in($listingSources)],
            'form.name' => ['required', 'string', 'max:200'],
            'form.provider_type' => ['required', Rule::enum(ProviderType::class)],
            'form.address' => ['nullable', 'string', 'max:500'],
            'form.postcode' => ['nullable', 'digits:5'],
            'form.district' => ['nullable', 'string', 'max:100'],
            'form.state' => ['nullable', 'string', 'max:60'],
            'form.phone' => ['nullable', 'string', 'max:60'],
            'form.website' => ['nullable', 'url:http,https', 'max:255'],
            'form.operating_hours' => ['nullable', 'string', 'max:255'],
            'form.services_summary' => ['nullable', 'string', 'max:500'],
            'form.latitude' => ['required', 'numeric', 'between:0.5,7.6'],
            'form.longitude' => ['required', 'numeric', 'between:99.5,119.5'],
            'form.verification_status' => ['required', Rule::enum(ProviderVerification::class)],
            'form.register_name' => ['nullable', 'string', 'max:120'],
            'form.register_number' => ['nullable', 'string', 'max:60'],
            'form.notes' => ['nullable', 'string', 'max:2000'],
            'specialties' => ['required', 'array', 'min:1'],
            'specialties.*' => [Rule::enum(SupportSpecialty::class)],
        ], [
            'form.support_source_id.in' => __('Choose a source that allows stored listings.'),
            'specialties.required' => __('Choose at least one service, based on evidence you have checked.'),
        ])['form'];

        $attributes = array_map(fn ($value) => $value === '' ? null : $value, $validated);
        $attributes['latitude'] = round((float) $attributes['latitude'], 6);
        $attributes['longitude'] = round((float) $attributes['longitude'], 6);

        $provider = $this->editingId !== null
            ? tap(SupportProvider::query()->findOrFail($this->editingId))->update($attributes)
            : SupportProvider::query()->create([...$attributes, 'is_active' => true]);

        $provider->services()->whereNotIn('specialty', $this->specialties)->delete();

        foreach ($this->specialties as $value) {
            $specialty = SupportSpecialty::from($value);
            $provider->services()->firstOrCreate(['specialty' => $specialty], ['stage' => $specialty->defaultStage(), 'evidence' => __('Added by an administrator.')]);
        }

        AuditLog::record($this->editingId !== null ? 'support_provider.updated' : 'support_provider.created', $provider, null, [], $this->admin());

        Flux::modal('edit-listing')->close();
        Flux::toast(variant: 'success', text: __('Listing saved.'));
    }

    /**
     * Record that an administrator checked the listing against its source today.
     */
    public function verifyListing(int $providerId): void
    {
        $provider = SupportProvider::query()->findOrFail($providerId);
        $provider->update(['verified_at' => now()->toDateString(), 'verified_by_user_id' => $this->admin()->id]);

        AuditLog::record('support_provider.verified', $provider, null, [], $this->admin());
        Flux::toast(variant: 'success', text: __('Marked as checked today.'));
    }

    /**
     * Hide or show a listing. Listings are never deleted.
     */
    public function toggleActive(int $providerId): void
    {
        $provider = SupportProvider::query()->findOrFail($providerId);
        $provider->update(['is_active' => ! $provider->is_active]);

        AuditLog::record($provider->is_active ? 'support_provider.shown' : 'support_provider.hidden', $provider, null, [], $this->admin());
    }

    /**
     * Open the review form for a correction report.
     */
    public function review(int $correctionId): void
    {
        $this->reviewingId = SupportProviderCorrection::query()->findOrFail($correctionId)->id;
        $this->reviewNote = '';

        Flux::modal('review-correction')->show();
    }

    /**
     * Close a correction report, after editing the listing by hand where needed.
     */
    public function closeCorrection(string $outcome): void
    {
        $status = CorrectionStatus::from($outcome);
        abort_if($status === CorrectionStatus::Pending, 422);

        $this->validate(['reviewNote' => ['nullable', 'string', 'max:500']]);

        $correction = SupportProviderCorrection::query()->findOrFail($this->reviewingId);
        $correction->update(['status' => $status, 'reviewed_by_user_id' => $this->admin()->id, 'reviewed_at' => now(), 'review_note' => $this->reviewNote ?: null]);

        AuditLog::record('support_correction.reviewed', $correction->provider, null, ['outcome' => $status->value], $this->admin());

        $this->reset('reviewingId', 'reviewNote');
        Flux::modal('review-correction')->close();
        Flux::toast(variant: 'success', text: __('Report closed.'));
    }

    /**
     * Check the uploaded file without changing anything.
     */
    public function checkFile(DirectoryCsvImporter $importer): void
    {
        $this->validateUpload();

        $this->checkResult = $importer->check($this->csv->getRealPath());
    }

    /**
     * Import the uploaded file into the chosen source.
     */
    public function runImport(DirectoryCsvImporter $importer): void
    {
        $this->validateUpload();

        $import = $importer->import($this->csv->getRealPath(), SupportSource::query()->findOrFail($this->importSourceId), $this->admin(), $this->markMissingInactive, $this->csv->getClientOriginalName());

        $this->reset('csv', 'checkResult', 'markMissingInactive');
        Flux::toast(variant: 'success', text: __('Import finished: :created added, :updated updated, :skipped skipped.', ['created' => $import->created_count, 'updated' => $import->updated_count, 'skipped' => $import->skipped_count]));
    }

    /**
     * Open the editor for a source.
     */
    public function editSource(?int $sourceId = null): void
    {
        $source = $sourceId !== null ? SupportSource::query()->findOrFail($sourceId) : null;

        $this->resetValidation();
        $this->editingSourceId = $source?->id;
        $this->sourceForm = [
            'key' => $source->key ?? '', 'name' => $source->name ?? '', 'url' => $source->url ?? '', 'description' => $source->description ?? '',
            'licence_note' => $source->licence_note ?? '', 'permission_status' => $source?->permission_status->value ?? SourcePermission::LinkOnly->value,
            'permission_reference' => $source->permission_reference ?? '', 'dataset_date' => $source?->dataset_date?->toDateString() ?? '', 'is_register' => $source->is_register ?? false,
        ];

        Flux::modal('edit-source')->show();
    }

    /**
     * Save a source. A source that allows stored listings must say where the permission is recorded.
     */
    public function saveSource(): void
    {
        $validated = $this->validate([
            'sourceForm.key' => ['required', 'alpha_dash', 'max:40', Rule::unique('support_sources', 'key')->ignore($this->editingSourceId)],
            'sourceForm.name' => ['required', 'string', 'max:150'],
            'sourceForm.url' => ['nullable', 'url:http,https', 'max:255'],
            'sourceForm.description' => ['nullable', 'string', 'max:500'],
            'sourceForm.licence_note' => ['nullable', 'string', 'max:500'],
            'sourceForm.permission_status' => ['required', Rule::enum(SourcePermission::class)],
            'sourceForm.permission_reference' => [Rule::requiredIf(($this->sourceForm['permission_status'] ?? '') === SourcePermission::PermissionGranted->value), 'nullable', 'string', 'max:255'],
            'sourceForm.dataset_date' => ['nullable', 'date'],
            'sourceForm.is_register' => ['boolean'],
        ], [
            'sourceForm.permission_reference.required' => __('Record where the publisher\'s permission is kept.'),
        ])['sourceForm'];

        $source = SupportSource::query()->updateOrCreate(['id' => $this->editingSourceId], array_map(fn ($value) => $value === '' ? null : $value, $validated));

        AuditLog::record('support_source.saved', $source, null, [], $this->admin());
        Flux::modal('edit-source')->close();
        Flux::toast(variant: 'success', text: __('Source saved.'));
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $tab = in_array($this->tab, self::TABS, true) ? $this->tab : 'listings';

        $listings = SupportProvider::query()
            ->with(['source', 'services'])
            ->withCount(['corrections as open_corrections_count' => fn ($query) => $query->where('status', CorrectionStatus::Pending)])
            ->when(trim($this->search) !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('name', 'like', '%'.trim($this->search).'%')->orWhere('district', 'like', '%'.trim($this->search).'%')->orWhere('postcode', trim($this->search))))
            ->when(ProviderType::tryFrom($this->typeFilter), fn ($query, ProviderType $type) => $query->where('provider_type', $type))
            ->when($this->sourceFilter !== '', fn ($query) => $query->where('support_source_id', (int) $this->sourceFilter))
            ->when($this->activeFilter !== 'all', fn ($query) => $query->where('is_active', $this->activeFilter === 'active'))
            ->orderBy('name');

        $sources = SupportSource::query()
            ->withCount(['providers', 'providers as active_count' => fn ($query) => $query->where('is_active', true), 'providers as inactive_count' => fn ($query) => $query->where('is_active', false)])
            ->orderBy('name')
            ->get();

        return view('livewire.admin.support-directory', [
            'activeTab' => $tab,
            'listings' => $tab === 'listings' ? $listings->paginate(25) : null,
            'corrections' => SupportProviderCorrection::query()->with('provider')->where('status', CorrectionStatus::Pending)->oldest()->get(),
            'recentlyClosed' => SupportProviderCorrection::query()->with('provider')->where('status', '!=', CorrectionStatus::Pending)->latest('reviewed_at')->limit(10)->get(),
            'reviewing' => $this->reviewingId !== null ? SupportProviderCorrection::query()->with('provider')->find($this->reviewingId) : null,
            'sources' => $sources,
            'listingSources' => $sources->filter(fn (SupportSource $source): bool => $source->permission_status->allowsListings())->values(),
            'imports' => SupportImport::query()->with(['source', 'importedBy'])->latest()->limit(15)->get(),
            'types' => ProviderType::cases(),
            'allSpecialties' => SupportSpecialty::cases(),
            'verifications' => ProviderVerification::cases(),
            'permissions' => SourcePermission::cases(),
            'columns' => DirectoryCsvImporter::COLUMNS,
        ]);
    }

    /**
     * Check the upload and the destination source.
     */
    private function validateUpload(): void
    {
        $listingSources = SupportSource::query()->get()->filter(fn (SupportSource $source): bool => $source->permission_status->allowsListings())->pluck('id')->all();

        $this->validate([
            'importSourceId' => ['required', Rule::in($listingSources)],
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'importSourceId.in' => __('Choose a source that allows stored listings. Link-only sources cannot be imported.'),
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
