<?php

namespace App\Http\Controllers;

use App\Models\ObservationReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Plays an observation's voice note. Only people who may see the observation (the parent and
 * the observer who recorded it) can play it; the file is never public and never cached.
 */
class ObservationVoiceNoteController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ObservationReport $observationReport): Response
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($user->can('view', $observationReport), Response::HTTP_FORBIDDEN);

        $disk = Storage::disk(ObservationReport::VOICE_NOTE_DISK);
        abort_if($observationReport->voice_note_path === null || ! $disk->exists($observationReport->voice_note_path), Response::HTTP_NOT_FOUND);

        return $disk->response($observationReport->voice_note_path, 'voice-note', [
            'Content-Type' => $observationReport->voice_note_mime ?? 'audio/webm',
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }
}
