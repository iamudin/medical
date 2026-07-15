<section class="max-w-7xl mx-auto px-4 py-10">
  <div class="grid lg:grid-cols-3 gap-8">
    <article class="lg:col-span-2 rounded-3xl bg-white p-6 shadow">
      <nav class="text-sm text-slate-500">
        <a href="{{ url('/') }}" class="hover:text-emerald-700">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ url($module->name) }}" class="hover:text-emerald-700">{{ $module->title }}</a>
        <span class="mx-2">/</span>
        <span class="text-slate-700">{{ $category->name ?? 'Uncategorized' }}</span>
      </nav>

      <h1 class="mt-4 text-2xl md:text-3xl font-bold text-slate-900">{{ $detail->title }}</h1>
      <div class="mt-2 text-sm text-slate-500">{{ $detail->created ?? '' }}</div>

      @if(!empty($detail->data_field['link_video']))
        @php
          $videoUrl = $detail->data_field['link_video'];
          $videoId = '';
          if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&\?\/]+)/', $videoUrl, $matches)) {
            $videoId = $matches[1];
          }
        @endphp
        @if(!empty($videoId))
          <div class="mt-6 aspect-video rounded-3xl overflow-hidden bg-slate-900">
            <iframe src="https://www.youtube.com/embed/{{ $videoId }}" title="{{ $detail->title }}" class="w-full h-full"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen></iframe>
          </div>
        @endif
      @else
        <img src="{{ $detail->thumbnail }}" alt="{{ $detail->title }}"
          class="mt-6 w-full rounded-3xl object-cover bg-slate-100">
      @endif

      <div class="prose max-w-none mt-6">
        {!! $detail->content !!}
      </div>

      <div class="mt-6 flex">
        Bagikan : &nbsp;
        {{ share_button() }}
      </div>
    </article>

    <div>
      {{ get_element('sb') }}
    </div>
  </div>
</section>