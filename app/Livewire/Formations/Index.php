<?php

namespace App\Livewire\Formations;

use App\Models\Formation;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $confirmDelete = false;
    public ?int $deleteId = null;

    public ?int $formationId = null;
    public string $intitule = '';
    public string $duree = '';

    protected $rules = [
        'intitule' => 'required|string|min:3|max:255',
        'duree'    => 'required|integer|min:1|max:9999',
    ];

    protected $messages = [
        'intitule.required' => 'The formation title is required.',
        'intitule.min'      => 'The title must be at least 3 characters.',
        'duree.required'    => 'The duration is required.',
        'duree.integer'     => 'The duration must be a whole number.',
        'duree.min'         => 'The duration must be at least 1 hour.',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['formationId', 'intitule', 'duree']);
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $formation = Formation::findOrFail($id);
        $this->formationId = $formation->id;
        $this->intitule = $formation->intitule;
        $this->duree = (string) $formation->duree;
        $this->showModal = true;
    }

    public function save(): void
{
    $this->validate();

    $isEdit = (bool) $this->formationId; // احفظها قبل الـ reset

    Formation::updateOrCreate(
        ['id' => $this->formationId],
        ['intitule' => $this->intitule, 'duree' => $this->duree]
    );

    $this->showModal = false;
    $this->reset(['formationId', 'intitule', 'duree']);
    session()->flash('success', $isEdit ? 'Formation updated.' : 'Formation created.');
}

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->confirmDelete = true;
    }

    public function delete(): void
    {
        Formation::findOrFail($this->deleteId)->delete();
        $this->confirmDelete = false;
        $this->deleteId = null;
        session()->flash('success', 'Formation deleted.');
    }

    public function render()
    {
        $formations = Formation::withCount(['groupes', 'stagiaires'])
            ->when($this->search, fn($q) => $q->where('intitule', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(10);

        return view('livewire.formations.index', compact('formations'))
            ->layout('layouts.app');
    }
}