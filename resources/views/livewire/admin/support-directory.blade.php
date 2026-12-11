<div class="mx-auto w-full max-w-6xl animate-enter">
    <x-page-header :heading="__('Support directory')"
        :subheading="__('Listings families see in Find professional support. Families\' reports never change a listing by themselves, and imports never overwrite a listing you have verified.')">
        <x-slot:actions>
            <flux:button wire:click="createListing" variant="primary" icon="plus">{{ __('Add listing') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <nav aria-label="{{ __('Directory sections') }}" class="mb-6 flex flex-wrap gap-2">
        @foreach (['listings' => __('Listings'), 'corrections' => __('Correction reports'), 'import' => __('Import CSV'), 'sources' => __('Sources and imports')] as $key => $label)
            <flux:button size="sm" :variant="$activeTab === $key ? 'primary' : 'ghost'" wire:click="$set('tab', '{{ $key }}')" :aria-current="$activeTab === $key ? 'page' : null">
                {{ $label }}
                @if ($key === 'corrections' && $corrections->isNotEmpty())
                    <flux:badge size="sm" color="amber" class="ms-1">{{ $corrections->count() }}</flux:badge>
                @endif
            </flux:button>
        @endforeach
    </nav>

    @if ($activeTab === 'listings')
        <div class="mb-4 grid gap-3 sm:grid-cols-4">
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Name, district or postcode')" :aria-label="__('Search listings')" class="sm:col-span-2" />
            <flux:select wire:model.live="typeFilter" :aria-label="__('Type')">
                <flux:select.option value="">{{ __('All types') }}</flux:select.option>
                @foreach ($types as $type)
                    <flux:select.option :value="$type->value">{{ $type->label() }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="activeFilter" :aria-label="__('Shown or hidden')">
                <flux:select.option value="active">{{ __('Shown to families') }}</flux:select.option>
                <flux:select.option value="inactive">{{ __('Hidden') }}</flux:select.option>
                <flux:select.option value="all">{{ __('All listings') }}</flux:select.option>
            </flux:select>
        </div>

        <div class="space-y-2">
            @forelse ($listings as $provider)
                <div wire:key="listing-{{ $provider->id }}" @class(['flex flex-wrap items-start gap-4 rounded-xl border bg-surface p-4', 'border-line' => $provider->is_active, 'border-dashed border-line-strong opacity-70' => ! $provider->is_active])>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <flux:heading>{{ $provider->name }}</flux:heading>
                            @if ($provider->isCommunity())
                                <x-meta>{{ __('Community support') }}</x-meta>
                            @endif
                            @unless ($provider->is_active)
                                <x-meta>{{ __('Hidden') }}</x-meta>
                            @endunless
                            @if ($provider->open_corrections_count > 0)
                                <flux:badge size="sm" color="amber">{{ trans_choice(':count open report|:count open reports', $provider->open_corrections_count) }}</flux:badge>
                            @endif
                        </div>
                        <flux:text class="text-sm">{{ $provider->provider_type->label() }} · {{ collect([$provider->district, $provider->state])->filter()->implode(', ') }}</flux:text>
                        <flux:text class="text-xs">
                            {{ __('Source: :source', ['source' => $provider->source->name]) }} ·
                            {{ $provider->verification_status->label() }}
                            @if ($provider->verified_at) · {{ __('Checked :date', ['date' => $provider->verified_at->translatedFormat('j M Y')]) }}@endif
                        </flux:text>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <flux:button size="sm" variant="ghost" icon="pencil" wire:click="editListing({{ $provider->id }})">{{ __('Edit') }}</flux:button>
                        <flux:button size="sm" variant="ghost" icon="shield-check" wire:click="verifyListing({{ $provider->id }})">{{ __('Mark checked') }}</flux:button>
                        <flux:button size="sm" variant="ghost" wire:click="toggleActive({{ $provider->id }})">{{ $provider->is_active ? __('Hide') : __('Show') }}</flux:button>
                    </div>
                </div>
            @empty
                <x-empty-state illustration="search" :heading="__('No listings match')" :description="__('Try another name or filter.')" />
            @endforelse
        </div>
        <div class="mt-4">{{ $listings->links() }}</div>
    @elseif ($activeTab === 'corrections')
        <section aria-labelledby="open-reports-heading">
            <h2 id="open-reports-heading" class="font-display text-lg text-ink">{{ __('Waiting for review') }}</h2>
            <div class="mt-3 space-y-2">
                @forelse ($corrections as $correction)
                    <div wire:key="correction-{{ $correction->id }}" class="flex flex-wrap items-start gap-4 rounded-xl border border-line bg-surface p-4">
                        <div class="min-w-0 flex-1">
                            <flux:heading>{{ $correction->provider->name }}</flux:heading>
                            <flux:text class="text-sm font-medium">{{ $correction->issue->label() }}</flux:text>
                            @if ($correction->details)
                                <flux:text class="text-sm">“{{ $correction->details }}”</flux:text>
                            @endif
                            <flux:text class="text-xs">{{ __('Reported :date', ['date' => $correction->created_at?->translatedFormat('j M Y')]) }}</flux:text>
                        </div>
                        <div class="flex gap-1">
                            <flux:button size="sm" variant="ghost" icon="pencil" wire:click="editListing({{ $correction->support_provider_id }})">{{ __('Edit listing') }}</flux:button>
                            <flux:button size="sm" variant="primary" wire:click="review({{ $correction->id }})">{{ __('Close report') }}</flux:button>
                        </div>
                    </div>
                @empty
                    <x-empty-state illustration="shield-check" :heading="__('No reports waiting')" :description="__('Families can report a wrong address, phone number or closed place from Find professional support.')" />
                @endforelse
            </div>
        </section>

        @if ($recentlyClosed->isNotEmpty())
            <section aria-labelledby="closed-reports-heading" class="mt-8">
                <h2 id="closed-reports-heading" class="font-display text-lg text-ink">{{ __('Recently closed') }}</h2>
                <ul class="mt-3 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($recentlyClosed as $closed)
                        <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-sm">
                            <span class="text-ink">{{ $closed->provider->name }}: {{ $closed->issue->label() }}</span>
                            <x-status :tone="$closed->status->tone()" :label="$closed->status->label()" />
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    @elseif ($activeTab === 'import')
        <flux:callout icon="shield-check" class="mb-6">
            <flux:callout.text>{{ __('Import only files you are allowed to use: an open dataset, or a list the publisher has given written permission for. Link-only sources such as the JKM PDK pages cannot be imported. Check the file first; nothing changes until you import.') }}</flux:callout.text>
        </flux:callout>

        <form wire:submit="runImport" class="space-y-5 rounded-xl border border-line bg-surface p-5">
            <flux:select wire:model="importSourceId" :label="__('Import into source')">
                <flux:select.option value="">{{ __('Choose a source') }}</flux:select.option>
                @foreach ($listingSources as $source)
                    <flux:select.option :value="$source->id">{{ $source->name }} ({{ $source->permission_status->label() }})</flux:select.option>
                @endforeach
            </flux:select>
            <flux:error name="importSourceId" />

            <flux:field>
                <flux:label>{{ __('CSV file') }}</flux:label>
                <input type="file" wire:model="csv" accept=".csv,text/csv" class="block w-full text-sm text-ink-soft file:me-3 file:rounded-full file:border-0 file:bg-surface-muted file:px-4 file:py-2 file:font-medium file:text-ink" />
                <flux:description>{{ __('Columns: :columns. Services use the codes below, separated by "|". Up to 5,000 rows.', ['columns' => implode(', ', $columns)]) }}</flux:description>
                <flux:error name="csv" />
            </flux:field>

            <flux:checkbox wire:model="markMissingInactive" :label="__('Hide listings from this source that are not in the file (verified listings are kept)')" />

            <div class="flex flex-wrap gap-2">
                <flux:button type="button" wire:click="checkFile" icon="magnifying-glass">{{ __('Check file') }}</flux:button>
                <flux:button type="submit" variant="primary" icon="arrow-up-tray">{{ __('Import') }}</flux:button>
            </div>

            @if ($checkResult)
                <div class="rounded-xl bg-surface-muted p-4 text-sm" role="status">
                    <p class="font-medium text-ink">{{ __(':valid of :rows rows are ready to import.', ['valid' => $checkResult['valid'], 'rows' => $checkResult['rows']]) }}</p>
                    @if ($checkResult['errors'] !== [])
                        <ul class="mt-2 list-disc space-y-1 ps-5 text-ink-soft">
                            @foreach (array_slice($checkResult['errors'], 0, 30) as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif
        </form>

        <details class="mt-6 rounded-xl border border-line bg-surface p-4">
            <summary class="cursor-pointer font-medium text-ink">{{ __('Service and type codes') }}</summary>
            <div class="mt-3 grid gap-4 text-sm sm:grid-cols-2">
                <ul class="space-y-1">@foreach ($allSpecialties as $specialty)<li><code>{{ $specialty->value }}</code>: {{ $specialty->label() }}</li>@endforeach</ul>
                <ul class="space-y-1">@foreach ($types as $type)<li><code>{{ $type->value }}</code>: {{ $type->label() }}</li>@endforeach</ul>
            </div>
        </details>
    @else
        <div class="mb-4 flex justify-end">
            <flux:button size="sm" icon="plus" wire:click="editSource">{{ __('Add source') }}</flux:button>
        </div>
        <div class="space-y-2">
            @foreach ($sources as $source)
                <div wire:key="source-{{ $source->id }}" class="flex flex-wrap items-start gap-4 rounded-xl border border-line bg-surface p-4">
                    <div class="min-w-0 flex-1">
                        <flux:heading>{{ $source->name }}</flux:heading>
                        <flux:text class="text-sm">{{ $source->permission_status->label() }}@if ($source->url) · <a href="{{ $source->url }}" target="_blank" rel="noopener noreferrer" class="underline">{{ parse_url($source->url, PHP_URL_HOST) }}</a>@endif</flux:text>
                        <flux:text class="text-xs">
                            {{ trans_choice(':count listing|:count listings', $source->providers_count) }} ({{ __(':active shown, :inactive hidden', ['active' => $source->active_count, 'inactive' => $source->inactive_count]) }})
                            · {{ $source->last_imported_at ? __('Last import :date', ['date' => $source->last_imported_at->translatedFormat('j M Y, g:i a')]) : __('Never imported') }}
                            @if ($source->dataset_date) · {{ __('Dataset date :date', ['date' => $source->dataset_date->translatedFormat('j M Y')]) }}@endif
                        </flux:text>
                    </div>
                    <flux:button size="sm" variant="ghost" icon="pencil" wire:click="editSource({{ $source->id }})">{{ __('Edit') }}</flux:button>
                </div>
            @endforeach
        </div>

        <section aria-labelledby="imports-heading" class="mt-8">
            <h2 id="imports-heading" class="font-display text-lg text-ink">{{ __('Recent imports') }}</h2>
            <div class="mt-3 space-y-2">
                @forelse ($imports as $import)
                    <details wire:key="import-{{ $import->id }}" class="rounded-xl border border-line bg-surface p-4">
                        <summary class="cursor-pointer text-sm text-ink">
                            <span class="font-medium">{{ $import->source->name }}</span> · {{ $import->created_at?->translatedFormat('j M Y, g:i a') }} ·
                            {{ __(':created added, :updated updated, :inactivated hidden, :skipped skipped', ['created' => $import->created_count, 'updated' => $import->updated_count, 'inactivated' => $import->inactivated_count, 'skipped' => $import->skipped_count]) }}
                        </summary>
                        @if ($import->errors)
                            <ul class="mt-2 list-disc space-y-1 ps-5 text-sm text-ink-soft">
                                @foreach ($import->errors as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        @else
                            <p class="mt-2 text-sm text-ink-muted">{{ __('No errors.') }}</p>
                        @endif
                    </details>
                @empty
                    <flux:text>{{ __('No CSV imports yet. The Ministry of Health list is imported with the cognitia:import-moh-facilities command.') }}</flux:text>
                @endforelse
            </div>
        </section>
    @endif

    <flux:modal name="edit-listing" class="w-full max-w-2xl">
        <form wire:submit="saveListing" class="space-y-4">
            <flux:heading size="lg">{{ $editingId ? __('Edit listing') : __('Add listing') }}</flux:heading>
            <flux:text>{{ __('Add only what you have checked against an official register or the organisation itself. Never add a service you have not seen evidence for.') }}</flux:text>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model="form.support_source_id" :label="__('Source')">
                    @foreach ($listingSources as $source)
                        <flux:select.option :value="$source->id">{{ $source->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="form.provider_type" :label="__('Type')">
                    @foreach ($types as $type)
                        <flux:select.option :value="$type->value">{{ $type->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="form.name" :label="__('Name')" class="sm:col-span-2" />
                <flux:input wire:model="form.address" :label="__('Address')" class="sm:col-span-2" />
                <flux:input wire:model="form.postcode" :label="__('Postcode')" inputmode="numeric" maxlength="5" />
                <flux:input wire:model="form.district" :label="__('District')" />
                <flux:input wire:model="form.state" :label="__('State')" />
                <flux:input wire:model="form.phone" :label="__('Phone')" type="tel" />
                <flux:input wire:model="form.website" :label="__('Website')" type="url" />
                <flux:input wire:model="form.operating_hours" :label="__('Opening hours')" />
                <flux:input wire:model="form.latitude" :label="__('Latitude')" inputmode="decimal" />
                <flux:input wire:model="form.longitude" :label="__('Longitude')" inputmode="decimal" />
                <flux:textarea wire:model="form.services_summary" :label="__('Services offered, as the organisation states them')" rows="2" class="sm:col-span-2" />
                <flux:select wire:model="form.verification_status" :label="__('Verification')">
                    @foreach ($verifications as $verification)
                        <flux:select.option :value="$verification->value">{{ $verification->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="form.register_number" :label="__('Register number (if any)')" />
            </div>
            <flux:checkbox.group wire:model="specialties" :label="__('Services (only with evidence)')" class="grid gap-2 sm:grid-cols-2">
                @foreach ($allSpecialties as $specialty)
                    <flux:checkbox :value="$specialty->value" :label="$specialty->label()" />
                @endforeach
            </flux:checkbox.group>
            <flux:textarea wire:model="form.notes" :label="__('Internal notes')" rows="2" />
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save listing') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal name="review-correction" class="w-full max-w-lg">
        @if ($reviewing)
            <div class="space-y-4">
                <flux:heading size="lg">{{ $reviewing->provider->name }}</flux:heading>
                <flux:text>{{ $reviewing->issue->label() }}@if ($reviewing->details): “{{ $reviewing->details }}”@endif</flux:text>
                <flux:text class="text-sm">{{ __('Edit the listing first if the report is right, then close it here.') }}</flux:text>
                <flux:textarea wire:model="reviewNote" :label="__('Note (optional)')" rows="2" />
                <div class="flex flex-wrap justify-end gap-2">
                    <flux:button variant="ghost" wire:click="closeCorrection('dismissed')">{{ __('No change needed') }}</flux:button>
                    <flux:button variant="primary" wire:click="closeCorrection('resolved')">{{ __('Listing updated') }}</flux:button>
                </div>
            </div>
        @endif
    </flux:modal>

    <flux:modal name="edit-source" class="w-full max-w-lg">
        <form wire:submit="saveSource" class="space-y-4">
            <flux:heading size="lg">{{ $editingSourceId ? __('Edit source') : __('Add source') }}</flux:heading>
            <flux:input wire:model="sourceForm.key" :label="__('Key')" :description="__('Letters, numbers and dashes, for example jkm-pdk-authorised.')" />
            <flux:input wire:model="sourceForm.name" :label="__('Name')" />
            <flux:input wire:model="sourceForm.url" :label="__('Website')" type="url" />
            <flux:textarea wire:model="sourceForm.description" :label="__('Description for families')" rows="2" />
            <flux:select wire:model.live="sourceForm.permission_status" :label="__('What Cognitia may do')">
                @foreach ($permissions as $permission)
                    <flux:select.option :value="$permission->value">{{ $permission->label() }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:input wire:model="sourceForm.permission_reference" :label="__('Where the permission is recorded')" />
            <flux:input wire:model="sourceForm.licence_note" :label="__('Licence or attribution')" />
            <flux:input wire:model="sourceForm.dataset_date" :label="__('Dataset date')" type="date" />
            <flux:checkbox wire:model="sourceForm.is_register" :label="__('This is an official register')" />
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save source') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
