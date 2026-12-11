<div class="mx-auto w-full max-w-6xl animate-enter">
    <x-page-header :heading="__('Resources and activities')"
        :subheading="__('Links to trusted publishers and everyday activities for families. Describe each item in your own words, name its source, and publish only after review.')">
        <x-slot:actions>
            @if ($activeTab === 'resources')
                <flux:button wire:click="editResource" variant="primary" icon="plus">{{ __('Add resource') }}</flux:button>
            @else
                <flux:button wire:click="editActivity" variant="primary" icon="plus">{{ __('Add activity') }}</flux:button>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <nav aria-label="{{ __('Library sections') }}" class="flex gap-2">
            <flux:button size="sm" :variant="$activeTab === 'resources' ? 'primary' : 'ghost'" wire:click="$set('tab', 'resources')">{{ __('Resource library') }}</flux:button>
            <flux:button size="sm" :variant="$activeTab === 'activities' ? 'primary' : 'ghost'" wire:click="$set('tab', 'activities')">{{ __('Activity library') }}</flux:button>
        </nav>
        <flux:select wire:model.live="statusFilter" class="w-48" :aria-label="__('Status')">
            <flux:select.option value="">{{ __('Every status') }}</flux:select.option>
            @foreach ($statuses as $status)
                <flux:select.option :value="$status->value">{{ $status->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <div class="space-y-2">
        @if ($activeTab === 'resources')
            @forelse ($resources as $item)
                <div wire:key="resource-{{ $item->id }}" class="flex flex-wrap items-start gap-4 rounded-xl border border-line bg-surface p-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <flux:heading>{{ $item->localized('title') }}</flux:heading>
                            <x-status :tone="$item->status->tone()" :label="$item->status->label()" />
                        </div>
                        <flux:text class="text-sm">{{ $item->publisher }} · {{ $item->category->label() }} · {{ $item->languageLabel() }}@if ($item->collection) · {{ $item->collection }}@endif</flux:text>
                        <flux:text class="text-xs">{{ __('Last verified :date', ['date' => $item->verified_on->translatedFormat('j M Y')]) }} · <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" class="underline">{{ parse_url($item->url, PHP_URL_HOST) }}</a></flux:text>
                    </div>
                    <flux:button size="sm" variant="ghost" icon="pencil" wire:click="editResource({{ $item->id }})">{{ __('Edit') }}</flux:button>
                </div>
            @empty
                <x-empty-state illustration="book-open" :heading="__('No resources yet')" :description="__('Add a link to a trusted publisher.')" />
            @endforelse
        @else
            @forelse ($activities as $item)
                <div wire:key="activity-{{ $item->id }}" class="flex flex-wrap items-start gap-4 rounded-xl border border-line bg-surface p-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <flux:heading>{{ $item->localized('title') }}</flux:heading>
                            <x-status :tone="$item->status->tone()" :label="$item->status->label()" />
                        </div>
                        <flux:text class="text-sm">{{ $item->area->label() }} · {{ $item->ageLabel() }} · {{ trans_choice(':count minute|:count minutes', $item->duration_minutes) }}</flux:text>
                        <flux:text class="text-xs">{{ __('Source: :source', ['source' => $item->source_title]) }}@if ($item->reviewed_by) · {{ __('Reviewed by :name on :date', ['name' => $item->reviewed_by, 'date' => $item->reviewed_on?->translatedFormat('j M Y')]) }}@endif</flux:text>
                    </div>
                    <flux:button size="sm" variant="ghost" icon="pencil" wire:click="editActivity({{ $item->id }})">{{ __('Edit') }}</flux:button>
                </div>
            @empty
                <x-empty-state illustration="blocks" :heading="__('No activities yet')" :description="__('Add an everyday activity adapted from a named source.')" />
            @endforelse
        @endif
    </div>

    <flux:modal name="edit-resource" class="w-full max-w-2xl">
        <form wire:submit="saveResource" class="space-y-4">
            <flux:heading size="lg">{{ $editingResourceId ? __('Edit resource') : __('Add resource') }}</flux:heading>
            <flux:text>{{ __('Describe the resource in your own words and link to the publisher. Do not copy the resource itself.') }}</flux:text>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="resource.title_en" :label="__('Title (English)')" />
                <flux:input wire:model="resource.title_ms" :label="__('Title (Bahasa Melayu)')" />
                <flux:textarea wire:model="resource.description_en" :label="__('Description (English)')" rows="3" />
                <flux:textarea wire:model="resource.description_ms" :label="__('Description (Bahasa Melayu)')" rows="3" />
                <flux:input wire:model="resource.audience_en" :label="__('Who it is for (English)')" />
                <flux:input wire:model="resource.audience_ms" :label="__('Who it is for (Bahasa Melayu)')" />
                <flux:input wire:model="resource.publisher" :label="__('Publisher')" />
                <flux:input wire:model="resource.url" :label="__('Link')" type="url" />
                <flux:select wire:model="resource.category" :label="__('Category')">
                    @foreach ($categories as $category)
                        <flux:select.option :value="$category->value">{{ $category->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="resource.language" :label="__('Language of the resource')">
                    @foreach ($languages as $code => $label)
                        <flux:select.option :value="$code">{{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="resource.collection" :label="__('Also show on')">
                    <flux:select.option value="">{{ __('The library only') }}</flux:select.option>
                    <flux:select.option value="caregiver-skills">{{ __('Learn how to support your child') }}</flux:select.option>
                    <flux:select.option value="child-development">{{ __('Child development resources') }}</flux:select.option>
                </flux:select>
                <flux:input wire:model="resource.licence_note" :label="__('Licence or attribution')" />
                <flux:input wire:model="resource.published_on" :label="__('Publication date')" type="date" />
                <flux:input wire:model="resource.verified_on" :label="__('Last verified')" type="date" />
                <flux:select wire:model="resource.status" :label="__('Status')">
                    @foreach ($statuses as $status)
                        <flux:select.option :value="$status->value">{{ $status->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="resource.sort_order" :label="__('Order')" type="number" />
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save resource') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal name="edit-activity" class="w-full max-w-3xl">
        <form wire:submit="saveActivity" class="space-y-4">
            <flux:heading size="lg">{{ $editingActivityId ? __('Edit activity') : __('Add activity') }}</flux:heading>
            <flux:text>{{ __('Activities are ideas for play and connection, not therapy. Never say an activity treats autism or guarantees progress. Lists take one item per line.') }}</flux:text>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="activity.title_en" :label="__('Title (English)')" />
                <flux:input wire:model="activity.title_ms" :label="__('Title (Bahasa Melayu)')" />
                <flux:textarea wire:model="activity.summary_en" :label="__('Summary (English)')" rows="2" />
                <flux:textarea wire:model="activity.summary_ms" :label="__('Summary (Bahasa Melayu)')" rows="2" />
                <flux:select wire:model="activity.area" :label="__('Learning area')">
                    @foreach ($areas as $area)
                        <flux:select.option :value="$area->value">{{ $area->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="activity.setting" :label="__('Setting')">
                    <flux:select.option value="home">{{ __('At home') }}</flux:select.option>
                    <flux:select.option value="outdoors">{{ __('Outdoors') }}</flux:select.option>
                    <flux:select.option value="anywhere">{{ __('Anywhere') }}</flux:select.option>
                </flux:select>
                <flux:input wire:model="activity.min_age_months" :label="__('From age (months)')" type="number" />
                <flux:input wire:model="activity.max_age_months" :label="__('To age (months)')" type="number" />
                <flux:input wire:model="activity.duration_minutes" :label="__('Minutes')" type="number" />
                <flux:input wire:model="activity.slug" :label="__('Address name (optional)')" />
                <flux:textarea wire:model="activity.materials_en" :label="__('Materials (English)')" rows="3" />
                <flux:textarea wire:model="activity.materials_ms" :label="__('Materials (Bahasa Melayu)')" rows="3" />
                <flux:textarea wire:model="activity.instructions_en" :label="__('Steps (English)')" rows="5" />
                <flux:textarea wire:model="activity.instructions_ms" :label="__('Steps (Bahasa Melayu)')" rows="5" />
                <flux:textarea wire:model="activity.guidance_en" :label="__('Guidance for parents (English)')" rows="3" />
                <flux:textarea wire:model="activity.guidance_ms" :label="__('Guidance for parents (Bahasa Melayu)')" rows="3" />
                <flux:textarea wire:model="activity.safety_en" :label="__('Safety (English)')" rows="2" />
                <flux:textarea wire:model="activity.safety_ms" :label="__('Safety (Bahasa Melayu)')" rows="2" />
                <flux:input wire:model="activity.source_title" :label="__('Source')" />
                <flux:input wire:model="activity.source_url" :label="__('Source link')" type="url" />
                <flux:input wire:model="activity.reviewed_by" :label="__('Reviewed by')" />
                <flux:input wire:model="activity.reviewed_on" :label="__('Reviewed on')" type="date" />
                <flux:select wire:model="activity.status" :label="__('Status')">
                    @foreach ($statuses as $status)
                        <flux:select.option :value="$status->value">{{ $status->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save activity') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
