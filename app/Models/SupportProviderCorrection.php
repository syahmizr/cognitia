<?php

namespace App\Models;

use App\Enums\CorrectionIssue;
use App\Enums\CorrectionStatus;
use Carbon\CarbonInterface;
use Database\Factories\SupportProviderCorrectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A family's report that a directory listing is wrong. It never changes the listing itself:
 * an administrator checks it and edits the listing by hand.
 *
 * @property int $id
 * @property int $support_provider_id
 * @property int|null $reported_by_user_id
 * @property CorrectionIssue $issue
 * @property string|null $details
 * @property CorrectionStatus $status
 * @property int|null $reviewed_by_user_id
 * @property CarbonInterface|null $reviewed_at
 * @property string|null $review_note
 * @property CarbonInterface|null $created_at
 * @property-read SupportProvider $provider
 * @property-read User|null $reporter
 */
#[Fillable(['support_provider_id', 'reported_by_user_id', 'issue', 'details', 'status', 'reviewed_by_user_id', 'reviewed_at', 'review_note'])]
class SupportProviderCorrection extends Model
{
    /** @use HasFactory<SupportProviderCorrectionFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issue' => CorrectionIssue::class,
            'status' => CorrectionStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Get the listing the report is about.
     *
     * @return BelongsTo<SupportProvider, $this>
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(SupportProvider::class, 'support_provider_id');
    }

    /**
     * Get the user who reported the problem.
     *
     * @return BelongsTo<User, $this>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_user_id');
    }
}
