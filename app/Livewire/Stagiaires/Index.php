<?php

namespace App\Livewire\Stagiaires;

use App\Models\Groupe;
use App\Models\Stagiaire;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterGroupe = '';
    public bool $showModal = false;
    public bool $confirmDelete = false;
    public ?int $deleteId = null;

    public ?int $stagiaireId = null;
    public string $nom = '';
    public string $prenom = '';
    public string $email = '';
    public string $groupe_id = '';

    protected function rules(): array
    {
        return [
            'nom'       => 'required|string|min:2|max:255',
            'prenom'    => 'required|string|min:2|max:255',
            'email'     => 'required|email|unique:stagiaires,email' . ($this->stagiaireId ? ",{$this->stagiaireId}" : ''),
            'groupe_id' => 'required|exists:groupes,id',
        ];
    }

    protected $messages = [
        'nom.required'       => 'Last name is required.',
        'prenom.required'    => 'First name is required.',
        'email.required'     => 'Email address is required.',
        'email.email'        => 'Please enter a valid email address.',
        'email.unique'       => 'This email is already registered.',
        'groupe_id.required' => 'Please select a group.',
        'groupe_id.exists'   => 'The selected group does not exist.',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterGroupe(): void { $this->resetPage(); }

    public function openCreate(): void
    {
        $this->reset(['stagiaireId', 'nom', 'prenom', 'email', 'groupe_id']);
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $s = Stagiaire::findOrFail($id);
        $this->stagiaireId = $s->id;
        $this->nom = $s->nom;
        $this->prenom = $s->prenom;
        $this->email = $s->email;
        $this->groupe_id = (string) $s->groupe_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        Stagiaire::updateOrCreate(
            ['id' => $this->stagiaireId],
            [
                'nom'       => $this->nom,
                'prenom'    => $this->prenom,
                'email'     => $this->email,
                'groupe_id' => $this->groupe_id,
            ]
        );

        $this->showModal = false;
        $this->reset(['stagiaireId', 'nom', 'prenom', 'email', 'groupe_id']);
        session()->flash('success', 'Trainee saved successfully.');
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->confirmDelete = true;
    }

    public function delete(): void
    {
        Stagiaire::findOrFail($this->deleteId)->delete();
        $this->confirmDelete = false;
        session()->flash('success', 'Trainee deleted.');
    }

    public function render()
    {
        $stagiaires = Stagiaire::with(['groupe.formation'])
            ->when($this->search, function ($q) {
                $q->where(function ($q2) {
                    $q2->where('nom', 'like', "%{$this->search}%")
                       ->orWhere('prenom', 'like', "%{$this->search}%")
                       ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filterGroupe, fn($q) => $q->where('groupe_id', $this->filterGroupe))
            ->latest()
            ->paginate(10);

        $groupes = Groupe::with('formation')->orderBy('nom')->get();

        return view('livewire.stagiaires.index', compact('stagiaires', 'groupes'))
            ->layout('layouts.app');
    }
}
