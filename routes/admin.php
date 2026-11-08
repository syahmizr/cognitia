<?php

use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\InstrumentIndex;
use App\Livewire\Admin\RuleSetIndex;
use App\Livewire\Admin\ShowInstrument;
use App\Livewire\Admin\ShowRuleSet;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Administrator area
|--------------------------------------------------------------------------
|
| Administrators maintain the knowledge base and see only anonymous statistics.
| They have no routes to identifiable child information.
|
*/

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/', AdminDashboard::class)->name('dashboard');

    Route::livewire('instruments', InstrumentIndex::class)->name('instruments.index');
    Route::livewire('instruments/{instrumentVersion}', ShowInstrument::class)->name('instruments.show');

    Route::livewire('rule-sets', RuleSetIndex::class)->name('rule-sets.index');
    Route::livewire('rule-sets/{ruleSet}', ShowRuleSet::class)->name('rule-sets.show');
});
