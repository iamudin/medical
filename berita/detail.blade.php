<!-- SECTION DETAIL BERITA -->
<main class="max-w-7xl mx-auto px-4 py-8 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Konten Berita Utama -->
    <article class="md:col-span-2 bg-white p-6 lg:p-8 rounded-2xl shadow-sm border border-gray-100">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li class="flex items-center">
                    <a href="/" class="hover:text-green-600 transition-colors duration-200"><i
                            class="fas fa-home mr-1"></i> Beranda</a>
                    <span class="mx-2 text-gray-400">/</span>
                </li>
                <li class="flex items-center">
                    <a href="/berita" class="hover:text-green-600 transition-colors duration-200">{{$module->title}}</a>
                    <span class="mx-2 text-gray-400">/</span>
                </li>
                <li class="text-gray-800 font-medium truncate max-w-[200px] lg:max-w-[400px]">
                    {{ $detail->title }}
                </li>
            </ol>
        </nav>

        <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4 leading-tight">{{ $detail->title }}</h1>

        <div class="flex items-center flex-wrap gap-4 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-100">
            <div class="flex items-center">
                <i class="far fa-calendar-alt mr-2 text-green-600"></i>
                {{ $detail->created_at->format('d F Y') }}
            </div>
            <div class="flex items-center">
                <i class="far fa-user mr-2 text-green-600"></i>
                {{ $detail->user->name }}
            </div>
        </div>

        @if($detail->media && media_exists($detail->media))
            <figure class="mb-8 overflow-hidden rounded-xl shadow-sm">
                <img src="{{ $detail->thumbnail }}"
                    class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-700 ease-in-out"
                    alt="{{ $detail->title }}">
            </figure>
        @endif

        <div class="prose max-w-none text-gray-700 leading-relaxed mb-8 text-justify">
            {!! $detail->content !!}
        </div>

        <hr class="border-gray-100 mb-6">

        <div class="share-button flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <span class="text-gray-600 font-medium">Bagikan artikel ini:</span>
            <div class="flex items-center gap-2 flex-wrap">
                {{ share_button() }}
            </div>
        </div>

    </article>
    <!-- Sidebar -->
    <aside class="md:col-span-1">
        {{ get_element('sb') }}
    </aside>

</main>