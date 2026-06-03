<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\Formations\Index as FormationsIndex;
use App\Livewire\Groupes\Index as GroupesIndex;
use App\Livewire\Stagiaires\Index as StagiairesIndex;

Route::middleware(['auth'])->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/formations', FormationsIndex::class)->name('formations.index');
    Route::get('/groupes',    GroupesIndex::class)->name('groupes.index');
    Route::get('/stagiaires', StagiairesIndex::class)->name('stagiaires.index');
});

require __DIR__.'/auth.php';