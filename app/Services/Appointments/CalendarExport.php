<?php

namespace App\Services\Appointments;

use App\Models\Appointment;
use Illuminate\Support\Carbon;

/**
 * One-way export of an appointment to the parent's own calendar: a standard .ics file or a
 * pre-filled Google Calendar link. No calendar account is connected and nothing syncs back.
 *
 * Appointment times are entered and stored as Malaysian wall-clock times, so the export states
 * the Asia/Kuala_Lumpur time zone explicitly. By default the event title is a private, general
 * one: it never contains the child's name, screening results or notes.
 */
class CalendarExport
{
    /**
     * The time zone appointment times are entered in.
     */
    public const TIMEZONE = 'Asia/Kuala_Lumpur';

    /**
     * How long an appointment is assumed to last, in minutes.
     */
    public const DURATION_MINUTES = 60;

    /**
     * The event title. With $detailed, the appointment type is added (never the child's name).
     */
    public function title(Appointment $appointment, bool $detailed = false): string
    {
        return $detailed
            ? __('Appointment: :type', ['type' => $appointment->type->label()])
            : __('Appointment');
    }

    /**
     * A short, general description with no child or screening details.
     */
    public function description(Appointment $appointment): string
    {
        $lines = [];

        if ($appointment->provider) {
            $lines[] = __('With: :provider', ['provider' => $appointment->provider]);
        }

        $lines[] = __('Remember your child\'s health record book and any documents you want to share.');
        $lines[] = __('Added from Cognitia.');

        return implode("\n", $lines);
    }

    /**
     * The appointment as an iCalendar (RFC 5545) file, with reminders a day and two hours before.
     */
    public function ics(Appointment $appointment, bool $detailed = false): string
    {
        [$start, $end] = $this->times($appointment);
        $format = 'Ymd\THis';

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Cognitia//Appointment export//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VTIMEZONE',
            'TZID:'.self::TIMEZONE,
            'BEGIN:STANDARD',
            'DTSTART:19820101T000000',
            'TZOFFSETFROM:+0800',
            'TZOFFSETTO:+0800',
            'TZNAME:MYT',
            'END:STANDARD',
            'END:VTIMEZONE',
            'BEGIN:VEVENT',
            'UID:appointment-'.$appointment->id.'@'.(parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'cognitia'),
            'DTSTAMP:'.now('UTC')->format($format).'Z',
            'DTSTART;TZID='.self::TIMEZONE.':'.$start->format($format),
            'DTEND;TZID='.self::TIMEZONE.':'.$end->format($format),
            'SUMMARY:'.$this->escape($this->title($appointment, $detailed)),
            'DESCRIPTION:'.$this->escape($this->description($appointment)),
        ];

        if ($appointment->location) {
            $lines[] = 'LOCATION:'.$this->escape($appointment->location);
        }

        foreach (['-P1D', '-PT2H'] as $trigger) {
            array_push($lines, 'BEGIN:VALARM', 'ACTION:DISPLAY', 'DESCRIPTION:'.$this->escape($this->title($appointment, $detailed)), 'TRIGGER:'.$trigger, 'END:VALARM');
        }

        array_push($lines, 'END:VEVENT', 'END:VCALENDAR');

        return implode("\r\n", array_map(fn (string $line): string => $this->fold($line), $lines))."\r\n";
    }

    /**
     * A link that opens Google Calendar with the event filled in, for the parent to save.
     */
    public function googleUrl(Appointment $appointment, bool $detailed = false): string
    {
        [$start, $end] = $this->times($appointment);

        return 'https://calendar.google.com/calendar/render?'.http_build_query(array_filter([
            'action' => 'TEMPLATE',
            'text' => $this->title($appointment, $detailed),
            'dates' => $start->format('Ymd\THis').'/'.$end->format('Ymd\THis'),
            'ctz' => self::TIMEZONE,
            'details' => $this->description($appointment),
            'location' => $appointment->location,
        ]), '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * The start and end as Malaysian wall-clock times.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function times(Appointment $appointment): array
    {
        $start = Carbon::parse($appointment->scheduled_at->format('Y-m-d H:i:s'), self::TIMEZONE);

        return [$start, $start->copy()->addMinutes(self::DURATION_MINUTES)];
    }

    /**
     * Escape text for an iCalendar property value.
     */
    private function escape(string $text): string
    {
        return str_replace(['\\', ';', ',', "\r\n", "\n"], ['\\\\', '\;', '\,', '\n', '\n'], $text);
    }

    /**
     * Fold a content line to at most 75 octets, as RFC 5545 requires.
     */
    private function fold(string $line): string
    {
        $folded = '';

        while (strlen($line) > 75) {
            $cut = 75;

            // Never split a multi-byte UTF-8 character.
            while ($cut > 0 && (ord($line[$cut]) & 0xC0) === 0x80) {
                $cut--;
            }

            $folded .= substr($line, 0, $cut)."\r\n ";
            $line = substr($line, $cut);
        }

        return $folded.$line;
    }
}
