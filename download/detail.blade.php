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

      <div class="prose max-w-none mt-6">
        {!! $detail->content !!}
      </div>

      @if($detail->field?->file ?? null)
        @php
          $fileMedia = media($detail->field?->file);
        @endphp

        <div
          class="mt-8 p-6 rounded-2xl border-2 border-dashed border-emerald-200 bg-emerald-50">
          <div class="flex items-center gap-4 flex-wrap mb-6">
            <div class="h-12 w-12 rounded-xl bg-emerald-600 flex items-center justify-center">
              <i class="fa fa-file text-white text-xl"></i>
            </div>
            <div class="flex-1 min-w-0">
              <div class="font-semibold text-slate-900">Unduh File</div>
              <div class="text-sm text-slate-600 truncate">{{ basename($detail->field?->file) }}</div>
            </div>
            <a href="{{ $fileMedia->download() }}" target="_blank"
              class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
              <i class="fa fa-download"></i>
              Download
            </a>
          </div>

          <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="text-center p-4 rounded-xl bg-white">
              <i class="fa fa-eye text-emerald-600 text-2xl"></i>
              <div class="mt-2 text-lg font-bold text-slate-900">{{ $fileMedia->hits() }}</div>
              <div class="text-xs text-slate-500">Dilihat</div>
            </div>
            <div class="text-center p-4 rounded-xl bg-white">
              <i class="fa fa-weight text-emerald-600 text-2xl"></i>
              <div class="mt-2 text-lg font-bold text-slate-900">{{ $fileMedia->size() }}</div>
              <div class="text-xs text-slate-500">Ukuran</div>
            </div>
            <div class="text-center p-4 rounded-xl bg-white">
              <i class="fa fa-file-zipper text-emerald-600 text-2xl"></i>
              <div class="mt-2 text-lg font-bold text-slate-900">{{ $fileMedia->extension() }}</div>
              <div class="text-xs text-slate-500">Extensi</div>
            </div>
          </div>

          <div class="rounded-xl overflow-hidden border border-slate-200">
            {!! $fileMedia->embed() !!}
          </div>
        </div>
      @endif

      <div class="mt-6 flex">
        Bagikan &nbsp;
        {{ $detail->share_to }}
      </div>
    </article>

    <div>
      {{ get_element('sb') }}
    </div>
  </div>
</section>