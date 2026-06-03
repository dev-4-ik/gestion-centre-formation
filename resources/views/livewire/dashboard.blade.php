<div>
    {{-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison --}}
    <div class="space-y-8">

    <div>
        <h1 class="text-2xl font-bold text-white">Dashboard</h1>
        <p class="text-slate-500 text-sm mt-1">Training Center Overview</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-brand-700 transition-colors group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-brand-900/50 flex items-center justify-center group-hover:bg-brand-700 transition-colors">
                    <svg class="w-5 h-5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="text-xs text-slate-600 font-mono">TOTAL</span>
            </div>
            <p class="text-3xl font-bold text-white font-mono">{{ $stats['formations'] }}</p>
            <p class="text-slate-400 text-sm mt-1">Formations</p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-violet-700 transition-colors group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-violet-900/40 flex items-center justify-center group-hover:bg-violet-700 transition-colors">
                    <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-slate-600 font-mono">TOTAL</span>
            </div>
            <p class="text-3xl font-bold text-white font-mono">{{ $stats['groupes'] }}</p>
            <p class="text-slate-400 text-sm mt-1">Groups</p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-emerald-700 transition-colors group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-900/40 flex items-center justify-center group-hover:bg-emerald-700 transition-colors">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-xs text-slate-600 font-mono">TOTAL</span>
            </div>
            <p class="text-3xl font-bold text-white font-mono">{{ $stats['stagiaires'] }}</p>
            <p class="text-slate-400 text-sm mt-1">Trainees</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <!-- Recent Formations -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800">
                <h2 class="text-white font-semibold text-sm">Recent Formations</h2>
                <a href="{{ route('formations.index') }}" class="text-brand-400 text-xs hover:text-brand-300">View all →</a>
            </div>
            <div class="divide-y divide-slate-800">
                @forelse ($recentFormations as $f)<div class="flex items-center justify-between px-5 py-3 hover:bg-slate-800/50 transition-colors">
                        <div>
                            <p class="text-white text-sm font-medium">{{ $f->intitule }}</p>
                            <p class="text-slate-500 text-xs mt-0.5">{{ $f->duree }}h · {{ $f->groupes_count }} groups · {{ $f->stagiaires_count }} trainees</p>
                        </div>
                        <span class="text-xs bg-brand-900/50 text-brand-400 border border-brand-800 px-2 py-1 rounded-lg font-mono">{{ $f->duree }}h</span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-slate-600 text-sm text-center">No formations yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Top Formations -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-800">
                <h2 class="text-white font-semibold text-sm">Top Formations by Enrollment</h2>
            </div>
            <div class="p-5 space-y-3">
                @foreach ($topFormations as $f)
                    @php $max = $topFormations->first()->stagiaires_count ?: 1; @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="text-slate-300 font-medium truncate max-w-[70%]">{{ $f->intitule }}</span>
                            <span class="text-slate-500 font-mono">{{ $f->stagiaires_count }}</span>
                        </div>
                        <div class="h-1.5 bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-brand-600 to-brand-400"
                                 style="width: {{ $max > 0 ? ($f->stagiaires_count / $max * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- Recent Trainees -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800">
            <h2 class="text-white font-semibold text-sm">Recently Added Trainees</h2>
            <a href="{{ route('stagiaires.index') }}" class="text-brand-400 text-xs hover:text-brand-300">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-800">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Group</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Formation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($recentStagiaires as $s)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="px-5 py-3 text-white font-medium">{{ $s->prenom }} {{ $s->nom }}</td>
                            <td class="px-5 py-3 text-slate-400 font-mono text-xs">{{ $s->email }}</td>
                            <td class="px-5 py-3 text-slate-400">{{ $s->groupe->nom ?? '—' }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs bg-brand-900/40 text-brand-400 border border-brand-800 px-2 py-0.5 rounded-lg">
                                    {{ $s->groupe->formation->intitule ?? '—' }}
                                </span>
                            </td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-slate-600 text-sm text-center">No trainees yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>
