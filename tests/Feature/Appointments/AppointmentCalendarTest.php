<?php

use App\Enums\AppointmentType;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Services\Appointments\CalendarExport;

test('a parent downloads a valid calendar file in Malaysian time without child details', function () {
    [$parent, $child] = parentWithChild();
    $appointment = Appointment::factory()->create([
        'child_profile_id' => $child->id,
        'type' => AppointmentType::DiagnosticEvaluation,
        'scheduled_at' => '2027-01-15 09:30:00',
        'location' => 'Hospital Kajang, Jalan Semenyih',
        'notes' => 'Ask about the screening result',
    ]);

    $response = $this->actingAs($parent)->get(route('appointments.calendar', $appointment))
        ->assertOk()
        ->assertHeader('Content-Type', 'text/calendar; charset=utf-8');

    $ics = $response->getContent();

    expect($ics)
        ->toStartWith("BEGIN:VCALENDAR\r\n")
        ->toEndWith("END:VCALENDAR\r\n")
        ->toContain('DTSTART;TZID=Asia/Kuala_Lumpur:20270115T093000')
        ->toContain('DTEND;TZID=Asia/Kuala_Lumpur:20270115T103000')
        ->toContain('SUMMARY:Appointment')
        ->toContain('LOCATION:Hospital Kajang\, Jalan Semenyih')
        ->toContain('TRIGGER:-P1D')
        ->not->toContain($child->display_name)
        ->not->toContain('screening result')
        ->not->toContain('Diagnostic');

    foreach (explode("\r\n", $ics) as $line) {
        expect(strlen($line))->toBeLessThanOrEqual(75);
    }

    expect(AuditLog::query()->where('action', 'appointment.calendar_exported')->exists())->toBeTrue();
});

test('the detailed title adds the appointment type but never the child', function () {
    [$parent, $child] = parentWithChild();
    $appointment = Appointment::factory()->create(['child_profile_id' => $child->id, 'type' => AppointmentType::FollowupInterview]);

    $ics = $this->actingAs($parent)->get(route('appointments.calendar', [$appointment, 'detailed' => 1]))->getContent();

    expect($ics)->toContain('SUMMARY:Appointment: '.AppointmentType::FollowupInterview->label())->not->toContain($child->display_name);
});

test('the Google Calendar link is pre-filled in the Malaysian time zone', function () {
    $appointment = Appointment::factory()->create(['scheduled_at' => '2027-01-15 09:30:00', 'location' => 'Klinik Kesihatan Bangi']);

    $url = app(CalendarExport::class)->googleUrl($appointment);
    parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

    expect($url)->toStartWith('https://calendar.google.com/calendar/render?')
        ->and($query)->toMatchArray(['action' => 'TEMPLATE', 'text' => 'Appointment', 'dates' => '20270115T093000/20270115T103000', 'ctz' => 'Asia/Kuala_Lumpur', 'location' => 'Klinik Kesihatan Bangi']);
});

test('observers and other parents cannot export an appointment', function () {
    [, $child] = parentWithChild();
    [$otherParent] = parentWithChild();
    $appointment = Appointment::factory()->create(['child_profile_id' => $child->id]);

    $this->actingAs(observerOf($child))->get(route('appointments.calendar', $appointment))->assertForbidden();
    $this->actingAs($otherParent)->get(route('appointments.calendar', $appointment))->assertForbidden();
});
