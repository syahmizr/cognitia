<?php

namespace App\Livewire\Admin;

use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use App\Enums\SourcePermission;
use App\Enums\SupportSpecialty;
use App\Models\AuditLog;
use App\Models\PostcodeArea;
use App\Models\SupportProvider;
use App\Models\SupportSource;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Administrators add and verify the professionals and centres shown in Find professional
 * support. A listing is "checked on an official register" only with the register, the
 * registration number and the date it was checked. Imported MoH facilities can be hidden
 * or shown, but their details come from the dataset.
 */
#[Title('Support directory')]
class SupportProviderIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $verification = '';

    public ?int $editingId = null;

    public ?int $support_source_id = null;

    public string $name = '';

    public string $provider_type = '';

    public string $address = '';

    public string $postcode = '';

    public string $district = '';

    public string $state = '';

    public string $phone = '';

    public string $website = '';

    public string $latitude = '';

    public string $longitude = '';

    public string $verification_status = '';

    public string $register_name = '';

    public string $register_number = '';

    public string $verified_at = '';

    public string $notes = '';

    /**
     * Specialties offered, keyed by specialty value, each with its evidence. Both keys can be
     * missing, because the form only sends what the administrator has touched.
     *
     * @var array<string, array{offered?: bool, evidence?: string}>
     */
    public array $services = [];

    /**
     * Reset paging when a filter changes.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'verification'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Open the editor for a new listing.
     */
    public function create(): void
    {
        $this->authorize('manage-knowledge-base');
        $this->resetForm();
        $this->support_source_id = SupportSource::query()->where('key', SupportSource::CURATED)->value('id');
        $this->provider_type = ProviderType::Practitioner->value;
        $this->verification_status = ProviderVerification::CommunityUnverified->value;

        Flux::modal('edit-provider')->show();
    }

    /**
     * Open the editor for an existing listing added by an administrator.
     */
    public function edit(int $providerId): void
    {
        $this->authorize('manage-knowledge-base');

        $provider = SupportProvider::with('services', 'source')->findOrFail($providerId);

        abort_if($provider->source->key === SupportSource::MOH, 403, __('MoH facilities come from the dataset and cannot be edited here.'));

        $this->resetForm();
        $this->editingId = $provider->id;
        $this->fill([
            'support_source_id' => $provider->support_source_id,
            'name' => $provider->name,
            'provider_type' => $provider->provider_type->value,
            'address' => (string) $provider->address,
            'postcode' => (string) $provider->postcode,
            'district' => (string) $provider->district,
            'state' => (string) $provider->state,
            'phone' => (string) $provider->phone,
            'website' => (string) $provider->website,
            'latitude' => $provider->latitude !== null ? (string) $provider->latitude : '',
            'longitude' => $provider->longitude !== null ? (string) $provider->longitude : '',
            'verification_status' => $provider->verification_status->value,
            'register_name' => (string) $provider->register_name,
            'register_number' => (string) $provider->register_number,
            'verified_at' => (string) $provider->verified_at?->toDateString(),
            'notes' => (string) $provider->notes,
        ]);

        foreach ($provider->services as $service) {
            $this->services[$service->specialty->value] = ['offered' => true, 'evidence' => (string) $service->evidence];
        }

        Flux::modal('edit-provider')->show();
    }

    /**
     * Save the listing and its services.
     */
    public function save(): void
    {
        $this->authorize('manage-knowledge-base');

        $validated = $this->validate([
            'support_source_id' => ['required', Rule::exists('support_sources', 'id')->whereIn('permission_status', [SourcePermission::PermissionGranted->value, SourcePermission::OpenData->value])->whereNot('key', SupportSource::MOH)],
            'name' => ['required', 'string', 'max:200'],
            'provider_type' => ['required', Rule::enum(ProviderType::class)],
            'address' => ['nullable', 'string', 'max:500'],
            'postcode' => ['nullable', 'digits:5'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:60'],
            'phone' => ['nullable', 'string', 'max:60'],
            'website' => ['nullable', 'url:https,http', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:0.8,7.5'],
            'longitude' => ['nullable', 'numeric', 'between:99.5,119.5'],
            'verification_status' => ['required', Rule::in([ProviderVerification::VerifiedOnRegister->value, ProviderVerification::CommunityUnverified->value])],
            'register_name' => ['nullable', 'required_if:verification_status,'.ProviderVerification::VerifiedOnRegister->value, 'string', 'max:120'],
            'register_number' => ['nullable', 'required_if:verification_status,'.ProviderVerification::VerifiedOnRegister->value, 'string', 'max:60'],
            'verified_at' => ['nullable', 'required_if:verification_status,'.ProviderVerification::VerifiedOnRegister->value, 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'services' => ['array'],
            'services.*.evidence' => ['nullable', 'string', 'max:500'],
        ], [
            'register_name.required_if' => __('Name the official register you checked.'),
            'register_number.required_if' => __('Enter the registration number you checked.'),
            'verified_at.required_if' => __('Enter the date you checked the register.'),
        ]);

        $offered = collect($this->services)->filter(fn (array $service): bool => (bool) ($service['offered'] ?? false));

        if ($offered->isEmpty()) {
            $this->addError('services', __('Choose at least one service, with the evidence for it.'));

            return;
        }

        foreach ($offered as $specialty => $service) {
            if (SupportSpecialty::tryFrom($specialty) === null || trim($service['evidence'] ?? '') === '') {
                $this->addError('services', __('Every service needs evidence, for example the register entry or the provider\'s own website.'));

                return;
            }
        }

        [$latitude, $longitude] = $this->coordinates($validated['latitude'] ?? null, $validated['longitude'] ?? null, $validated['postcode'] ?? null);

        if ($latitude === null || $longitude === null) {
            $this->addError('postcode', __('Enter coordinates, or a postcode Cognitia knows, so the listing can be found by distance.'));

            return;
        }

        $verified = $validated['verification_status'] === ProviderVerification::VerifiedOnRegister->value;

        $provider = DB::transaction(function () use ($validated, $offered, $latitude, $longitude, $verified): SupportProvider {
            $attributes = [
                'support_source_id' => $validated['support_source_id'],
                'name' => $validated['name'],
                'provider_type' => $validated['provider_type'],
                'address' => $validated['address'] ?: null,
                'postcode' => $validated['postcode'] ?: null,
                'district' => $validated['district'] ?: null,
                'state' => $validated['state'] ?: null,
                'phone' => $validated['phone'] ?: null,
                'website' => $validated['website'] ?: null,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'verification_status' => $validated['verification_status'],
                'register_name' => $verified ? $validated['register_name'] : null,
                'register_number' => $verified ? $validated['register_number'] : null,
                'verified_at' => $verified ? $validated['verified_at'] : null,
                'verified_by_user_id' => $verified ? Auth::id() : null,
                'notes' => $validated['notes'] ?: null,
            ];

            $provider = $this->editingId
                ? tap(SupportProvider::findOrFail($this->editingId))->update($attributes)
                : SupportProvider::create($attributes + ['is_active' => true]);

            $provider->services()->whereNotIn('specialty', $offered->keys()->all())->delete();

            foreach ($offered as $specialty => $service) {
                $specialtyCase = SupportSpecialty::from($specialty);

                $provider->services()->updateOrCreate(['specialty' => $specialtyCase], [
                    'stage' => $specialtyCase->defaultStage(),
                    'evidence' => trim($service['evidence'] ?? ''),
                    'verified_at' => $verified ? $validated['verified_at'] : null,
                ]);
            }

            return $provider;
        });

        AuditLog::record($this->editingId ? 'support_provider.updated' : 'support_provider.created', $provider, metadata: ['verification' => $provider->verification_status->value]);

        Flux::modal('edit-provider')->close();
        Flux::toast(variant: 'success', text: __('Listing saved.'));
    }

    /**
     * Show or hide a listing in Find professional support.
     */
    public function toggleActive(int $providerId): void
    {
        $this->authorize('manage-knowledge-base');

        $provider = SupportProvider::findOrFail($providerId);
        $provider->update(['is_active' => ! $provider->is_active]);

        AuditLog::record($provider->is_active ? 'support_provider.shown' : 'support_provider.hidden', $provider);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('manage-knowledge-base');

        $term = '%'.trim($this->search).'%';

        return view('livewire.admin.support-provider-index', [
            'providers' => SupportProvider::query()
                ->with(['services', 'source'])
                ->when(trim($this->search) !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('name', 'like', $term)->orWhere('district', 'like', $term)->orWhere('postcode', 'like', $term)->orWhere('register_number', 'like', $term)))
                ->when(ProviderVerification::tryFrom($this->verification), fn ($query, ProviderVerification $status) => $query->where('verification_status', $status))
                ->orderByRaw('CASE WHEN verification_status = ? THEN 0 ELSE 1 END', [ProviderVerification::CommunityUnverified->value])
                ->orderBy('name')
                ->paginate(20),
            'counts' => SupportProvider::query()->selectRaw('verification_status, count(*) as total')->groupBy('verification_status')->pluck('total', 'verification_status'),
            'sources' => SupportSource::query()->orderByDesc('is_register')->orderBy('name')->get(),
            'editableSources' => SupportSource::query()->whereIn('permission_status', [SourcePermission::PermissionGranted, SourcePermission::OpenData])->where('key', '!=', SupportSource::MOH)->orderBy('name')->get(),
            'providerTypes' => ProviderType::cases(),
            'specialties' => SupportSpecialty::cases(),
            'registers' => SupportSource::query()->where('is_register', true)->pluck('name'),
        ]);
    }

    /**
     * Coordinates as entered, or the centre of a known postcode.
     *
     * @return array{0: float|null, 1: float|null}
     */
    private function coordinates(?string $latitude, ?string $longitude, ?string $postcode): array
    {
        if (is_numeric($latitude) && is_numeric($longitude)) {
            return [round((float) $latitude, 6), round((float) $longitude, 6)];
        }

        $area = $postcode ? PostcodeArea::query()->find($postcode) : null;

        return [$area?->latitude, $area?->longitude];
    }

    /**
     * Clear the editor.
     */
    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset('editingId', 'support_source_id', 'name', 'provider_type', 'address', 'postcode', 'district', 'state', 'phone', 'website', 'latitude', 'longitude', 'verification_status', 'register_name', 'register_number', 'verified_at', 'notes', 'services');
    }
}
