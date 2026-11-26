<?php

use App\Enums\ObservationEnvironment;
use App\Livewire\Reports\ChildReport;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\ObservationReport;
use App\Models\User;
use App\Services\Reports\ChildReportBuilder;
use Livewire\Livewire;

test('the parent downloads the report as a PDF and the download is audited', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    completedScreening($parent, $child, [1, 2, 3]);

    $response = $this->actingAs($parent)->get(route('child.report.download'));

    $response->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertDownload('cognitia-report-'.str($child->display_name)->slug().'-'.now()->format('Y-m-d').'.pdf');

    expect(substr((string) $response->getContent(), 0, 4))->toBe('%PDF')
        ->and(AuditLog::where('action', 'report.downloaded')->exists())->toBeTrue();
});

test('the report labels the source of every record', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    completedScreening($parent, $child, [1, 2, 3]);
    $educator = observerOf($child);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $educator->id, 'observer_name' => 'Cikgu Farah', 'environment' => ObservationEnvironment::ChildcareSchool, 'content' => 'Stays at the edge of the group']);
    Appointment::factory()->create(['child_profile_id' => $child->id, 'provider' => 'Dr. Aminah']);

    $data = app(ChildReportBuilder::class)->build($child, $parent);
    $html = view('reports.child-summary', $data)->render();

    expect($data['reference'])->toStartWith(sprintf('COG-%05d-', $child->id))
        ->and($html)
        ->toContain($data['reference'])
        ->toContain('Item (as presented to the parent)')
        ->toContain('Official M-CHAT-R · parent report')
        ->toContain('Cikgu Farah')
        ->toContain('Stays at the edge of the group')
        ->toContain('Recorded by the parent')
        ->toContain('Dr. Aminah')
        ->toContain('never added to its score')
        ->toContain('not a diagnosis');
});

test('the report options limit observations and answers', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    completedScreening($parent, $child, []);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observed_on' => now()->subDays(10), 'content' => 'Recent note']);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observed_on' => now()->subDays(200), 'content' => 'Old note']);

    $data = app(ChildReportBuilder::class)->build($child, $parent, '90', false);
    $html = view('reports.child-summary', $data)->render();

    expect($data['observations'])->toHaveCount(1)
        ->and($html)->toContain('Recent note')
        ->and($html)->not->toContain('Old note')
        ->and($html)->not->toContain('Item (as presented to the parent)');
});

test('observers, other parents and administrators cannot download the report', function () {
    [, $child] = parentWithChild();

    $this->actingAs(observerOf($child))->get(route('child.report.download'))->assertForbidden();
    $this->actingAs(User::factory()->create())->get(route('child.report.download'))->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get(route('child.report.download'))->assertRedirect(route('admin.dashboard'));
});

test('the report page builds a download link from the chosen options', function () {
    [$parent, $child] = parentWithChild();

    Livewire::actingAs($parent)->test(ChildReport::class)
        ->assertSee('Download PDF')
        ->set('period', '90')
        ->set('withAnswers', false)
        ->assertSee(e(route('child.report.download', ['child' => $child->id, 'period' => '90', 'answers' => 0, 'observations' => 1])), false);
});

test('an invalid report period is rejected', function () {
    [$parent] = parentWithChild();

    $this->actingAs($parent)->get(route('child.report.download', ['period' => 'forever']))->assertSessionHasErrors('period');
});
