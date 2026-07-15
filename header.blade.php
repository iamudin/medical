<!doctype html>
<html lang="id">

<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* soft custom palette using css variables + Tailwind utilities for quick use */
        :root {
            --blue-soft: #d7e9fa;
            /* very light blue */
            --blue-mid: #3b82f6;
            /* blue-500 */
            --green-soft: #eafaf1;
            /* very light green */
            --green-mid: #34d399;
            /* emerald-400 */
            --accent: #16a34a;
            /* emerald-600 */
        }

        /* small glass effect helper */
        .glass {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(6px);
        }
    </style>
    <style>
        /* Pastikan dropdown tidak bisa dihover kalau belum muncul */
        .group>div,
        .group\/submenu>div {
            pointer-events: none;
        }

        /* Saat hover aktif, baru bisa diinteraksi */
        .group:hover>div,
        .group\/submenu:hover>div {
            pointer-events: auto;
        }

        /* Tambahan agar urutan tampilan benar */
        .group,
        .group\/submenu {
            position: relative;
            z-index: 10;
        }
    </style>
    <style>
        .group>div {
            margin-top: -0px;
            /* atur agar tidak ada celah hover */
        }

        .group\/submenu>div {
            margin-left: -2px;
            /* agar submenu nempel ke tombol */
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body class="antialiased text-slate-800 bg-[length:cover] bg-fixed bg-center bg-no-repeat" style="
    background-image:
      linear-gradient(to bottom, rgba(219, 234, 254, .9), rgba(255, 255, 255, .9), rgba(187, 247, 208, 1)),
      url('{{ get_option('background_body') }}');
  ">

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-white/60 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="w-12 h-12 flex items-center justify-center overflow-hidden">
                        <img src="{{get_option('logo_image')}}" alt="Logo {{ get_option('site_title') }}"
                            class="w-10 h-10 object-contain">
                    </div>
                    <div>
                        <a href="/" class="font-semibold text-lg">{{get_option('logo_title')}}</a>
                        <p class="text-xs text-slate-500 max-w-[250px]">
                            <marquee behavior="" direction="">{{ get_option('logo_description') }}</marquee>
                        </p>
                    </div>
                </div>


                <!-- Navbar Desktop -->
                <nav class="hidden md:flex items-center gap-6 relative">
                    @foreach(get_menu('header') as $row)
                        @if(!$row->sub)
                            <a href="{{ $row->url }}" class="hover:text-[var(--blue-mid)]">{{$row->name}}</a>
                        @else
                            <!-- Dropdown: Layanan -->
                            <div class="group relative">
                                <button class="hover:text-[var(--blue-mid)] flex items-center gap-1">
                                    {{$row->name}}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <!-- Level 1 -->
                                <div
                                    class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-100 opacity-0 scale-95 group-hover:opacity-100 group-hover:scale-100 transition-all duration-200">
                                    @foreach ($row->sub as $row2)
                                        @if($row2->sub)
                                            <div class="relative group/submenu">
                                                <button
                                                    class="w-full text-left px-4 py-2 text-sm hover:bg-[var(--blue-mid)] hover:text-white flex items-center justify-between">
                                                    {{$row2->name}}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </button>

                                                <!-- Level 2 -->
                                                <div
                                                    class="absolute top-0 left-full ml-1 w-48 bg-white rounded-lg shadow-lg border border-slate-100 opacity-0 scale-95 group-hover/submenu:opacity-100 group-hover/submenu:scale-100 transition-all duration-200">
                                                    @foreach($row2->sub as $row3)
                                                        <a href="{{ $row3->url }}"
                                                            class="block px-4 py-2 text-sm hover:bg-[var(--green-mid)] hover:text-white rounded-t-lg">{{ $row3->name }}</a>
                                                    @endforeach

                                                </div>
                                            </div>
                                        @else
                                            <a href="{{ $row2->url }}"
                                                class="block px-4 py-2 text-sm hover:bg-[var(--blue-mid)] hover:text-white rounded-t-lg">{{ $row2->name }}</a>
                                        @endif
                                    @endforeach




                                </div>
                            </div>
                        @endif
                    @endforeach

                    <button id="btn-appointment" type="button" class="relative ml-2 px-5 flex items-center gap-2 bg-[var(--blue-mid)] text-white 
                               h-16 rounded-b-2xl hover:brightness-95 transition shadow-sm">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>

                        Cari
                    </button>

                </nav>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center gap-2">



                    <!-- Tombol Cari -->
                    <button id="m-appointment" class="p-2 rounded-md bg-[var(--blue-mid)] text-white shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                    <button id="btn-menu" class="p-2 rounded-md bg-white border shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>


                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden px-4 pb-4 space-y-1">
            @foreach(get_menu('header') as $row)
                @if(!$row->sub)
                    <a href="{{ $row->url }}" class="block py-2">{{$row->name}}</a>
                @else
                    <div class="border-t pt-2">
                        <details class="group">
                            <summary class="cursor-pointer py-2 font-medium hover:text-[var(--blue-mid)]">{{$row->name}}
                            </summary>
                            <div class="ml-4 space-y-1 text-sm">
                                @foreach($row->sub as $row2)
                                    @if(!$row2->sub)
                                        <a href="{{ $row2->url }} class=" block py-1">{{ $row2->name }}</a>

                                    @else
                                        <details>
                                            <summary class="cursor-pointer py-1 font-medium">{{$row2->name}}</summary>
                                            <div class="ml-4 space-y-1 text-sm">
                                                @foreach($row2->sub as $row3)
                                                    <a href="{{ $row3->url }}" class="block py-1">{{$row2->name}}</a>
                                                @endforeach
                                            </div>
                                        </details>
                                    @endif
                                @endforeach

                            </div>
                        </details>
                    </div>

                @endif
            @endforeach
        </div>
    </header>
    <!-- Modal Buat Janji -->
    <div id="modal-appointment"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden flex items-center justify-center z-50 transition-opacity">

        <div class="bg-white rounded-2xl shadow-xl w-[90%] max-w-xl p-6 relative animate-[fadeIn_.3s_ease]">

            <!-- Tombol Close -->
            <button id="close-appointment" class="absolute top-3 right-3 text-slate-500 hover:text-slate-700">
                ✕
            </button>

            <!-- Title -->
            <h2 class="text-xl font-semibold text-slate-700 mb-2">Cari infromasi</h2>
            <p class="text-sm text-slate-500 mb-5">Silakan masukkan keyword.</p>

            <!-- Search Input -->
            <!-- Search Form -->
            <form action="/search" id="form-appointment" class="relative" method="post">
                @csrf
                <input type="text" name="keyword" id="search-text"
                    class="w-full px-4 py-3 pr-20 rounded-lg border border-slate-200 focus:ring-2 focus:ring-[var(--blue-mid)] outline-none"
                    placeholder="Cari informasi..." required>

                <!-- Tombol Cari -->
                <button type="submit"
                    class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center gap-1 bg-[var(--blue-mid)] text-white px-3 py-1.5 rounded-md text-sm hover:brightness-95 transition">

                    <!-- Icon Search -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    Cari
                </button>
            </form>

            <!-- Hasil Pencarian Dummy (Optional) -->


        </div>
    </div>

    <script>
        const modal = document.getElementById("modal-appointment");

        const openBtns = [
            document.getElementById("btn-appointment"),
            document.getElementById("m-appointment")
        ];

        const closeBtn = document.getElementById("close-appointment");

        openBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                modal.classList.remove("hidden");
                document.body.classList.add("overflow-hidden");
            });
        });

        closeBtn.addEventListener("click", () => {
            modal.classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
        });

        // Tutup modal jika klik area gelap
        modal.addEventListener("click", (e) => {
            if (e.target === modal) {
                modal.classList.add("hidden");
                document.body.classList.remove("overflow-hidden");
            }
        });
    </script>