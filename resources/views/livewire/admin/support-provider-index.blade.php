<div class="mx-auto w-full max-w-5xl space-y-6">
    <x-page-header :heading="__('Support directory')"
        :subheading="__('The places and professionals shown in Find professional support. Government facilities come from the MoH dataset; professionals are added here after checking an official register or with the publisher\'s written permission.')">
        <x-slot:actions>
            <flux:button wire:click="create" variant="primary" icon="plus">{{ __('Add a professional or centre') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-3 sm:grid-cols-3">
        @foreach (\App\Enums\ProviderVerification::cases() as $status)
            <div class="rounded-2xl bg-surface-muted p-4">
                <x-status :tone="$status->tone()" :label="$status->label()" class="text-sm" />
                <p class="mt-1 font-display text-2xl text-ink tabular-nums">{{ (int) ($counts[$status->value] ?? 0) }}</p>
            </div>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <div class="min-w-56 flex-1">
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search name, district, postcode or registration number…')" clearable :aria-label="__('Search the directory')" />
        </div>
        <flux:select wire:model.live="verification" class="sm:w-64" :aria-label="__('Verification')">
            <flux:select.option value="">{{ __('Every listing') }}</flux:select.option>
            @foreach (\App\Enums\ProviderVerification::cases() as $status)
                <flux:select.option :value="$status->value">{{ $status->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <ul class="divide-y divide-line overflow-hidden rounded-[1.5rem] border border-line bg-surface" wire:loading.class="opacity-60">
        @forelse ($providers as $provider)
            <li wire:key="provider-{{ $provider->id }}" @class(['flex flex-wrap items-start gap-4 px-4 py-4 sm:px-5', 'opacity-60' => ! $provider->is_active])>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="font-medium text-ink">{{ $provider->name }}</span>
                        <x-status :tone="$provider->verification_status->tone()" :label="$provider->verification_status->label()" class="text-sm" />
                        @unless ($provider->is_active)
                            <x-meta>{{ __('Hidden') }}</x-meta>
                        @endunless
                        @php
                            $visibleToParents = $provider->is_active
                                && $provider->verification_status === \App\Enums\ProviderVerification::VerifiedOnRegister
                                && $provider->services->contains(fn ($service) => $service->specialty->isAutismRelated());
                        @endphp
                        @if ($visibleToParents)
                            <x-meta soft>{{ __('Shown to parents') }}</x-meta>
                        @endif
                    </div>
                    <p class="mt-0.5 text-sm text-ink-muted">
                        {{ $provider->provider_type->label() }}, {{ collect([$provider->district, $provider->state])->filter()->implode(', ') }}
                        @if ($provider->register_number) , {{ $provider->register_name }} {{ __('No. :number', ['number' => $provider->register_number]) }} @endif
                    </p>
                    <ul class="mt-2 flex flex-wrap gap-1.5">
                        @foreach ($provider->services as $service)
                            <li><x-meta soft>{{ $service->specialty->label() }}</x-meta></li>
                        @endforeach
                    </ul>
                    <p class="mt-1 text-xs text-ink-muted">{{ __('Source: :source', ['source' => $provider->source->name]) }}@if ($provider->lastVerifiedOn()), {{ __('Last verified :date', ['date' => $provider->lastVerifiedOn()->translatedFormat('j M Y')]) }}@endif</p>
                </div>
                <div class="flex gap-1">
                    @if ($provider->source->key !== \App\Models\SupportSource::MOH)
                        <flux:button size="sm" variant="ghost" icon="pencil" wire:click="edit({{ $provider->id }})" :aria-label="__('Edit :name', ['name' => $provider->name])" />
                    @endif
                    <flux:button size="sm" variant="ghost" wire:click="toggleActive({{ $provider->id }})">{{ $provider->is_active ? __('Hide') : __('Show') }}</flux:button>
                </div>
            </li>
        @empty
            <li class="p-6"><x-empty-state illustration="map-pin" :heading="__('No listings yet')" :description="__('Run php artisan cognitia:import-moh-facilities to load government facilities, or add a professional.')" /></li>
        @endforelse
    </ul>

    {{ $providers->links() }}

    <section aria-labelledby="sources-heading">
        <h2 id="sources-heading" class="text-xl text-ink">{{ __('Sources and permissions') }}</h2>
        <ul class="c-ruled mt-3">
            @foreach ($sources as $source)
                <li class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 py-3" wire:key="source-{{ $source->id }}">
                    <span class="font-medium text-ink">{{ $source->name }}</span>
                    <span class="flex flex-wrap items-center gap-x-3 text-sm text-ink-muted">
                        <x-meta>{{ $source->permission_status->label() }}</x-meta>
                        @if ($source->dataset_date)<span>{{ __('Dataset :date', ['date' => $source->dataset_date->translatedFormat('j M Y')]) }}</span>@endif
                        @if ($source->permission_reference)<span>{{ $source->permission_reference }}</span>@endif
                    </span>
                </li>
            @endforeach
        </ul>
    </section>

    <flux:modal name="edit-provider" class="w-full md:w-[40rem]">
        <form wire:submit="save" class="space-y-5">
            <div>
                <flux:heading size="lg">{{ $editingId ? __('Edit listing') : __('Add a professional or centre') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Only list what you have checked. A clinic is not an autism specialist unless the evidence says so.') }}</flux:text>
                <flux:text class="mt-1">{{ __('Parents see a listing only when it is checked on an official register and offers at least one autism-related service.') }}</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="name" :label="__('Name')" required class="sm:col-span-2" />
                <flux:select wire:model="provider_type" :label="__('Type')">
                    @foreach ($providerTypes as $type)
                        <flux:select.option :value="$type->value">{{ $type->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="support_source_id" :label="__('Source')">
                    @foreach ($editableSources as $source)
                        <flux:select.option :value="$source->id">{{ $source->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="address" :label="__('Address')" class="sm:col-span-2" />
                <flux:input wire:model="postcode" :label="__('Postcode')" inputmode="numeric" />
                <flux:input wire:model="district" :label="__('District')" />
                <flux:input wire:model="state" :label="__('State')" />
                <flux:input wire:model="phone" :label="__('Telephone')" type="tel" />
                <flux:input wire:model="website" :label="__('Website')" type="url" class="sm:col-span-2" />
                <flux:input wire:model="latitude" :label="__('Latitude (optional)')" :description="__('Leave blank to use the postcode centre.')" />
                <flux:input wire:model="longitude" :label="__('Longitude (optional)')" />
            </div>

            <fieldset class="space-y-3 rounded-2xl bg-surface-muted p-4">
                <legend class="sr-only">{{ __('Verification') }}</legend>
                <flux:select wire:model.live="verification_status" :label="__('Verification')">
                    <flux:select.option :value="\App\Enums\ProviderVerification::VerifiedOnRegister->value">{{ __('Checked on an official register') }}</flux:select.option>
                    <flux:select.option :value="\App\Enums\ProviderVerification::CommunityUnverified->value">{{ __('Community listing: not verified') }}</flux:select.option>
                </flux:select>
                @if ($verification_status === \App\Enums\ProviderVerification::VerifiedOnRegister->value)
                    <div class="grid gap-4 sm:grid-cols-3">
                        <flux:input wire:model="register_name" :label="__('Register')" list="known-registers" class="sm:col-span-3" />
                        <datalist id="known-registers">
                            @foreach ($registers as $register)
                                <option value="{{ $register }}"></option>
                            @endforeach
                        </datalist>
                        <flux:input wire:model="register_number" :label="__('Registration number')" class="sm:col-span-2" />
                        <flux:input wire:model="verified_at" type="date" :label="__('Date checked')" max="{{ now()->toDateString() }}" />
                    </div>
                @endif
            </fieldset>

            <fieldset class="space-y-2">
                <legend class="font-medium text-ink">{{ __('Services, each with its evidence') }}</legend>
                @foreach ($specialties as $specialty)
                    <div wire:key="svc-{{ $specialty->value }}" class="rounded-xl border border-line p-3">
                        <flux:checkbox wire:model.live="services.{{ $specialty->value }}.offered" :label="$specialty->label().' ('.$specialty->defaultStage()->label().')'" />
                        @if ($services[$specialty->value]['offered'] ?? false)
                            <flux:input wire:model="services.{{ $specialty->value }}.evidence" class="mt-2" :placeholder="__('Evidence, e.g. NSR entry: Developmental Paediatrics')" :aria-label="__('Evidence for :service', ['service' => $specialty->label()])" />
                        @endif
                    </div>
                @endforeach
                <flux:error name="services" />
            </fieldset>

            <flux:textarea wire:model="notes" :label="__('Internal notes (optional)')" rows="2" />

            <div class="flex flex-wrap justify-end gap-2 border-t border-line pt-5">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
