{{-- resources/views/tim-medis.blade.php --}}
    <main id="tim-medis" class="max-w-7xl mx-auto  sm:px-6  pt-12 pb-2">


            <!-- Header -->
    <div class="mb-8 flex flex-col gap-6 px-4">
        <!-- Judul -->
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800">Daftar Tim Medis</h1>
            <p class="text-sm text-slate-500 mt-1">
                Temukan dokter, perawat, dan tenaga medis kami beserta spesialisasi dan jadwal praktik.
            </p>
        </div>
    
        <!-- Search & Filter -->
        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-3 sm:gap-4 w-full --">
    
            <!-- Kolom Pencarian -->
            <div class="relative w-full sm:flex-1">
                <input id="searchInput" type="search" placeholder="Cari nama atau spesialisasi..."
                    class="w-full px-4 py-2 rounded-full border border-gray-200 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-200" />
                <button id="clearSearch" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">✕</button>
            </div>
    
            <!-- Filter Spesialisasi -->
            <select id="filterSpecialty"
                class="w-full sm:w-auto px-4 py-2 rounded-lg border border-gray-200 bg-white shadow-sm focus:ring-2 focus:ring-teal-200">
                <option value="">Semua Spesialis</option>
                @foreach(query()->index_category('tim-medis') as $spec)
                    <option value="{{ $spec->name }}">{{ $spec->name }}</option>
                @endforeach
            </select>
    
            <!-- Tombol Reset -->
            <button id="resetFilters"
                class="w-full sm:w-auto px-4 py-2 rounded-lg bg-white border border-gray-200 shadow-sm text-sm hover:bg-slate-50">
                Reset
            </button>
        </div>
    </div>


            <!-- Grid tim medis -->
            <div id="teamGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-4">
                @foreach(query()->index('tim-medis') as $member)
                    <article
                        class="team-card bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 transition transform hover:-translate-y-1"
                        data-name="{{ Str::lower($member->title) }}" data-specialty="{{ Str::lower($member->category->name) }}">
                        <div class="p-5 flex gap-4 items-center">
                            <div class="w-20 h-20 rounded-full overflow-hidden flex-shrink-0 bg-slate-100">
                                <img src="{{ $member->thumbnail ?? '/images/avatar-placeholder.png' }}"
                                    alt="Foto {{ $member->title }}" class="w-full h-full object-cover" />
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-semibold text-slate-800 truncate">{{ $member->title }}</h3>
                                <p class="text-sm text-teal-600 font-medium mt-1">{{ $member->category->name }}</p>

                                <div class="mt-3 flex items-center gap-2">
                                    <a href="{{ $member->link }}"
                                        class="open-detail px-3 py-1.5 bg-teal-600 text-white text-sm rounded-full shadow-sm hover:bg-teal-700">Lihat Profil</a>

                                    @if($member->field?->no_hp)
                                        <a href="tel:{{ $member->field?->no_hp }}"
                                            class="px-3 py-1.5 border border-gray-200 rounded-full text-sm text-slate-700 hover:bg-slate-50">Hubungi</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="px-5 pb-4 pt-4 text-xs text-slate-400 border-t border-gray-100">
                            <span class="inline-block mr-3 text-green-500">Praktik: {{ $member->field->hari_praktek ?? '—' }}</span>
                            <span class="text-red-500">Jam: {{ $member->field->jam_praktek ?? '—' }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

    <!-- Modal Profil -->
  


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchInput');
            const clearSearchBtn = document.getElementById('clearSearch');
            const filterSpecialty = document.getElementById('filterSpecialty');
            const resetFilters = document.getElementById('resetFilters');
            const teamGrid = document.getElementById('teamGrid');
            const cards = Array.from(teamGrid.querySelectorAll('.team-card'));
            const shownCount = document.getElementById('shownCount');

            function applyFilters() {
                const q = (searchInput.value || '').trim().toLowerCase();
                const spec = (filterSpecialty.value || '').trim().toLowerCase();

                let shown = 0;
                cards.forEach(card => {
                    const name = card.dataset.name || '';
                    const specialty = card.dataset.specialty || '';

                    const matchesQuery = !q || name.includes(q) || specialty.includes(q);
                    const matchesSpec = !spec || specialty === spec;

                    if (matchesQuery && matchesSpec) {
                        card.classList.remove('hidden');
                        shown++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                shownCount.textContent = shown;
                clearSearchBtn.classList.toggle('hidden', !q);
            }

            searchInput.addEventListener('input', applyFilters);
            filterSpecialty.addEventListener('change', applyFilters);
            resetFilters.addEventListener('click', () => {
                searchInput.value = '';
                filterSpecialty.value = '';
                applyFilters();
            });

            clearSearchBtn.addEventListener('click', () => {
                searchInput.value = '';
                applyFilters();
            });

          
            closeModal.addEventListener('click', closeModalFn);
            modalBackdrop.addEventListener('click', closeModalFn);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeModalFn();
            });

            // initial filter
            applyFilters();
        });
    </script>
</main>