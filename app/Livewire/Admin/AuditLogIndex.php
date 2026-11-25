<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * System activity monitoring. The log records who did what and when; it never
 * contains observation or screening content.
 */
#[Title('Audit log')]
class AuditLogIndex extends Component
{
    use WithPagination;

    /**
     * Action prefixes that can be filtered on.
     */
    public const CATEGORIES = [
        'child' => 'Child profiles',
        'invitation' => 'Invitations',
        'membership' => 'Observer access',
        'observation' => 'Observations',
        'assessment' => 'Screenings',
        'followup' => 'Follow-Up results',
        'instrument' => 'Instruments',
        'rule_set' => 'Rule sets',
        'observation_prompt' => 'Observation prompts',
        'support_provider' => 'Support directory',
        'user' => 'User accounts',
        'account' => 'Account deletion',
    ];

    #[Url]
    public string $category = '';

    #[Url]
    public string $search = '';

    /**
     * Return to the first page whenever a filter changes.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['category', 'search'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $this->authorize('manage-knowledge-base');

        $query = AuditLog::query()->with('actor')->latest('created_at')->latest('id');

        if (array_key_exists($this->category, self::CATEGORIES)) {
            $query->where('action', 'like', $this->category.'.%');
        }

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(fn (Builder $inner) => $inner
                ->where('action', 'like', $term)
                ->orWhereHas('actor', fn (Builder $actor) => $actor->where('name', 'like', $term)->orWhere('email', 'like', $term)));
        }

        return view('livewire.admin.audit-log-index', [
            'logs' => $query->paginate(25),
            'categories' => self::CATEGORIES,
        ]);
    }
}
