<main id="home" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-2">
    <section class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <div>
            <p class="mt-0 text-slate-600 font-bold">Selamat datang di Website Resmi</p>
            <h1 class="text-3xl sm:text-4xl font-bold text-[var(--blue-mid)] leading-tight">
                {{ get_option('nama_organisasi') }}
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-sm font-medium text-slate-600">
                <span class="bg-slate-100 px-3 py-1 rounded-full border border-slate-200 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-red-500"></i> {{ get_option('alamat') }}
                </span>


            </div>

            <div class="mt-6 flex gap-3">
                <a href="#layanan"
                    class="px-5 py-3 rounded-lg bg-gradient-to-r from-[var(--blue-mid)] to-[var(--green-mid)] text-white font-medium shadow">Lihat
                    Layanan</a>

            </div>

            <div class="mt-8 grid grid-cols-2 sm:grid-cols-2 gap-3">
                <div class="p-3 bg-white rounded-lg shadow-sm text-center">
                    <div class="text-sm text-slate-500">Jam Pelayanan</div>
                    <div class="font-semibold">{!! get_option('jam_kerja') ?? '24 Jam'!!}</div>
                </div>
                <div class="p-3 bg-white rounded-lg shadow-sm text-center">
                    <div class="text-sm text-slate-500">IGD</div>
                    <div class="font-semibold">Tersedia</div>
                </div>
                <div class="p-3 bg-white rounded-lg shadow-sm text-center">
                    <div class="text-sm text-slate-500">Telepon</div>
                    <div class="font-semibold">{{ get_option('telepon') }}</div>
                </div>
                <div class="p-3 bg-white rounded-lg shadow-sm text-center">
                    <div class="text-sm text-slate-500">Alamat</div>
                    <div class="font-semibold">{{ get_option('alamat') }}</div>
                </div>
            </div>
        </div>

        @php
            $banners =
                get_banner('slider', 5);
            ;
        @endphp

        <div id="softSlider" class="relative w-full h-64 md:h-96 overflow-hidden rounded-2xl shadow-lg">
            <div class="flex transition-transform duration-700 ease-in-out" id="softSliderInner">
                @foreach ($banners as $image)
                    <div class="w-full flex-shrink-0">
                        <img src="{{ $image->image }}" alt="Banner" class="w-full h-full object-full rounded-2xl" />
                    </div>
                @endforeach
            </div>

            <!-- Dots indicator -->
            <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2">
                @foreach ($banners as $index => $image)
                    <button
                        class="dot w-3 h-3 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-white' : 'bg-white/40' }}"
                        data-index="{{ $index }}">
                    </button>
                @endforeach
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const slider = document.getElementById('softSliderInner');
                const dots = document.querySelectorAll('#softSlider .dot');
                const total = {{ count($banners) }};
                let current = 0;

                function showSlide(index) {
                    slider.style.transform = `translateX(-${index * 100}%)`;

                    dots.forEach((dot, i) => {
                        dot.classList.toggle('bg-white', i === index);
                        dot.classList.toggle('bg-white/40', i !== index);
                    });
                }

                dots.forEach((dot, i) => {
                    dot.addEventListener('click', () => {
                        current = i;
                        showSlide(current);
                    });
                });

                // Auto-slide every 5s
                setInterval(() => {
                    current = (current + 1) % total;
                    showSlide(current);
                }, 5000);

                // --- Swipe gesture (mobile) ---
                let startX = 0;
                slider.addEventListener('touchstart', e => {
                    startX = e.touches[0].clientX;
                });

                slider.addEventListener('touchend', e => {
                    const endX = e.changedTouches[0].clientX;
                    const diff = startX - endX;
                    if (Math.abs(diff) > 50) { // minimal jarak swipe
                        if (diff > 0) {
                            current = (current + 1) % total; // swipe kiri → next
                        } else {
                            current = (current - 1 + total) % total; // swipe kanan → prev
                        }
                        showSlide(current);
                    }
                });
            });
        </script>



    </section>
    @if($sambutan = query()->detail('sambutan'))
        <section class="mt-10">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white shadow-md rounded-2xl p-8 border border-gray-100">
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                        <!-- Foto pimpinan -->
                        <img src="{{$sambutan->thumbnail}}" alt="Foto Pimpinan"
                            class="w-28 h-28 rounded-full object-cover shadow-md" />

                        <!-- Isi sambutan -->
                        <div>
                            <h3 class="text-2xl font-semibold text-gray-800 mb-2">{{ $sambutan->field->nama }}</h3>
                            <p class="text-sm text-teal-600 mb-4">{{$sambutan->field->jabatan}}</p>
                            <p class="text-gray-600 leading-relaxed">
                                {!! $sambutan->content !!}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Layanan -->
    <section id="layanan" class="mt-12">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-[var(--blue-mid)]">Layanan Kami</h2>
                <p class="text-slate-600 mt-2">Berikut layanan yang tesedia</p>
            </div>
            <a href="/layanan"
                class="text-[var(--blue-mid)] hover:text-[var(--green-mid)] text-sm font-medium transition">
                Lihat Semua →
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">




            @foreach(query()->index_limit('layanan', 4) as $row)
                <a href="{{$row->link}}">
                    <div class="p-5 bg-white rounded-xl shadow hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="p-3 rounded-lg bg-[var(--green-mid)]/10 text-[var(--green-mid)]">🚑</div>
                            <div>
                                <h4 class="font-semibold">{{ str($row->title)->lower()->ucfirst() }}</h4>
                                <p class="text-sm text-slate-500">{{ $row->description }}</p>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach

        </div>
    </section>
    <!-- Section baru: Berita, Download, Event -->
    <section class="mt-16 max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Informasi Terkini</h2>
                <p class="text-slate-500 mt-1">Update berita, galeri, dan unduhan terbaru.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kolom Berita Utama & List -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                @php
                    $berita = query()->index_limit('berita', 7);
                    $utama = $berita->first();
                    $lainnya = $berita->skip(1);
                @endphp

                @if($utama)
                    <!-- Berita Utama (Thumbnail Besar) -->
                    <article
                        class="relative group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <a href="{{ $utama->url }}" class="block relative w-full h-80 sm:h-[450px]">
                            <img src="{{ $utama->thumbnail }}" alt="{{ $utama->title }}"
                                class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700 ease-in-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 sm:p-8">
                                <span
                                    class="inline-block px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded-full mb-3 shadow-sm">Berita
                                    Utama</span>
                                <h3
                                    class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-3 leading-tight group-hover:text-green-400 transition-colors">
                                    {{ $utama->title }}
                                </h3>
                                <div class="flex items-center text-gray-300 text-sm">
                                    <i class="far fa-calendar-alt mr-2"></i> {{ $utama->created_at->format('d F Y') }}
                                </div>
                            </div>
                        </a>
                    </article>
                @endif

                <!-- Berita Lainnya Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($lainnya as $row)
                        <a href="{{ $row->url }}"
                            class="group bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-4 hover:shadow-md transition-all duration-300">
                            <div class="flex-shrink-0 overflow-hidden rounded-lg">
                                <img src="{{ $row->thumbnail }}"
                                    class="w-24 h-24 sm:w-28 sm:h-28 object-cover transform group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="flex flex-col justify-center">
                                <h4
                                    class="text-sm sm:text-base font-semibold text-gray-800 leading-snug group-hover:text-[var(--blue-mid)] transition-colors line-clamp-3">
                                    {{ $row->title }}
                                </h4>
                                <div class="text-xs text-slate-500 mt-2 flex items-center">
                                    <i class="far fa-clock mr-1"></i> {{ $row->created_at->format('d M Y') }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="text-right">
                    <a href="/berita"
                        class="inline-flex items-center text-sm font-medium text-[var(--blue-mid)] hover:text-[var(--green-mid)] transition-colors">
                        Lihat semua berita <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>

            <!-- Kolom Galeri & Download -->
            <div class="space-y-8">
                <!-- Galeri -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-lg text-gray-900">
                            <i class="fa fa-images text-[var(--blue-mid)] mr-2"></i> Galeri Kegiatan
                        </h3>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach(query()->index_limit('galeri', 6) as $row)
                            <a href="{{ $row->url }}" class="relative group overflow-hidden rounded-xl">
                                <img src="{{ $row->thumbnail }}" alt="{{ $row->title }}"
                                    class="w-full h-28 object-cover transform group-hover:scale-110 transition duration-500">
                                <div
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <i class="fa fa-search-plus text-white text-xl"></i>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <div class="text-center mt-5 pt-4 border-t border-gray-50">
                        <a href="/galeri"
                            class="text-sm font-medium text-[var(--blue-mid)] hover:text-[var(--green-mid)] transition-colors">
                            Semua Galeri →
                        </a>
                    </div>
                </div>

                <!-- Download -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-semibold text-lg text-gray-900 mb-4">
                        <i class="fa fa-download text-[var(--green-mid)] mr-2"></i> Unduhan Terbaru
                    </h3>
                    <ul class="space-y-3">
                        @foreach(query()->index_limit('download', 5) as $row)
                            @php
                                $file = $row->field?->file ?? '';
                                $ext = media($file)->extension();
                                $size = media($file)->size();
                                $hits = media($file)->hits();
                            @endphp
                            <li
                                class="flex items-center justify-between p-3 hover:bg-slate-50 rounded-lg transition-colors border border-transparent hover:border-slate-100">
                                <div class="flex-1 min-w-0 pr-4">
                                    <span class="text-sm text-slate-700 font-medium truncate block"><a
                                            href="{{ $row->link }}">{{$row->title}}</a></span>
                                    <div class="flex items-center gap-2 mt-1 text-xs text-slate-500">
                                        @if($ext && $ext !== 'N/A')
                                            <span
                                                class="uppercase bg-slate-100 px-1.5 py-0.5 rounded text-[10px] font-semibold">{{ $ext }}</span>
                                        @endif
                                        <span>{{ $size }}</span>
                                        <span class="text-slate-300">•</span>
                                        <span><i class="fa fa-download mr-1"></i>{{ $hits }}</span>
                                    </div>
                                </div>
                                <a href="{{ media_exists($file) ? media_download($file) : '' }}"
                                    class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-full bg-blue-50 text-[var(--blue-mid)] hover:bg-[var(--blue-mid)] hover:text-white transition-colors">
                                    <i class="fa fa-arrow-down text-xs"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <div class="text-center mt-5 pt-4 border-t border-gray-50">
                        <a href="/download"
                            class="text-sm font-medium text-[var(--green-mid)] hover:text-[var(--blue-mid)] transition-colors">
                            Semua Unduhan →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Dokter -->
    <section id="dokter" class="mt-12">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-[var(--blue-mid)]">Tim Medis</h2>
                <p class="text-slate-600 mt-2">Dokter dan tenaga kesehatan profesional kami.</p>
            </div>
            <a href="/tim-medis"
                class="text-[var(--blue-mid)] hover:text-[var(--green-mid)] text-sm font-medium transition">
                Lihat Semua →
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <!-- Doctor card example (repeatable) -->

            @foreach(query()->published()->onType('tim-medis')->with('category')->select('id', 'media', 'title', 'category_id', 'url')->inRandomOrder()->limit(3)->get() as $row)
                <div class="p-4 bg-white rounded-xl shadow text-center">
                    <img class="mx-auto w-28 h-28 rounded-full object-cover" src="{{ $row->thumbnail }}" alt="dr">
                    <h4 class="mt-4 font-semibold">{{$row->title}}</h4>
                    <p class="text-sm text-slate-500">{{ $row->category?->name ?? null }}</p>
                    <div class="mt-3 flex justify-center gap-2">
                        <a href="{{ $row->link }}" class="px-3 py-1 rounded-md border text-sm">Profil & Jadwal</a>
                    </div>
                </div>
            @endforeach

        </div>
    </section>





    <section class="pt-16 to-slate-50">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-semibold text-gray-800 mb-2">Artikel Kesehatan Terbaru</h2>
                <p class="text-gray-500 text-sm">Baca berbagai artikel bermanfaat seputar kesehatan, gaya hidup, dan
                    tips medis.</p>
            </div>

            <!-- Grid Artikel -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach(query()->index_limit('article', 3) as $article)
                    <div
                        class="group bg-white rounded-2xl shadow-sm overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative overflow-hidden">
                            <img src="{{ $article->thumbnail }}" alt="{{ $article->title}}"
                                class="w-full h-52 object-cover transition-transform duration-500 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </div>
                        <div class="p-6">
                            <h3
                                class="font-semibold text-lg text-gray-800 mb-2 group-hover:text-[var(--blue-mid)] transition-colors">
                                {{ $article->title}}
                            </h3>
                            <p class="text-sm text-gray-500 mb-4">{{ $article->short_content }}</p>
                            <a href="{{ $article->link }}"
                                class="inline-flex items-center text-[var(--green-mid)] text-sm font-medium hover:underline">
                                Baca Selengkapnya
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pt-16 px-6 pb-16  to-slate-50">
        <div class="max-w-4xl mx-auto text-center mb-10">
            <h2 class="text-3xl font-semibold text-gray-800 mb-2">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-gray-500 text-sm">Temukan jawaban atas pertanyaan umum seputar layanan
                {{ get_option('nama_organisasi') }}.
            </p>
        </div>

        <div class="max-w-7xl mx-auto space-y-4">
            <!-- FAQ Item -->


            @foreach(query()->onType('faq')->published()->get() as $row)
                <div
                    class="faq-item bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden transition-all duration-300">
                    <button class="faq-toggle w-full text-left px-6 py-4 flex justify-between items-center">
                        <span class="font-medium text-gray-800">{{$row->title}}</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="faq-content px-6 pb-4 text-gray-600 text-sm hidden">
                        {!! $row->content!!}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const toggles = document.querySelectorAll(".faq-toggle");

            toggles.forEach(btn => {
                btn.addEventListener("click", () => {
                    const content = btn.nextElementSibling;
                    const icon = btn.querySelector("svg");

                    // Tutup semua lainnya
                    document.querySelectorAll(".faq-content").forEach(c => {
                        if (c !== content) c.classList.add("hidden");
                    });
                    document.querySelectorAll(".faq-toggle svg").forEach(i => {
                        if (i !== icon) i.classList.remove("rotate-180");
                    });

                    // Toggle saat ini
                    content.classList.toggle("hidden");
                    icon.classList.toggle("rotate-180");
                });
            });
        });
    </script>



</main>