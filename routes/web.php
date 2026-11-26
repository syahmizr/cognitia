<?php

use App\Http\Controllers\ChildReportController;
use App\Http\Controllers\CurrentChildController;
use App\Http\Controllers\LearningHubController;
use App\Http\Controllers\LocaleController;
use App\Livewire\Appointments\AppointmentIndex;
use App\Livewire\Assessments\AssessmentIndex;
use App\Livewire\Assessments\RecordFollowup;
use App\Livewire\Assessments\ShowAssessment;
use App\Livewire\Child\CreateChild;
use App\Livewire\Child\EditChild;
use App\Livewire\Child\ManageMembers;
use App\Livewire\Child\ShowChild;
use App\Livewire\Dashboard;
use App\Livewire\Family\FamilyOverview;
use App\Livewire\History\DevelopmentalHistory;
use App\Livewire\Invitations\ReviewInvitation;
use App\Livewire\Observations\CompareObservations;
use App\Livewire\Observations\CreateObservation;
use App\Livewire\Observations\ObservationIndex;
use App\Livewire\Observations\ShowObservation;
use App\Livewire\Reports\ChildReport;
use App\Livewire\Screening\ScreeningOverview;
use App\Livewire\Screening\ScreeningQuestionnaire;
use App\Livewire\Support\FindSupport;
use App\Support\LearningHub;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// The public Learning Hub. "About the screening" now lives inside it as one section.
Route::get('learn', [LearningHubController::class, 'index'])->name('learn.index');
Route::get('learn/{section}', [LearningHubController::class, 'show'])
    ->whereIn('section', LearningHub::slugs())
    ->name('learn.show');
Route::permanentRedirect('about-screening', 'learn/understanding-screening')->name('about-screening');
Route::view('help', 'help')->name('help');
Route::post('locale', LocaleController::class)->name('locale.update');

/*
|--------------------------------------------------------------------------
| Parent and observer area
|--------------------------------------------------------------------------
|
| Child routes do not carry a child identifier. An account can be linked to several
| children; the pages work with the current child, which is chosen through
| family.switch and checked against the user's active memberships every time.
|
*/

Route::middleware(['auth', 'verified', 'member'])->group(function () {
    Route::livewire('dashboard', Dashboard::class)->name('dashboard');
    Route::livewire('family', FamilyOverview::class)->name('family.index');
    Route::post('family/{child}/open', CurrentChildController::class)
        ->middleware('throttle:30,1')
        ->name('family.switch');

    Route::livewire('child', ShowChild::class)->name('child.show');
    Route::livewire('child/create', CreateChild::class)->name('child.create');
    Route::livewire('child/edit', EditChild::class)->name('child.edit');
    Route::livewire('child/access', ManageMembers::class)->name('child.members');
    Route::livewire('child/history', DevelopmentalHistory::class)->name('child.history');
    Route::livewire('child/report', ChildReport::class)->name('child.report');
    Route::get('child/report/download', ChildReportController::class)
        ->middleware('throttle:10,1')
        ->name('child.report.download');
    Route::livewire('appointments', AppointmentIndex::class)->name('appointments.index');

    Route::livewire('observations', ObservationIndex::class)->name('observations.index');
    Route::livewire('observations/create', CreateObservation::class)->name('observations.create');
    Route::livewire('observations/compare', CompareObservations::class)->name('observations.compare');
    Route::livewire('observations/{observationReport}', ShowObservation::class)->name('observations.show');

    Route::livewire('screening', ScreeningOverview::class)->name('screening.create');
    Route::livewire('screening/{assessment}', ScreeningQuestionnaire::class)->name('screening.show');
    Route::livewire('assessments', AssessmentIndex::class)->name('assessments.index');
    Route::livewire('assessments/{assessment}', ShowAssessment::class)->name('assessments.show');
    Route::livewire('assessments/{assessment}/follow-up', RecordFollowup::class)->name('assessments.followup');

    Route::livewire('support', FindSupport::class)->name('support.index');

    Route::livewire('invitations/{token}', ReviewInvitation::class)
        ->middleware('throttle:20,1')
        ->name('invitations.show');

    // Component gallery for the design system: sample data only, and only on a local machine.
    if (app()->isLocal()) {
        Route::view('design-system', 'dev.design-system')->name('dev.design-system');
    }
});

require __DIR__.'/settings.php';
