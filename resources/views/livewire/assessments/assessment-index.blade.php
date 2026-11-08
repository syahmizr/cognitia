<div class="mx-auto w-full max-w-5xl">
    <x-page-header :heading="__('Assessment history')" :subheading="__('Every M-CHAT-R screening completed for :name.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:button :href="route('screening.create')" variant="primary" icon="clipboard-document-check" wire:navigate>{{ __('New screening') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    @if ($assessments->isEmpty())
        <flux:card>
            <flux:text>{{ __('No screenings have been completed yet.') }}</flux:text>
        </flux:card>
    @else
        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('Date') }}</flux:table.column>
                <flux:table.column>{{ __('Age') }}</flux:table.column>
                <flux:table.column>{{ __('Score') }}</flux:table.column>
                <flux:table.column>{{ __('Risk level') }}</flux:table.column>
                <flux:table.column>{{ __('Outcome') }}</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($assessments as $assessment)
                    <flux:table.row :key="'assessment-'.$assessment->id">
                        <flux:table.cell>{{ $assessment->completed_at->format('j M Y') }}</flux:table.cell>
                        <flux:table.cell>{{ __(':age months', ['age' => $assessment->child_age_months]) }}</flux:table.cell>
                        <flux:table.cell>{{ $assessment->total_score }}/20</flux:table.cell>
                        <flux:table.cell><flux:badge size="sm" :color="$assessment->risk_level->color()">{{ $assessment->risk_level->label() }}</flux:badge></flux:table.cell>
                        <flux:table.cell>{{ $assessment->outcome->label() }}</flux:table.cell>
                        <flux:table.cell align="end">
                            <flux:button size="sm" variant="ghost" :href="route('assessments.show', $assessment)" wire:navigate>{{ __('View') }}</flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</div>
