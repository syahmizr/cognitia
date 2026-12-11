<?php

namespace App\Models;

use App\Enums\ActivityArea;
use App\Enums\ContentStatus;
use App\Models\Concerns\HasLocalizedText;
use Carbon\CarbonInterface;
use Database\Factories\ParentActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * An everyday activity a parent can try with a child, adapted from a named public source.
 * It is an idea for play and connection, never therapy, treatment or a test.
 *
 * @property int $id
 * @property string $slug
 * @property array<string, string> $title
 * @property array<string, string> $summary
 * @property ActivityArea $area
 * @property string $setting
 * @property int $min_age_months
 * @property int $max_age_months
 * @property array<string, list<string>>|null $materials
 * @property int $duration_minutes
 * @property array<string, list<string>> $instructions
 * @property array<string, string> $guidance
 * @property array<string, string> $safety
 * @property string $source_title
 * @property string $source_url
 * @property string|null $reviewed_by
 * @property CarbonInterface|null $reviewed_on
 * @property ContentStatus $status
 * @property int|null $updated_by_user_id
 */
#[Fillable(['slug', 'title', 'summary', 'area', 'setting', 'min_age_months', 'max_age_months', 'materials', 'duration_minutes', 'instructions', 'guidance', 'safety', 'source_title', 'source_url', 'reviewed_by', 'reviewed_on', 'status', 'updated_by_user_id'])]
class ParentActivity extends Model
{
    /** @use HasFactory<ParentActivityFactory> */
    use HasFactory;

    use HasLocalizedText;

    /**
     * Where an activity can be done.
     *
     * @var list<string>
     */
    public const SETTINGS = ['home', 'outdoors', 'anywhere'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'area' => ActivityArea::class,
            'status' => ContentStatus::class,
            'title' => 'array',
            'summary' => 'array',
            'materials' => 'array',
            'instructions' => 'array',
            'guidance' => 'array',
            'safety' => 'array',
            'reviewed_on' => 'date',
        ];
    }

    /**
     * Scope the query to activities shown to families.
     *
     * @param  Builder<ParentActivity>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', ContentStatus::Published);
    }

    /**
     * The setting, in words.
     */
    public function settingLabel(): string
    {
        return match ($this->setting) {
            'home' => __('At home'),
            'outdoors' => __('Outdoors'),
            default => __('Anywhere'),
        };
    }

    /**
     * The age range, in words.
     */
    public function ageLabel(): string
    {
        $format = fn (int $months): string => $months % 12 === 0 && $months >= 24
            ? trans_choice(':count year|:count years', intdiv($months, 12))
            : trans_choice(':count month|:count months', $months);

        return __(':from to :to', ['from' => $format($this->min_age_months), 'to' => $format($this->max_age_months)]);
    }

    /**
     * Whether the activity needs anything beyond what is already around the child.
     */
    public function needsMaterials(): bool
    {
        return $this->localizedList('materials') !== [];
    }

    /**
     * The key used for bookmarks and recently viewed lists.
     */
    public function learningKey(): string
    {
        return 'activity-'.$this->slug;
    }
}
