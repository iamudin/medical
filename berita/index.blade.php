<section class="max-w-7xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Kolom Berita Utama (2/3 lebar) -->
    <div class="md:col-span-2 space-y-6">
        <!-- Daftar Berita -->
        <div class="grid gap-6">
            <!-- Card Berita -->
            <h3 class="text-xl font-bold text-green-800"> <i class="fa fa-newspaper"></i> Daftar Berita</h3>

            @foreach($index as $row)
                <!-- Card Berita lainnya -->
                <div class="flex flex-col md:flex-row hover:shadow-lg bg-white transition p-4 rounded-lg">
                    <img src="{{ $row->thumbnail }}"
                        class="w-full md:w-48 h-auto h-32 object-cover rounded-lg mb-4 md:mb-0 md:mr-6">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-green-800 hover:underline">
                            <a href="{{ $row->link }}">{{ $row->title }}</a>
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">🗓️ {{ $row->created }}</p>
                        <p class="text-sm text-gray-600 mt-2 line-clamp-3">{{ $row->short_content }}</p>
                        <p class="text-xs text-gray-400 mt-2">👁️ 890 Pengunjung</p>
                    </div>
                </div>
            @endforeach

            <!-- Tambahkan berita lain dengan struktur yang sama -->
        </div>
        {{ $index->links('pagination::tailwind') }}
    </div>

    <!-- Sidebar: Berita Terbaru, Pengumuman, Agenda -->
    {{ get_element('sb') }}
</section>