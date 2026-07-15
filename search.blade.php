<section class="max-w-7xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Kolom Hasil Pencarian -->
    <div class="md:col-span-2 space-y-6">

        <h3 class="text-xl font-bold text-green-800">
            <i class="fa fa-search"></i>
            Hasil Pencarian untuk "{{ $keyword }}"
        </h3>

        @forelse($index as $row)

            <div class="border-b pb-4 hover:bg-gray-50 transition rounded-md p-3">

                <!-- Tipe Konten -->
                <span class="text-xs px-2 py-1 rounded bg-gray-200 text-gray-700">
                    {{ ucfirst($row->type ?? 'Konten') }}
                </span>

                <!-- Judul -->
                <h3 class="text-lg font-semibold text-green-800 mt-2 hover:underline">
                    <a href="{{ $row->link }}">
                        {{ $row->title }}
                    </a>
                </h3>

                <!-- Meta -->
                <p class="text-sm text-gray-500 mt-1">
                    🗓️ {{ $row->created }}
                </p>

                <!-- Ringkasan -->
                <p class="text-sm text-gray-600 mt-2 line-clamp-3">
                    {{ $row->short_content }}
                </p>

            </div>

        @empty

            <div class="p-6 bg-gray-100 rounded-lg text-center text-gray-600">
                Tidak ditemukan hasil untuk
                <b>"{{ request('q') }}"</b>
            </div>

        @endforelse

        {{ $index->links('pagination::tailwind') }}

    </div>

    <!-- Sidebar -->
    {{ get_element('sb') }}

</section>