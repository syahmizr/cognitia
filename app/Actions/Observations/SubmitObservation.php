<?php

namespace App\Actions\Observations;

use App\Models\AuditLog;
use App\Models\ChildProfile;
use App\Models\ObservationPrompt;
use App\Models\ObservationReport;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubmitObservation
{
    /**
     * Store an independent, immutable observation for the user's linked child.
     *
     * Structured responses are keyed by observation prompt id. The prompt wording is
     * copied into each response so the report stays readable if the prompt changes.
     *
     * @param  array{observed_on: string, environment: string, environment_detail?: string|null, content?: string|null}  $attributes
     * @param  array<int, string>  $responsesByPromptId
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function handle(User $user, array $attributes, array $responsesByPromptId = [], ?ObservationReport $amends = null, ?ChildProfile $child = null): ObservationReport
    {
        // The observation always goes to the child the form was opened for, checked again here.
        $membership = $child !== null ? $user->membershipFor($child) : $user->activeMembership;

        if ($membership === null) {
            throw new AuthorizationException(__('You are not linked to a child.'));
        }

        if ($amends !== null && ($amends->observer_user_id !== $user->id || $amends->child_profile_id !== $membership->child_profile_id)) {
            throw new AuthorizationException(__('You can only amend your own observations.'));
        }

        $responses = collect($responsesByPromptId)
            ->map(fn (?string $text): string => trim((string) $text))
            ->filter(fn (string $text): bool => $text !== '');

        $prompts = ObservationPrompt::query()->whereKey($responses->keys()->map(fn (int|string $key): int => (int) $key))->get()->keyBy('id');
        $responses = $responses->filter(fn (string $text, int|string $promptId): bool => $prompts->has((int) $promptId));

        $notes = trim((string) ($attributes['content'] ?? ''));

        if ($responses->isEmpty() && $notes === '') {
            throw ValidationException::withMessages(['content' => __('Describe at least one area or add general notes.')]);
        }

        return DB::transaction(function () use ($user, $membership, $attributes, $amends, $responses, $prompts, $notes): ObservationReport {
            $report = ObservationReport::create([
                'observed_on' => $attributes['observed_on'],
                'environment' => $attributes['environment'],
                'environment_detail' => $attributes['environment_detail'] ?? null,
                'content' => $notes === '' ? null : $notes,
                'child_profile_id' => $membership->child_profile_id,
                'child_member_id' => $membership->id,
                'observer_user_id' => $user->id,
                'observer_role' => $membership->role,
                'observer_name' => $user->name,
                'relationship_label' => $membership->relationship_label,
                'supersedes_id' => $amends?->id,
                'submitted_at' => now(),
            ]);

            foreach ($responses as $promptId => $text) {
                $prompt = $prompts[(int) $promptId];

                $report->responses()->create([
                    'observation_prompt_id' => $prompt->id,
                    'area_snapshot' => $prompt->area,
                    'prompt_snapshot' => $prompt->prompt,
                    'response' => $text,
                ]);
            }

            AuditLog::record($amends ? 'observation.amended' : 'observation.submitted', $report, $membership->child_profile_id, actor: $user);

            return $report;
        });
    }
}
