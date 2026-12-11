<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One run of a directory import: what changed and which rows were rejected.
 *
 * @property int $id
 * @property int $support_source_id
 * @property int|null $imported_by_user_id
 * @property string|null $file_name
 * @property int $created_count
 * @property int $updated_count
 * @property int $inactivated_count
 * @property int $skipped_count
 * @property list<string>|null $errors
 * @property CarbonInterface|null $created_at
 * @property-read SupportSource $source
 * @property-read User|null $importedBy
 */
#[Fillable(['support_source_id', 'imported_by_user_id', 'file_name', 'created_count', 'updated_count', 'inactivated_count', 'skipped_count', 'errors'])]
class SupportImport extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'errors' => 'array',
        ];
    }

    /**
     * Get the source the rows were imported into.
     *
     * @return BelongsTo<SupportSource, $this>
     */
    public function source(): BelongsTo
    {
        return $this->belongsTo(SupportSource::class, 'support_source_id');
    }

    /**
     * Get the administrator who ran the import.
     *
     * @return BelongsTo<User, $this>
     */
    public function importedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by_user_id');
    }
}
