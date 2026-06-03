<div>
    {{-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca --}}
    <div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Groups</h1>
            <p class="text-slate-500 text-sm mt-1">Manage training groups</p>
        </div>
        <button type="button" wire:click="openCreate"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Group
        </button>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input wire:model.debounce.300ms="search" type="text" placeholder="Search groups…"
                   class="w-full pl-10 pr-4 py-2.5 bg-slate-900 border border-slate-800 focus:border-brand-600 text-white text-sm rounded-xl outline-none transition-colors placeholder-slate-600" />
        </div>
        <select wire:model="filterFormation"
                class="bg-slate-900 border border-slate-800 focus:border-brand-600 text-white text-sm px-3.5 py-2.5 rounded-xl outline-none transition-colors">
            <option value="">All Formations</option>
            @foreach ($formations as $f)
                <option value="{{ $f->id }}">{{ $f->intitule }}</option>
            @endforeach
        </select>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">#</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Group Name</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Formation</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Trainees</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Created</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($groupes as $groupe)
                        <tr class="hover:bg-slate-800/40 transition-colors group">
                            <td class="px-5 py-3.5 text-slate-600 font-mono text-xs">{{ $groupe->id }}</td>
                            <td class="px-5 py-3.5 text-white font-medium">{{ $groupe->nom }}</td>
                            <td class="px-5 py-3.5">
                                <span class="text-xs bg-brand-900/40 text-brand-400 border border-brand-800 px-2 py-0.5 rounded-lg">
                                    {{ $groupe->formation->intitule ?? '—' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-400">{{ $groupe->stagiaires_count }}</td>
                            <td class="px-5 py-3.5 text-slate-500 text-xs font-mono">{{ $groupe->created_at->format('d/m/Y') }}</td>
                            <td class="px-5 py-3.5 text-right"><div class="inline-flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="openEdit({{ $groupe->id }})"
                                            class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button wire:click="confirmDelete({{ $groupe->id }})"
                                            class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-red-950 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-600">No groups found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $groupes->links() }}</div>

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
             wire:click.self="$set('showModal', false)">
            <div class="bg-slate-900 border border-slate-700 rounded-2xl w-full max-w-md shadow-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
                    <h2 class="text-white font-semibold">{{ $groupeId ? 'Edit Group' : 'New Group' }}</h2>
                    <button wire:click="$set('showModal', false)" class="text-slate-500 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-slate-400 text-xs font-medium mb-1.5">Group Name <span class="text-red-500">*</span></label>
                        <input wire:model="nom" type="text" placeholder="e.g. Group A"
                               class="w-full bg-slate-800 border border-slate-700 focus:border-brand-600 text-white text-sm px-3.5 py-2.5 rounded-xl outline-none transition-colors placeholder-slate-600" />
                        @error('nom') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-slate-400 text-xs font-medium mb-1.5">Formation <span class="text-red-500">*</span></label>
                        <select wire:model="formation_id"
                                class="w-full bg-slate-800 border border-slate-700 focus:border-brand-600 text-white text-sm px-3.5 py-2.5 rounded-xl outline-none transition-colors">
                            <option value="">Select a formation…</option>
                            @foreach ($formations as $f)
                                <option value="{{ $f->id }}">{{ $f->intitule }} ({{ $f->duree }}h)</option>@endforeach
                        </select>
                        @error('formation_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="flex gap-3 px-6 py-4 border-t border-slate-800">
                    <button wire:click="$set('showModal', false)"
                            class="flex-1 px-4 py-2.5 text-sm text-slate-400 bg-slate-800 hover:bg-slate-700 rounded-xl transition-colors">Cancel</button>
                    <button wire:click="save" wire:loading.attr="disabled"
                            class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-brand-600 hover:bg-brand-500 rounded-xl transition-colors disabled:opacity-50">
                        <span wire:loading.remove wire:target="save">{{ $groupeId ? 'Update' : 'Create' }}</span>
                        <span wire:loading wire:target="save">Saving…</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if ($confirmDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div class="bg-slate-900 border border-slate-700 rounded-2xl w-full max-w-sm shadow-2xl p-6 text-center">
                <h3 class="text-white font-semibold mb-1">Delete Group?</h3>
                <p class="text-slate-500 text-sm mb-6">All trainees in this group will also be deleted.</p>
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
