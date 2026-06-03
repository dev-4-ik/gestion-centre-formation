<div>
    {{-- Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci --}}
    <div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Trainees</h1>
            <p class="text-slate-500 text-sm mt-1">Manage enrolled trainees</p>
        </div>
        <button type="button" wire:click="openCreate"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Trainee
        </button>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.debounce.300ms="search" type="text" placeholder="Search by name or email…"
                   class="w-full pl-10 pr-4 py-2.5 bg-slate-900 border border-slate-800 focus:border-brand-600 text-white text-sm rounded-xl outline-none transition-colors placeholder-slate-600" />
        </div>
        <select wire:model="filterGroupe"
                class="bg-slate-900 border border-slate-800 focus:border-brand-600 text-white text-sm px-3.5 py-2.5 rounded-xl outline-none transition-colors">
            <option value="">All Groups</option>
            @foreach ($groupes as $g)
                <option value="{{ $g->id }}">{{ $g->nom }} – {{ $g->formation->intitule ?? '' }}</option>
            @endforeach
        </select>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">#</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Full Name</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Group</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Formation</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Enrolled</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($stagiaires as $s)
                        <tr class="hover:bg-slate-800/40 transition-colors group">
                            <td class="px-5 py-3.5 text-slate-600 font-mono text-xs">{{ $s->id }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full bg-slate-700 flex items-center justify-center text-white text-xs font-bold shrink-0">
                                        {{ strtoupper(substr($s->prenom, 0, 1)) }}
                                    </div>
                                    <span class="text-white font-medium">{{ $s->prenom }} {{ $s->nom }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-slate-400 font-mono text-xs">{{ $s->email }}</td>
                            <td class="px-5 py-3.5 text-slate-400">{{ $s->groupe->nom ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="text-xs bg-brand-900/40 text-brand-400 border border-brand-800 px-2 py-0.5 rounded-lg">
                                    {{ $s->groupe->formation->intitule ?? '—' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-500 text-xs font-mono">{{ $s->created_at->format('d/m/Y') }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="openEdit({{ $s->id }})"
                                            class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button wire:click="confirmDelete({{ $s->id }})"
                                            class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-red-950 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-600">No trainees found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $stagiaires->links() }}</div>

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
             wire:click.self="$set('showModal', false)">
            <div class="bg-slate-900 border border-slate-700 rounded-2xl w-full max-w-md shadow-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
                    <h2 class="text-white font-semibold">{{ $stagiaireId ? 'Edit Trainee' : 'New Trainee' }}</h2>
                    <button wire:click="$set('showModal', false)" class="text-slate-500 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-slate-400 text-xs font-medium mb-1.5">Last Name <span class="text-red-500">*</span></label>
                            <input wire:model="nom" type="text" placeholder="Dupont"
                                   class="w-full bg-slate-800 border border-slate-700 focus:border-brand-600 text-white text-sm px-3.5 py-2.5 rounded-xl outline-none transition-colors placeholder-slate-600" />
                            @error('nom') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-slate-400 text-xs font-medium mb-1.5">First Name <span class="text-red-500">*</span></label>
                            <input wire:model="prenom" type="text" placeholder="Jean"
                                   class="w-full bg-slate-800 border border-slate-700 focus:border-brand-600 text-white text-sm px-3.5 py-2.5 rounded-xl outline-none transition-colors placeholder-slate-600" />
                            @error('prenom') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-slate-400 text-xs font-medium mb-1.5">Email <span class="text-red-500">*</span></label>
                        <input wire:model="email" type="email" placeholder="trainee@example.com"
                               class="w-full bg-slate-800 border border-slate-700 focus:border-brand-600 text-white text-sm px-3.5 py-2.5 rounded-xl outline-none transition-colors placeholder-slate-600" />
                        @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-slate-400 text-xs font-medium mb-1.5">Group <span class="text-red-500">*</span></label>
                        <select wire:model="groupe_id"
                                class="w-full bg-slate-800 border border-slate-700 focus:border-brand-600 text-white text-sm px-3.5 py-2.5 rounded-xl outline-none transition-colors">
                            <option value="">Select a group…</option>
                            @foreach ($groupes as $g)
                                <option value="{{ $g->id }}">{{ $g->nom }} – {{ $g->formation->intitule ?? '' }}</option>
                            @endforeach
                        </select>
                        @error('groupe_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="flex gap-3 px-6 py-4 border-t border-slate-800">
                    <button wire:click="$set('showModal', false)"
                            class="flex-1 px-4 py-2.5 text-sm text-slate-400 bg-slate-800 hover:bg-slate-700 rounded-xl transition-colors">Cancel</button>
                    <button wire:click="save" wire:loading.attr="disabled"
                            class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-brand-600 hover:bg-brand-500 rounded-xl transition-colors disabled:opacity-50">
                        <span wire:loading.remove wire:target="save">{{ $stagiaireId ? 'Update' : 'Create' }}</span>
                        <span wire:loading wire:target="save">Saving…</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if ($confirmDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div class="bg-slate-900 border border-slate-700 rounded-2xl w-full max-w-sm shadow-2xl p-6 text-center">
                <h3 class="text-white font-semibold mb-1">Delete Trainee?</h3>
                <p class="text-slate-500 text-sm mb-6">This will remove the trainee from the system.</p>
                <div class="flex gap-3">
                    <button wire:click="$set('confirmDelete', false)"
                            class="flex-1 px-4 py-2.5 text-sm text-slate-400 bg-slate-800 hover:bg-slate-700 rounded-xl transition-colors">Cancel</button>
                    <button wire:click="delete"
                            class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-red-700 hover:bg-red-600 rounded-xl transition-colors">Delete</button>
                </div>
            </div>
        </div>
    @endif

</div>
</div>
