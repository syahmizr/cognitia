{{--
    Design-system gallery (local only). Every block uses sample data so the components can be checked
    in light and dark mode without touching real records.
--}}
@php
    $sampleChild = (object) ['id' => 1, 'display_name' => 'Adam'];
    $sampleNotice = ['icon' => 'calendar-days', 'tone' => 'amber', 'text' => __('Did the Follow-Up interview on 21 Nov happen?'), 'action' => __('Update'), 'url' => '#'];
    $sampleSteps = [
        ['label' => __('Child profile'), 'detail' => __('Adam, 22 months old'), 'icon' => 'user', 'state' => 'done', 'url' => '#'],
        ['label' => __('M-CHAT-R screening'), 'detail' => __('2 of 20 answered'), 'icon' => 'clipboard-document-check', 'state' => 'current', 'url' => '#'],
        ['label' => __('Result'), 'detail' => __('Shown as soon as the screening is finished'), 'icon' => 'chart-bar', 'state' => 'upcoming', 'url' => null],
        ['label' => __('Follow-up'), 'detail' => __('Follow-Up interview date has passed'), 'icon' => 'calendar-days', 'state' => 'attention', 'url' => '#'],
    ];
    $sampleEntry = fn (string $kind, string $title, string $source, string $icon, ?string $role = null, string $tone = 'zinc') => [
        'kind' => $kind, 'date' => now()->subDays(3), 'title' => $title, 'source' => $source, 'detail' => '', 'tone' => $tone, 'icon' => $icon, 'url' => '#', 'role' => $role,
    ];
@endphp

<x-layouts::app :title="__('Design system')">
    <div class="space-y-16">
        <x-page-header :heading="__('Design system')" :subheading="__('Every shared component in one place, with sample data. Switch the theme in the top bar to check dark mode.')" />

        {{-- Colours --}}
        <section aria-labelledby="ds-colours">
            <h2 id="ds-colours" class="text-2xl text-ink">{{ __('Colours') }}</h2>
            <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ([['Night Plum', 'bg-plum', '#2E2A4F'], ['Milk', 'bg-milk', '#FAFAFD'], ['Garden Green', 'bg-garden', '#3E9E73'], ['Marigold', 'bg-marigold', '#F6B93B'], ['Sky', 'bg-sky', '#5AA9E6'], ['Blush Coral', 'bg-coral', '#EF7B8E']] as [$name, $class, $hex])
                    <div class="c-card overflow-hidden">
                        <div class="h-20 {{ $class }} border-b border-line"></div>
                        <div class="p-3"><div class="font-medium text-ink">{{ $name }}</div><div class="text-sm text-ink-muted">{{ $hex }}</div></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="c-field c-field-screen !p-5"><div class="font-medium text-screen-ink">{{ __('Screening') }}</div><div class="text-sm text-ink-soft">{{ __('Sky field and ink') }}</div></div>
                <div class="c-field c-field-obs !p-5"><div class="font-medium text-obs-ink">{{ __('Observations') }}</div><div class="text-sm text-ink-soft">{{ __('Coral field and ink') }}</div></div>
                <div class="c-field c-field-child !p-5"><div class="font-medium text-child-ink">{{ __('My child') }}</div><div class="text-sm text-ink-soft">{{ __('Marigold field and ink') }}</div></div>
                <div class="c-field c-field-home !p-5"><div class="font-medium text-home-ink">{{ __('Home') }}</div><div class="text-sm text-ink-soft">{{ __('Plum field and ink') }}</div></div>
            </div>
        </section>

        {{-- Typography --}}
        <section aria-labelledby="ds-type" class="grid gap-8 lg:grid-cols-2">
            <div>
                <h2 id="ds-type" class="text-2xl text-ink">{{ __('Typography') }}</h2>
                <p class="mt-4 font-display text-5xl text-ink">{{ __('Every child grows in their own way.') }}</p>
                <p class="mt-4 max-w-prose text-ink-soft">{{ __('Fredoka for headings, Lexend for everything you read. Body text is 17 pixels with generous line spacing, so it stays easy to read for parents and grandparents alike.') }}</p>
            </div>
            <div class="c-card divide-y divide-line p-2">
                @foreach ([['text-4xl', '48'], ['text-3xl', '36'], ['text-2xl', '28'], ['text-xl', '22']] as [$size, $px])
                    <div class="flex items-baseline gap-4 px-4 py-3"><span class="w-8 text-sm text-ink-muted">{{ $px }}</span><span class="font-display {{ $size }} text-ink">{{ __('Heading') }}</span></div>
                @endforeach
                <div class="flex items-baseline gap-4 px-4 py-3"><span class="w-8 text-sm text-ink-muted">17</span><span class="text-ink">{{ __('Body text in Lexend') }}</span></div>
                <div class="flex items-baseline gap-4 px-4 py-3"><span class="w-8 text-sm text-ink-muted">14</span><span class="text-sm text-ink-muted">{{ __('Small notes and dates') }}</span></div>
            </div>
        </section>

        {{-- Buttons --}}
        <section aria-labelledby="ds-buttons">
            <h2 id="ds-buttons" class="text-2xl text-ink">{{ __('Buttons') }}</h2>
            <div class="mt-5 flex flex-wrap items-center gap-3">
                <flux:button variant="primary" icon="play">{{ __('Continue screening') }}</flux:button>
                <flux:button icon="calendar-days">{{ __('Book an appointment') }}</flux:button>
                <flux:button variant="ghost">{{ __('Not now') }}</flux:button>
                <flux:button variant="danger" icon="trash">{{ __('Discard') }}</flux:button>
                <flux:button size="sm" icon="plus">{{ __('Small') }}</flux:button>
                <flux:button variant="primary" disabled>{{ __('Disabled') }}</flux:button>
            </div>
        </section>

        {{-- Inputs --}}
        <section aria-labelledby="ds-inputs" class="grid gap-6 lg:grid-cols-2">
            <div class="space-y-5">
                <h2 id="ds-inputs" class="text-2xl text-ink">{{ __('Inputs') }}</h2>
                <flux:input :label="__('Child\'s name')" :description="__('A nickname is fine.')" value="Adam" />
                <flux:select :label="__('Relationship')">
                    <flux:select.option>{{ __('Grandmother') }}</flux:select.option>
                    <flux:select.option>{{ __('Teacher') }}</flux:select.option>
                </flux:select>
                <flux:field>
                    <flux:label>{{ __('Email address') }}</flux:label>
                    <flux:input type="email" value="not-an-email" invalid />
                    <flux:error name="ds_email" message="{{ __('Enter an email address like name@example.com.') }}" />
                </flux:field>
            </div>
            <div class="space-y-5 lg:pt-12">
                <flux:textarea :label="__('What did you notice?')" rows="3" :placeholder="__('Describe what the child did.')" />
                <flux:checkbox :label="__('I have read and agree to the privacy acknowledgement.')" checked />
                <flux:radio.group :label="__('Where were you?')">
                    <flux:radio value="home" :label="__('Home')" checked />
                    <flux:radio value="school" :label="__('Childcare centre / school')" />
                </flux:radio.group>
            </div>
        </section>

        {{-- Labels --}}
        <section aria-labelledby="ds-labels">
            <h2 id="ds-labels" class="text-2xl text-ink">{{ __('Labels') }}</h2>
            <p class="mt-2 max-w-prose text-ink-soft">{{ __('Colour only where it means something: the screening result. Roles are an icon and a word. Details are small rectangles.') }}</p>
            <dl class="c-card mt-5 divide-y divide-line">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 p-5"><dt class="w-40 text-sm text-ink-muted">{{ __('Screening result') }}</dt><dd class="flex flex-wrap gap-x-6 gap-y-2"><x-status risk="low" /><x-status risk="medium" /><x-status risk="high" /></dd></div>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 p-5"><dt class="w-40 text-sm text-ink-muted">{{ __('Who wrote it') }}</dt><dd class="flex flex-wrap gap-x-6 gap-y-2"><x-source-badge role="parent" /><x-source-badge role="educator" /><x-source-badge role="caregiver" /></dd></div>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 p-5"><dt class="w-40 text-sm text-ink-muted">{{ __('Details') }}</dt><dd class="flex flex-wrap gap-2"><x-meta>M-CHAT-R/F</x-meta><x-meta>{{ __('22 months') }}</x-meta><x-meta>{{ __('8 Nov 2026') }}</x-meta><x-meta>{{ __('Scheduled') }}</x-meta><x-meta soft>{{ __('Soft variant') }}</x-meta></dd></div>
            </dl>
        </section>

        {{-- Cards and fields --}}
        <section aria-labelledby="ds-cards" class="grid gap-5 lg:grid-cols-3">
            <h2 id="ds-cards" class="sr-only">{{ __('Cards') }}</h2>
            <div class="c-field c-field-screen">
                <x-illustration name="clipboard-check" class="size-14" />
                <h3 class="mt-4 text-xl text-ink">{{ __('Colour field') }}</h3>
                <p class="mt-1 text-ink-soft">{{ __('Groups a section with a soft tint instead of boxes.') }}</p>
            </div>
            <div class="c-card p-6">
                <h3 class="text-xl text-ink">{{ __('Card') }}</h3>
                <p class="mt-1 text-ink-soft">{{ __('White on Milk, 20 pixel corners, the faintest shadow.') }}</p>
            </div>
            <a href="#" class="c-card-link flex items-center gap-4 p-5">
                <x-icon-circle icon="chart-bar" tone="screening" />
                <span class="min-w-0 flex-1"><span class="block font-medium text-ink">{{ __('Tappable card') }}</span><span class="block text-sm text-ink-muted">{{ __('Lifts slightly on hover') }}</span></span>
                <flux:icon.chevron-right variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />
            </a>
        </section>

        {{-- Dropdown, modal, toast --}}
        <section aria-labelledby="ds-overlays">
            <h2 id="ds-overlays" class="text-2xl text-ink">{{ __('Dropdown, dialog and notification') }}</h2>
            <div class="mt-5 flex flex-wrap items-center gap-3" x-data>
                <flux:dropdown>
                    <flux:button icon-trailing="chevron-down">{{ __('Open menu') }}</flux:button>
                    <flux:menu>
                        <flux:menu.item icon="pencil-square">{{ __('New observation') }}</flux:menu.item>
                        <flux:menu.item icon="calendar-days">{{ __('Add appointment') }}</flux:menu.item>
                        <flux:menu.separator />
                        <flux:menu.item icon="trash" variant="danger">{{ __('Remove') }}</flux:menu.item>
                    </flux:menu>
                </flux:dropdown>
                <flux:modal.trigger name="ds-modal">
                    <flux:button>{{ __('Open dialog') }}</flux:button>
                </flux:modal.trigger>
                <flux:button x-on:click="$flux.toast({ text: '{{ __('Observation saved.') }}', variant: 'success' })">{{ __('Show notification') }}</flux:button>
            </div>
            <div class="c-ruled mt-6">
                <x-notice :notice="$sampleNotice" />
            </div>
            <flux:modal name="ds-modal" class="md:w-[28rem]">
                <div class="space-y-5">
                    <x-illustration name="user-plus" class="size-14" />
                    <div>
                        <flux:heading size="lg">{{ __('Invite someone to observe Adam?') }}</flux:heading>
                        <flux:text class="mt-2">{{ __('They will only see Adam\'s name and age, and their own notes.') }}</flux:text>
                    </div>
                    <div class="flex justify-end gap-2">
                        <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                        <flux:button variant="primary">{{ __('Send invitation') }}</flux:button>
                    </div>
                </div>
            </flux:modal>
        </section>

        {{-- Progress --}}
        <section aria-labelledby="ds-progress" class="space-y-8">
            <h2 id="ds-progress" class="text-2xl text-ink">{{ __('Progress') }}</h2>
            <div class="grid items-center gap-8 lg:grid-cols-[auto_1fr_1fr]">
                <x-progress-ring :value="2" :max="20" :label="__('2 of 20 answered')">
                    <span class="font-display text-3xl text-screen-ink">2</span>
                    <span class="text-xs text-ink-muted">{{ __('of 20') }}</span>
                </x-progress-ring>
                <div class="space-y-2"><div class="text-sm text-ink-muted">{{ __('Questions answered') }}</div><x-progress-bar :value="12" :max="20" :label="__('12 of 20 answered')" /></div>
                <x-score-gauge :score="4" />
            </div>
            <x-journey :steps="$sampleSteps" :heading="__('Adam\'s screening journey')" />
        </section>

        {{-- Icons, avatars, illustrations --}}
        <section aria-labelledby="ds-icons" class="space-y-6">
            <h2 id="ds-icons" class="text-2xl text-ink">{{ __('Icons, avatars and illustrations') }}</h2>
            <div class="flex flex-wrap gap-3">
                @foreach ([['clipboard-document-check', 'screening'], ['document-text', 'observation'], ['user', 'child'], ['home', 'home'], ['check-circle', 'done'], ['exclamation-circle', 'watch'], ['exclamation-triangle', 'alert'], ['cog-6-tooth', 'paper']] as [$icon, $tone])
                    <x-icon-circle :icon="$icon" :tone="$tone" size="lg" />
                @endforeach
            </div>
            <div class="flex flex-wrap items-end gap-4">
                @foreach ([1, 2, 3, 4, 5] as $id)
                    <x-child-avatar :child="(object) ['id' => $id, 'display_name' => 'Child '.$id]" size="lg" />
                @endforeach
            </div>
            <div class="flex flex-wrap gap-4">
                @foreach (['sprout', 'blocks', 'balloon', 'book-open', 'heart', 'graduation-cap', 'calendar-clock', 'sparkles', 'shield-check', 'smile'] as $name)
                    <x-illustration :name="$name" class="size-12" />
                @endforeach
            </div>
        </section>

        {{-- Journey and empty state --}}
        <section aria-labelledby="ds-journey" class="grid gap-8 lg:grid-cols-2">
            <div>
                <h2 id="ds-journey" class="text-2xl text-ink">{{ __('Adam\'s Journey entries') }}</h2>
                <ol class="c-ruled mt-4">
                    <x-timeline-item :entry="$sampleEntry('screening', __('M-CHAT-R screening'), 'Official M-CHAT-R · parent report', 'clipboard-document-check', null, 'amber')" compact />
                    <x-timeline-item :entry="$sampleEntry('observation', __('Observation'), 'Puan Rosnah · Caregiver (Grandmother)', 'document-text', 'caregiver')" compact />
                    <x-timeline-item :entry="$sampleEntry('appointment', __('Follow-Up interview'), 'Appointment · Klinik Kesihatan', 'calendar-days')" compact />
                </ol>
            </div>
            <div>
                <h2 class="text-2xl text-ink">{{ __('Empty state and help') }}</h2>
                <x-empty-state class="mt-4" illustration="sprout" :heading="__('No observations yet')" :description="__('Notes from home and childcare build a fuller picture over time.')">
                    <flux:button variant="primary" icon="plus" size="sm">{{ __('Add the first note') }}</flux:button>
                </x-empty-state>
                <x-help class="mt-4" :title="__('What is the M-CHAT-R?')" icon="clipboard-document-check" tone="screening">
                    <p>{{ __('A parent-report screening checklist for children aged 16 to 30 months.') }}</p>
                </x-help>
            </div>
        </section>
    </div>
</x-layouts::app>
