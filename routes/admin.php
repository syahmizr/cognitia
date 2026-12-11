<?php

use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\AuditLogIndex;
use App\Livewire\Admin\InstrumentIndex;
use App\Livewire\Admin\LibraryManager;
use App\Livewire\Admin\ObservationPromptIndex;
use App\Livewire\Admin\RuleSetIndex;
use App\Livewire\Admin\ShowInstrument;
use App\Livewire\Admin\ShowRuleSet;
use App\Livewire\Admin\SupportDirectory;
use App\Livewire\Admin\UserIndex;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Administrator area
|--------------------------------------------------------------------------
|
| Administrators maintain the knowledge base, manage accounts and see anonymous
| statistics. They have no routes to identifiable child information.
|
*/

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/', AdminDashboard::class)->name('dashboard');

    Route::livewire('users', UserIndex::class)->name('users.index');
    Route::livewire('audit-log', AuditLogIndex::class)->name('audit-log');

    Route::livewire('instruments', InstrumentIndex::class)->name('instruments.index');
    Route::livewire('instruments/{instrumentVersion}', ShowInstrument::class)->name('instruments.show');

    Route::livewire('rule-sets', RuleSetIndex::class)->name('rule-sets.index');
    Route::livewire('rule-sets/{ruleSet}', ShowRuleSet::class)->name('rule-sets.show');

    Route::livewire('observation-prompts', ObservationPromptIndex::class)->name('observation-prompts');

    Route::livewire('support-directory', SupportDirectory::class)->name('support-directory');
    Route::livewire('library', LibraryManager::class)->name('library');
});
