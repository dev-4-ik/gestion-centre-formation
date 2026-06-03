<?php

namespace App\Livewire;

use App\Models\Formation;
use App\Models\Groupe;
use App\Models\Stagiaire;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'formations' => Formation::count(),
            'groupes'    => Groupe::count(),
            'stagiaires' => Stagiaire::count(),
        ];

        $recentFormations = Formation::withCount(['groupes', 'stagiaires'])->latest()->take(5)->get();

        $recentStagiaires = Stagiaire::with('groupe.formation')->latest()->take(5)->get();

        $topFormations = Formation::withCount('stagiaires')->orderByDesc('stagiaires_count')->take(5)->get();

        return view('livewire.dashboard', compact('stats', 'recentFormations', 'recentStagiaires', 'topFormations'))->layout('layouts.app');
    }
}
