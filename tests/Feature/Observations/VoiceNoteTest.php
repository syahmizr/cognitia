<?php

use App\Actions\Children\DeleteChildProfile;
use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Livewire\Observations\CreateObservation;
use App\Models\ObservationReport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake(ObservationReport::VOICE_NOTE_DISK);
});

/**
 * A recorded voice note as the browser uploads it.
 */
function recordedVoiceNote(string $name = 'voice-note.webm', string $type = 'audio/webm'): UploadedFile
{
    return UploadedFile::fake()->create($name, 120, $type);
}

/**
 * Submit an observation with only a voice note, as the given user.
 */
function submitVoiceObservation($user): ObservationReport
{
    Livewire::actingAs($user)->test(CreateObservation::class)
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('mode', 'voice')
        ->set('voiceNote', recordedVoiceNote())
        ->set('voiceNoteSeconds', 42)
        ->call('save')
        ->assertHasNoErrors();

    return ObservationReport::query()->latest('id')->firstOrFail();
}

test('an observer can choose a voice note instead of writing', function () {
    [, $child] = parentWithChild();

    Livewire::actingAs(observerOf($child))->test(CreateObservation::class)
        ->assertSet('mode', 'written')
        ->assertSee('Write it')
        ->assertSee('Record a voice note')
        ->set('mode', 'voice')
        ->assertSee('Your voice note');
});

test('choosing a voice note without recording one is rejected', function () {
    [, $child] = parentWithChild();

    Livewire::actingAs(observerOf($child))->test(CreateObservation::class)
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('mode', 'voice')
        ->call('save')
        ->assertHasErrors(['voiceNote' => 'required']);

    expect(ObservationReport::count())->toBe(0);
});

test('switching back to writing discards the recording, so only the written observation is saved', function () {
    [, $child] = parentWithChild();

    Livewire::actingAs(observerOf($child))->test(CreateObservation::class)
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('mode', 'voice')
        ->set('voiceNote', recordedVoiceNote())
        ->set('voiceNoteSeconds', 30)
        ->set('mode', 'written')
        ->set('content', 'Stacked four blocks and clapped.')
        ->call('save')
        ->assertHasNoErrors();

    expect(ObservationReport::sole())->voice_note_path->toBeNull()->content->toBe('Stacked four blocks and clapped.');
});

test('a voice note on its own is enough for an observation and is stored privately', function () {
    [, $child] = parentWithChild();
    $caregiver = observerOf($child, ChildMemberRole::Caregiver);

    $report = submitVoiceObservation($caregiver);

    expect($report->voice_note_path)->toStartWith('voice-notes/'.$child->id.'/')
        ->and($report->voice_note_seconds)->toBe(42)
        ->and($report->content)->toBeNull();
    Storage::disk(ObservationReport::VOICE_NOTE_DISK)->assertExists($report->voice_note_path);
});

test('an observation with no notes, areas or voice note is still rejected', function () {
    [, $child] = parentWithChild();

    Livewire::actingAs(observerOf($child))->test(CreateObservation::class)
        ->set('environment', ObservationEnvironment::Home->value)
        ->call('save')
        ->assertHasErrors('content');
});

test('a file that is not audio is rejected', function () {
    [, $child] = parentWithChild();

    Livewire::actingAs(observerOf($child))->test(CreateObservation::class)
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('mode', 'voice')
        ->set('voiceNote', UploadedFile::fake()->create('script.php', 10, 'application/x-php'))
        ->call('save')
        ->assertHasErrors('voiceNote');

    expect(ObservationReport::count())->toBe(0);
});

test('the parent and the observer who recorded it can play the voice note', function () {
    [$parent, $child] = parentWithChild();
    $caregiver = observerOf($child, ChildMemberRole::Caregiver);
    $report = submitVoiceObservation($caregiver);

    $this->actingAs($parent)->get(route('observations.voice-note', $report))->assertOk()->assertHeader('Cache-Control', 'no-store, private');
    $this->actingAs($caregiver)->get(route('observations.voice-note', $report))->assertOk();
});

test('other observers and other families cannot play the voice note', function () {
    [, $child] = parentWithChild();
    [$otherParent] = parentWithChild();
    $report = submitVoiceObservation(observerOf($child, ChildMemberRole::Caregiver));

    $this->actingAs(observerOf($child, ChildMemberRole::Educator))->get(route('observations.voice-note', $report))->assertForbidden();
    $this->actingAs($otherParent)->get(route('observations.voice-note', $report))->assertForbidden();
});

test('deleting the child removes their voice notes', function () {
    [$parent, $child] = parentWithChild();
    $report = submitVoiceObservation($parent);

    app(DeleteChildProfile::class)->handle($child, $parent);

    Storage::disk(ObservationReport::VOICE_NOTE_DISK)->assertMissing($report->voice_note_path);
});

test('the observation page plays the voice note through the private route', function () {
    [$parent, $child] = parentWithChild();
    $report = submitVoiceObservation($parent);

    $this->actingAs($parent)->get(route('observations.show', $report))
        ->assertSee(route('observations.voice-note', $report), false)
        ->assertSee('0:42');
});
