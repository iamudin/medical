<section class="max-w-7xl mx-auto px-4 py-10">
  <div class="grid lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
      <nav class="text-sm text-slate-500">
        <a href="{{ url('/') }}" class="hover:text-emerald-700">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ url($module->name) }}" class="hover:text-emerald-700">{{ $module->title }}</a>
        <span class="mx-2">/</span>
        <span class="text-slate-700">{{ $category->name ?? '' }}</span>
      </nav>

      <h1 class="mt-4 text-2xl font-bold text-slate-900">Arsip Unduhan</h1>

      @php
        $categories = query()->index_category($module->name);
      @endphp
      @if(count($categories) > 0)
        <div class="mt-6 flex flex-wrap gap-2">
          <a href="{{ url($module->name) }}"
            class="px-4 py-2 rounded-full text-sm font-medium transition bg-slate-100 text-slate-700 hover:bg-slate-200">Semua</a>
          @foreach($categories as $cat)
            <a href="{{ url($module->name . '/category/' . $cat->slug) }}"
              class="px-4 py-2 rounded-full text-sm font-medium transition {{ ($cat->id == $category->id) ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">{{ $cat->name }}
              ({{ $cat->posts_count }})</a>
          @endforeach
        </div>
      @endif

      <div class="mt-6 space-y-4">
        @foreach($index as $row)
          @php
            $fileMedia = $row->field?->file ? media($row->field?->file) : null;
          @endphp
          <a href="{{ url($row->url) }}"
            class="group rounded-3xl bg-white p-5 shadow hover:shadow-lg transition block">
            <div class="flex gap-4 items-start">
              <div
                class="flex-shrink-0 h-16 w-16 rounded-2xl bg-gradient-to-br from-emerald-100 to-emerald-200 flex items-center justify-center">
                <i class="fa fa-download text-2xl text-emerald-600"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-xs text-slate-500">{{ $row->created ?? '' }}</div>
                <div
                  class="mt-1 text-lg font-bold text-slate-900 group-hover:text-emerald-700 line-clamp-2">
                  {{ $row->title }}</div>
                <div class="mt-2 text-sm text-slate-600 line-clamp-2">
                  {{ $row->short_content ?? $row->description }}</div>
                @if($fileMedia)
                  <div class="mt-3 flex items-center gap-4 text-xs text-slate-500">
                    <span class="flex items-center gap-1">
                      <i class="fa fa-file-zipper text-emerald-600"></i>
                      {{ $fileMedia->extension() }}
                    </span>
                    <span class="flex items-center gap-1">
                      <i class="fa fa-eye text-emerald-600"></i>
                      {{ $fileMedia->hits() }}
                    </span>
                    <span class="flex items-center gap-1">
                      <i class="fa fa-weight text-emerald-600"></i>
                      {{ $fileMedia->size() }}
                    </span>
                  </div>
                @endif
              </div>
            </div>
          </a>
        @endforeach
      </div>

      @if(method_exists($index, 'links'))
        <div class="mt-8">{{ $index->links() }}</div>
      @endif
    </div>

    <div>
      {{ get_element('sb') }}
    </div>
  </div>
</section>