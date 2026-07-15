<!-- Tracking -->

<!-- Hero Section -->
<section class="bg-green-600 text-white py-16">
  <div class="max-w-4xl mx-auto text-center px-6">
    <h2 class="text-3xl md:text-4xl font-bold mb-4">
      Whistleblowing System (WBS)
    </h2>
    <p class="text-lg">
      Laporkan dugaan pelanggaran, penyalahgunaan wewenang, atau tindakan tidak etis
      di lingkungan Puskesmas secara aman dan rahasia.
    </p>
  </div>
</section>
<section id="tracking" class="py-16 bg-gray-100">
  <div class="max-w-3xl mx-auto px-6">
    @if(request('success') && query()->whereTitle(request('success'))->count())
    <div class="p-4 mb-4 text-green-800 bg-green-100 border border-green-300 rounded-lg">
      <h3> Terimakasih laporan anda berhasil dikirim dengan kode tiket <b>{{ request('success') }}</b> <br>Gunakan tiket
        tersebut untuk memantau progress / status laporan.</h3>
    </div>
    @endif
    @if(request('ticket'))
    @if(query()->whereTitle(request('ticket'))->exists())
    @php
        $laporan = query()->whereTitle(request('ticket'))->first();
        $status = $laporan->data_field['status_laporan'] ?? 'Baru';

        // Tentukan warna berdasarkan status
        $color = match ($status) {
            'Baru' => 'blue',
            'Proses' => 'yellow',
            'Selesai' => 'green',
            default => 'gray'
        };
    @endphp

    <div class="p-4 mb-4 border rounded-lg
                                                                                                    bg-{{ $color }}-100
                                                                                                    text-{{ $color }}-800
                                                                                                    border-{{ $color }}-300">

      <h3 class="font-semibold mb-2">
        Status Laporan Anda
      </h3>

      <p>
        Kode Tiket:
        <b>#{{ request('ticket') }}</b>
      </p>

      <p>
        Status Saat Ini:
        <b>{{ $status }}</b>
      </p>
      @if(isset($laporan->field?->isi_tanggapan) && strlen($laporan->field?->isi_tanggapan) > 2)
      <p>
        Tanggapan :<br>
        <b>{{ $laporan->field?->isi_tanggapan ?? null }}</b>
      </p>
      @endif
    </div>
    @else
    <div class="p-4 mb-4 text-red-800 bg-red-100 border border-red-300 rounded-lg">
      <h3> Laporan dengan tiket {{ request('ticket') }} tidak ditemukan.</h3>
    </div>
    @endif
    @endif
    <h3 class="text-2xl font-bold mb-6 text-center">Cek Status Laporan</h3>

    <form class="flex flex-col md:flex-row gap-4" method="get">
      <input style="font-size:20px" maxlength="6" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required name="ticket" type="text" class="flex-1 border rounded-lg p-3 focus:ring-2 focus:ring-green-500" placeholder="Masukkan Nomor Tiket Laporan">
      <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
        Cek Status
      </button>
    </form>
  </div>
</section>
<!-- Statistik Laporan -->
<section class="pb-16 bg-gray-100">
  <div class="max-w-6xl mx-auto px-6">

    <h3 class="text-2xl font-bold text-center mb-12">
      Statistik Laporan WBS
    </h3>

    <!-- Ringkasan Angka -->
    <div class="grid md:grid-cols-3 gap-6 mb-12">

      <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-green-600">
        <p class="text-sm text-gray-500">Total Laporan Masuk</p>
        <h4 class="text-4xl font-bold text-green-600 mt-2">{{query()->published()->whereType('wbs')->count()}}</h4>
        <p class="text-xs text-gray-400 mt-2">Periode 2026</p>
      </div>

      <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-blue-600">
        <p class="text-sm text-gray-500">Laporan Ditanggapi</p>
        <h4 class="text-4xl font-bold text-blue-600 mt-2">{{query()->published()->whereType('wbs')->where('data_field->status_laporan', 'Selesai')->count()}}</h4>
        <p class="text-xs text-gray-400 mt-2">81% terselesaikan</p>
      </div>

      <div class="bg-white shadow-lg rounded-xl p-6 text-center border-t-4 border-red-600">
        <p class="text-sm text-gray-500">Dalam Proses</p>
        <h4 class="text-4xl font-bold text-red-600 mt-2">{{query()->published()->whereType('wbs')->where('data_field->status_laporan', 'Proses')->count()}}</h4>
        <p class="text-xs text-gray-400 mt-2">Sedang diverifikasi</p>
      </div>

    </div>

 
  </div>
</section>

<!-- Form Laporan -->
<section id="lapor" class="bg-white py-16">
  <div class="max-w-4xl mx-auto px-6">
    <h3 class="text-2xl font-bold mb-8 text-center">Form Pengaduan</h3>
@if(request('kirim_laporan') && request()->isMethod('post'))
    @php

        $pelapor = request('nama_pelapor', '-');
        $kontak = request('kontak', '-');
        $category = request('category_id');
        $uraian_laporan = request('uraian_laporan', '-');
        $bukti = request()->file('bukti');

        $data = [
            'kontak' => $kontak,
            'uraian_laporan' => $uraian_laporan,
            'nama_pelapor' => $pelapor,
            'status_laporan' => 'Baru'
        ];

        $allowedMime = ['image/png', 'image/jpeg'];

        $create = query()->create([
            'title' => rand(111111, 999999),
            'type' => 'wbs',
            'user_id' => 1,
            'data_field' => $data,
            'category_id' => $category
        ]);

        $mimeError = false;

        if ($bukti) {

            if (!$bukti->isValid() || !in_array($bukti->getMimeType(), $allowedMime)) {
                $mimeError = true;
            }

            if (!$mimeError) {

                $img = $create->addFile([
                    'file' => $bukti,
                    'purpose' => 'Bukti Laporan ' . $create->id,
                    'mime_type' => $allowedMime
                ]);

                $create->update([
                    'data_field' => array_merge($data, ['bukti' => $img])
                ]);
            }
        }

        if ($mimeError) {

            // 🔥 Hapus data yang sudah dibuat
            $create->delete();

            echo '
        <div class="p-4 mb-4 text-red-800 bg-red-100 border border-red-300 rounded-lg">
            Format file tidak didukung. Hanya PNG dan JPG yang diperbolehkan.
        </div>
        ';

        } else {

            echo '<script>
            window.location.href="/wbs?success=' . $create->title . '"
        </script>';
        }

    @endphp
@endif

    <form class="space-y-6" action="{{ request()->fullUrl() }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div>
        <label class="block font-medium mb-2">Nama Pelapor (Opsional)</label>
        <input type="text" name="nama_pelapor" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-green-500" placeholder="Masukkan nama (boleh dikosongkan)" required>
      </div>

      <div>
        <label class="block font-medium mb-2">Email / No HP (Opsional)</label>
        <input name="kontak" type="text" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-green-500" placeholder="Untuk keperluan klarifikasi" required>
      </div>

      <div>
        <label class="block font-medium mb-2">Jenis Pelanggaran</label>
        <select required name="category_id" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-green-500">
          @foreach(query()->index_category('wbs', true) as $row)
          <option value="{{ $row->id }}">{{ $row->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block font-medium mb-2">Uraian Laporan</label>
        <textarea required name="uraian_laporan" rows="5" class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-green-500" placeholder="Jelaskan kronologi kejadian secara lengkap"></textarea>
      </div>

      <div>
        <label class="block font-medium mb-2">Upload Bukti (Opsional)</label>
        <input accept="image/png,image/jpeg" required name="bukti" type="file" class="w-full border rounded-lg p-2">
      </div>

      <button type="submit" name="kirim_laporan" value="yes" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
        Kirim Laporan
      </button>

    </form>
  </div>
</section>

<!-- Footer -->