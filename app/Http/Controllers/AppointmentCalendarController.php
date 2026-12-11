<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\Appointments\CalendarExport;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Downloads one appointment as a calendar file. Only a parent of the appointment's child may
 * export it, the same people who can see the appointment.
 */
class AppointmentCalendarController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Appointment $appointment, CalendarExport $export): Response
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($user->can('viewFull', $appointment->child), Response::HTTP_FORBIDDEN);

        AuditLog::record('appointment.calendar_exported', $appointment, $appointment->child_profile_id, ['format' => 'ics'], $user);

        return response($export->ics($appointment, $request->boolean('detailed')), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="appointment-'.$appointment->scheduled_at->format('Y-m-d').'.ics"',
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
