<?php

namespace App\Services\Inference;

use App\Models\Rule;
use Illuminate\Support\Collection;

/**
 * The conclusion reached by the inference engine together with its justification.
 */
final readonly class InferenceResult
{
    /**
     * @param  Collection<int, Rule>  $firedRules  Every rule whose conditions held, in evaluation order.
     * @param  array<string, int>  $facts  The working memory the rules were evaluated against.
     */
    public function __construct(
        public Rule $conclusion,
        public Collection $firedRules,
        public array $facts,
    ) {}
}
