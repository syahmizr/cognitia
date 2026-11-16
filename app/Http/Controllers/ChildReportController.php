<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\Reports\ChildReportBuilder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ChildReportController extends Controller
{
    /**
     * Download the consolidated PDF report for the parent's child.
     */
    public function __invoke(Request $request, ChildReportBuilder $builder): Response
    {
        /** @var User $user */
        $user = $request->user();
        $child = $user->child();

        abort_if($child === null || ! $user->can('viewFull', $child), Response::HTTP_FORBIDDEN);

        $validated = $request->validate([
            'period' => ['nullable', Rule::in(array_keys(ChildReportBuilder::PERIODS))],
            'answers' => ['nullable', 'boolean'],
            'observations' => ['nullable', 'boolean'],
        ]);

        $data = $builder->build(
            $child,
            $user,
            $validated['period'] ?? 'all',
            $request->boolean('answers', true),
            $request->boolean('observations', true),
        );

        AuditLog::record('report.downloaded', $child, $child->id, ['period' => $validated['period'] ?? 'all'], $user);

        $filename = sprintf('cognitia-report-%s-%s.pdf', Str::slug($child->display_name) ?: 'child', now()->format('Y-m-d'));

        return Pdf::loadView('reports.child-summary', $data)
            ->setPaper('a4')
            ->download($filename);
    }
}
