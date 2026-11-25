<?php

namespace App\Models;

use App\Enums\SupportSpecialty;
use App\Enums\SupportStage;
use Carbon\CarbonInterface;
use Database\Factories\SupportProviderServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One service a provider offers, with the evidence for listing it.
 *
 * @property int $id
 * @property int $support_provider_id
 * @property SupportStage $stage
 * @property SupportSpecialty $specialty
 * @property string|null $evidence
 * @property CarbonInterface|null $verified_at
 */
#[Fillable(['support_provider_id', 'stage', 'specialty', 'evidence', 'verified_at'])]
class SupportProviderService extends Model
{
    /** @use HasFactory<SupportProviderServiceFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stage' => SupportStage::class,
            'specialty' => SupportSpecialty::class,
            'verified_at' => 'date',
        ];
    }

    /**
     * Get the provider offering the service.
     *
     * @return BelongsTo<SupportProvider, $this>
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(SupportProvider::class, 'support_provider_id');
    }
}
