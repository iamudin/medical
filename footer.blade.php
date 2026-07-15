<!-- Footer -->
<section class="max-w-7xl mx-auto px-4 py-12 pb-16">
    <div id="kontak" class="rounded-3xl bg-slate-100 text-slate-900 p-8 md:p-10 border border-slate-200">
        <div class="grid md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <div class="text-sm text-slate-500">Kontak</div>
                    <h2 class="mt-1 text-2xl font-bold">{{ get_option('nama_organisasi') ?? 'Di' }}</h2>
                    <div class="mt-4 text-slate-600 leading-relaxed">Gunakan informasi di bawah ini untuk menghubungi
                        kami</div>
                </div>
                <div class="space-y-3">
                    <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200">
                        <div class="text-xs text-slate-500">Alamat</div>
                        <div class="mt-1 font-semibold text-slate-800">{{ get_option('alamat') ?? '-' }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200">
                        <div class="text-xs text-slate-500">Email</div>
                        <div class="mt-1 font-semibold text-slate-800">{{ get_option('email') ?? '-' }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200">
                        <div class="text-xs text-slate-500">Telepon</div>
                        <div class="mt-1 font-semibold text-slate-800">{{ get_option('telepon') ?? '-' }}</div>
                    </div>
                </div>
            </div>
            <div>
                @php
                    $mapUrl = null;
                    if (get_option('latitude') && get_option('longitude')) {
                        $mapUrl = map_by_coordinate(get_option('longitude'), get_option('latitude'));
                    } elseif (get_option('link_peta')) {
                        $mapUrl = get_option('link_peta');
                    }
                @endphp
                @if($mapUrl)
                    <div class="rounded-2xl overflow-hidden aspect-[10/6] bg-slate-200">
                        <iframe src="{{ $mapUrl }}" class="w-full h-full" style="border:0;" allowfullscreen=""
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                @else
                    <div class="rounded-2xl aspect-square bg-slate-200 flex items-center justify-center">
                        <div class="text-center px-6">
                            <i class="fa fa-map-marker-alt text-4xl text-slate-400 mb-3"></i>
                            <div class="text-sm text-slate-500">Peta lokasi belum tersedia</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
<footer class="bg-gradient-to-br from-green-50 via-white to-green-100 text-gray-700 pt-4">

    <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">

        <!-- Logo & Deskripsi -->
        <div>
            <h2 class="text-2xl font-bold text-blue-600">{{get_option('nama_organisasi')}}</h2>
            <p class="mt-3 text-sm leading-relaxed text-gray-600">
                {{get_option('keterangan_organisasi')}}
                <br>
            </p>
            <div class="flex space-x-3 mt-4">
                <a href="{{ get_option('twitter') }}"
                    class="p-2 bg-white rounded-full shadow hover:bg-blue-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M22.46 6c-.77.35-1.6.58-2.46.69a4.24 4.24 0 0 0 1.86-2.35 8.34 8.34 0 0 1-2.67 1.03 4.17 4.17 0 0 0-7.12 3.8A11.84 11.84 0 0 1 3.1 4.67a4.17 4.17 0 0 0 1.3 5.56 4.16 4.16 0 0 1-1.89-.52v.05a4.18 4.18 0 0 0 3.35 4.09c-.45.12-.93.18-1.43.18-.35 0-.68-.03-1-.09a4.18 4.18 0 0 0 3.9 2.9 8.36 8.36 0 0 1-5.18 1.79c-.34 0-.67-.02-1-.06a11.79 11.79 0 0 0 6.38 1.87c7.65 0 11.84-6.34 11.84-11.84 0-.18 0-.36-.01-.54A8.28 8.28 0 0 0 22.46 6z" />
                    </svg>
                </a>
                <a href="{{ get_option('facebook') }}"
                    class="p-2 bg-white rounded-full shadow hover:bg-blue-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M22.23 0H1.77C.8 0 0 .8 0 1.77v20.46C0 23.2.8 24 1.77 24h11.02V14.7h-3v-3.6h3V8.4c0-3 1.83-4.6 4.5-4.6 1.28 0 2.38.1 2.7.14v3.14h-1.86c-1.47 0-1.76.7-1.76 1.73v2.29h3.53l-.46 3.6h-3.07V24h6.02c.97 0 1.77-.8 1.77-1.77V1.77C24 .8 23.2 0 22.23 0z" />
                    </svg>
                </a>
                <a href="{{ get_option('instagram') }}"
                    class="p-2 bg-white rounded-full shadow hover:bg-pink-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-600" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M7.75 2C4.57 2 2 4.57 2 7.75v8.5C2 19.43 4.57 22 7.75 22h8.5C19.43 22 22 19.43 22 16.25v-8.5C22 4.57 19.43 2 16.25 2h-8.5zm0 2h8.5C18.55 4 20 5.45 20 7.75v8.5C20 18.55 18.55 20 16.25 20h-8.5C5.45 20 4 18.55 4 16.25v-8.5C4 5.45 5.45 4 7.75 4zm8.75 1.5a1.25 1.25 0 100 2.5 1.25 1.25 0 000-2.5zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Navigasi -->
        @foreach(collect(get_menu('footer'))->take(2) as $row)
            <div>
                <h3 class="text-lg font-semibold text-blue-700">{{$row->name}}</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach($row->sub as $row2)
                        <li><a href="{{ $row2->url }}" class="hover:text-blue-600">{{$row2->name}}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach


        <!-- Kontak -->
        <div>
            <h3 class="text-lg font-semibold text-blue-700">Kontak Kami</h3>
            <ul class="mt-3 space-y-2 text-sm">
                <li>📍 {{ get_option('alamat') }}</li>
                <li>📞 {{ get_option('telepon') }}</li>
                <li>✉️ {{ get_option('email') }}</li>
            </ul>
        </div>

    </div>

    <div class="border-t border-blue-200 mt-6">
        <p class="text-center text-sm text-gray-500 py-4">
            © 2026 {{ get_option('nama_organisasi') }} Semua Hak Dilindungi.
        </p>
    </div>
</footer>

<script>
    // small interactions
    const btnMenu = document.getElementById('btn-menu');
    const mobileMenu = document.getElementById('mobile-menu');
    btnMenu && btnMenu.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
</script>


</body>

</html>