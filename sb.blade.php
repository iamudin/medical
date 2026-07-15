<aside class="space-y-6 sticky top-[90px] self-start">
  <div class=" rounded-lg p-4 pb-0 pt-0 pr-0 ps-0 shadow text-center">
    <img src="{{ get_banner('sidebar')?->image }}" alt="Banner Info" class="rounded h-auto w-full object-cover">

  </div>
  <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg shadow">
    <h2 class="text-lg font-semibold text-yellow-700 mb-2 flex"><svg xmlns="http://www.w3.org/2000/svg"
        class="w-6 h-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5l6 4v6l-6 4V5z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 9v6a2 2 0 0 0 2 2h1V7H7a2 2 0 0 0-2 2z" />
      </svg>
      Pengumuman</h2>
    <ul class="space-y-2 text-sm text-yellow-800">
      @foreach(query()->index_limit('pengumuman', 8) as $row)
        <li><a href="/{{ $row->url }}" class="">📢 {{$row->title}} - {{ $row->created_at->diffForhumans() }}</a></li>
      @endforeach
    </ul>
  </div>
  <!-- Berita Terbaru -->
  <div class="bg-white p-4 rounded-lg shadow">
    <h2 class="text-lg font-semibold text-green-800 mb-4 border-b pb-2 flex"> <svg xmlns="http://www.w3.org/2000/svg"
        class="w-6 h-6 text-orange-500 mr-2" viewBox="0 0 24 24" fill="currentColor">
        <path d="M6.18 17.82a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
        <path d="M3 10.5v3a7.5 7.5 0 0 1 7.5 7.5h3c0-5.8-4.7-10.5-10.5-10.5z" />
        <path d="M3 3v3c8.28 0 15 6.72 15 15h3C21 11.06 12.94 3 3 3z" />
      </svg> Berita Terakhir</h2>
    <ul class="space-y-4 text-sm text-gray-700">
      @foreach(query()->index_recent('berita', $detail?->id ?? null) as $row)
        <li class="flex gap-3">
          <img src="{{ $row->thumbnail }}" class="w-20 h-16 object-cover rounded shadow" alt="thumb">
          <div>
            <a data-title="{{ $row->title }}" href="/{{ $row->url }}"
              class="font-semibold hover:text-green-700 block">{{ $row->title }}</a>
            <span class="text-xs text-gray-500"> <i class="fa-solid fa-clock-rotate-left"></i> {{ $row->created }}</span>
          </div>
        </li>
      @endforeach

    </ul>
  </div>

  <!-- Kategori Berita -->
  <div class="bg-white p-4 rounded-lg shadow">
    <h2 class="text-lg font-semibold text-green-800 mb-3 border-b pb-2 flex"><svg xmlns="http://www.w3.org/2000/svg"
        class="w-6 h-6 text-slate-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
      </svg>

      Kategori</h2>
    <ul class="space-y-2 text-sm">
      <li class="flex justify-between items-center">
        <span class="text-gray-700">Pemerintahan</span>
        <span class="bg-green-100 text-green-800 text-xs px-2 py-0.5 rounded">12</span>
      </li>
      <li class="flex justify-between items-center">
        <span class="text-gray-700">Layanan</span>
        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-0.5 rounded">8</span>
      </li>
      <li class="flex justify-between items-center">
        <span class="text-gray-700">Darurat</span>
        <span class="bg-red-100 text-red-800 text-xs px-2 py-0.5 rounded">5</span>
      </li>
      <li class="flex justify-between items-center">
        <span class="text-gray-700">Ekonomi</span>
        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded">9</span>
      </li>
    </ul>
  </div>

  <!-- Pengumuman -->


</aside>