<?php

namespace App\Actions\Children;

use App\Models\AuditLog;
use App\Models\ChildProfile;
use App\Models\ObservationReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DeleteChildProfile
{
    /**
     * Permanently delete the child profile together with all of its records.
     *
     * Memberships and invitations are removed explicitly because their foreign keys
     * restrict deletion (MySQL does not allow cascades on generated-column bases).
     * Observations, assessments and consent records are removed by cascade.
     */
    public function handle(ChildProfile $child, User $actor): void
    {
        DB::transaction(function () use ($child, $actor): void {
            AuditLog::record('child.deleted', $child, $child->id, actor: $actor);

            $child->members()->delete();
            $child->invitations()->delete();
            $child->delete();
        });

        // Observations go by cascade, so their voice notes are removed here.
        Storage::disk(ObservationReport::VOICE_NOTE_DISK)->deleteDirectory('voice-notes/'.$child->id);
    }
}
