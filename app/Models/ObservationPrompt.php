<?php

namespace App\Models;

use Database\Factories\ObservationPromptFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A structured, non-scored prompt that organises supplementary observations by area.
 *
 * @property int $id
 * @property string $area
 * @property string $prompt
 * @property string|null $help_text
 * @property int $sort_order
 * @property bool $is_active
 */
#[Fillable(['area', 'prompt', 'help_text', 'sort_order', 'is_active'])]
class ObservationPrompt extends Model
{
    /** @use HasFactory<ObservationPromptFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the responses given to this prompt.
     *
     * @return HasMany<ObservationResponse, $this>
     */
    public function responses(): HasMany
    {
        return $this->hasMany(ObservationResponse::class);
    }

    /**
     * Scope the query to the active prompts in display order.
     *
     * @param  Builder<ObservationPrompt>  $query
     */
    #[Scope]
    protected function activeInOrder(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
