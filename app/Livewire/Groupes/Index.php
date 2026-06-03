<?php

namespace App\Livewire\Groupes;

use App\Models\Formation;
use App\Models\Groupe;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterFormation = '';
    public bool $showModal = false;
    public bool $confirmDelete = false;
    public ?int $deleteId = null;

    public ?int $groupeId = null;
    public string $nom = '';
    public string $formation_id = '';

    protected $rules = [
        'nom'          => 'required|string|min:2|max:255',
        'formation_id' => 'required|exists:formations,id',
    ];

    protected $messages = [
        'nom.required'          => 'The group name is required.',
        'nom.min'               => 'The name must be at least 2 characters.',
        'formation_id.required' => 'Please select a formation.',
        'formation_id.exists'   => 'The selected formation does not exist.',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterFormation(): void { $this->resetPage(); }

    public function openCreate(): void
    {
        $this->reset(['groupeId', 'nom', 'formation_id']);
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $groupe = Groupe::findOrFail($id);
        $this->groupeId = $groupe->id;
        $this->nom = $groupe->nom;
        $this->formation_id = (string) $groupe->formation_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        Groupe::updateOrCreate(
            ['id' => $this->groupeId],
            ['nom' => $this->nom, 'formation_id' => $this->formation_id]
        );

        $this->showModal = false;
        $this->reset(['groupeId', 'nom', 'formation_id']);
        session()->flash('success', 'Group saved successfully.');
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->confirmDelete = true;
    }

    public function delete(): void
    {
        Groupe::findOrFail($this->deleteId)->delete();
        $this->confirmDelete = false;
        session()->flash('success', 'Group deleted.');
    }

    public function render()
    {
        $groupes = Groupe::with('formation')
            ->withCount('stagiaires')
            ->when($this->search, fn($q) => $q->where('nom', 'like', "%{$this->search}%"))
            ->when($this->filterFormation, fn($q) => $q->where('formation_id', $this->filterFormation))
            ->latest()
            ->paginate(10);

        $formations = Formation::orderBy('intitule')->get();

        return view('livewire.groupes.index', compact('groupes', 'formations'))
            ->layout('layouts.app');
    }
}
