<main id="tim-medis" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-2">

    <div
        class="rounded-2xl md:flex md:items-start gap-10 transition-transform duration-500 hover:scale-[1.01]">
        <!-- Foto Dokter -->
        <div class="md:w-1/3 flex justify-center">
            <img src="{{ $detail->thumbnail }}" alt="Foto Dokter"
                class="rounded-2xl shadow-lg w-64 h-80 object-cover">
        </div>

        <!-- Info Dokter -->
        <div class="md:w-2/3 mt-6 md:mt-0">
            <h2 class="text-2xl font-semibold text-gray-800 mb-1">{{ $detail->title }}</h2>
            <p class="text-sm text-blue-600 font-medium mb-0 pb-0">{{ $detail->category->name }}</p>
            <p class="text-gray-600 leading-relaxed mb-6 mt-0 pt-0">
               {!!$detail->content!!}
            </p>
            <div class="mt-10 shadow rounded-2xl p-3">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Jadwal Praktik</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600 border border-gray-100">
                        <thead class="bg-gray-50 text-gray-700 font-medium">
                            <tr>
                                <th class="px-4 py-3">Hari</th>
                                <th class="px-4 py-3">Jam</th>
                                <th class="px-4 py-3">Tempat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detail->data ?? [] as $row)
                            
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-3">{{$row->hari}}</td>
                                <td class="px-4 py-3">{{ $row->jam }}</td>
                                <td class="px-4 py-3">{{$row->tempat}}</td>
                            </tr>
                            @endforeach

                       
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Jadwal Praktik -->
    
</main>

<!-- Tambahkan Font Awesome untuk ikon sosial -->
<script src="https://kit.fontawesome.com/a2d04b1c8f.js" crossorigin="anonymous"></script>