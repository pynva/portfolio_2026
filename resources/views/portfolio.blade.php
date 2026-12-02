@extends('layouts.app')

@section('content')
    <!-- 1. HERO SECTION: Hi, I'm ... & Deskripsi Singkat -->
    <section class="max-w-6xl mx-auto px-6 py-16 md:py-24 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-brand-100 text-brand-700 text-xs font-semibold uppercase tracking-wider mb-4">
                PORTOFOLIO
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-4">
                Hi, I'm <span class="text-brand-600">Poppy Novita</span>
            </h1>
            <p class="text-slate-600 leading-relaxed mb-8">
                Mahasiswa Informatika yang berfokus pada perancangan antarmuka UI/UX yang intuitif serta pengembangan aplikasi web & mobile.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#projects" class="px-6 py-3 rounded-full bg-brand-600 hover:bg-brand-700 text-white font-medium transition shadow-md">
                    Lihat Projek
                </a>
            </div>
                </div>
                            <div class="relative flex justify-center">
                <div class="w-72 h-72 sm:w-80 sm:h-80 rounded-full bg-brand-100 relative flex items-center justify-center overflow-hidden shadow-inner border-4 border-white">
                    <img src="{{ asset('images/fotoPoppy.jpeg') }}"
                        alt="Foto Poppy Novita"
                        class="w-full h-full object-cover">
                </div>
            </div>
            </div>
        </div>
    </section>

    <!-- 2. ABOUT ME: Deskripsi Mengenai Diri -->
    <section id="about" class="py-16 bg-white border-y border-slate-100">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-slate-900 mb-4 text-center">Tentang Saya</h2>
            <p class="text-slate-600 text-center leading-relaxed">
                Mahasiswa Informatika yang memiliki minat pada pengembangan web dan UI/UX Design. Memiliki
                pengalaman dalam membangun sistem informasi berbasis web menggunakan Laravel serta
                merancang antarmuka dan prototype menggunakan Figma. Memiliki ketertarikan dalam
                menciptakan solusi digital yang tidak hanya berfungsi dengan baik, tetapi juga memiliki tampilan
                yang intuitif dan mudah digunakan.
            </p>
        </div>
    </section>

    <!-- 3. PROJEK (UI/UX & Web Development) -->
    <section id="projects" class="py-16 bg-slate-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-slate-900 mb-3">Projek</h2>
                <p class="text-slate-600 text-sm">Hasil karya di bidang UI/UX Design dan Web Development.</p>
                
                <!-- Filter Tabs -->
                <div class="flex justify-center gap-2 mt-6">
                    <button onclick="filterProjects('all')" id="btn-all" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-brand-600 text-white shadow-sm transition">Semua</button>
                    <button onclick="filterProjects('uiux')" id="btn-uiux" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">UI/UX Design</button>
                    <button onclick="filterProjects('webdev')" id="btn-webdev" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Web Development</button>
                </div>
            </div>

            <!-- Grid Projek -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                 <!-- Projek UI/UX -->
                <div class="project-card uiux group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-lg transition">
    
                     <!-- Bagian Gambar Projek (Hanya 1 yang dipakai) -->
                      <div class="h-48 bg-slate-100 overflow-hidden relative">
                        <!-- Ganti 'belatani.png' dengan nama file gambar yang ada di folder public/images/ kamu -->
                        <img src="{{ asset('images/skintopia.png') }}" alt="Skintopia App" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        
                        <!-- Label badge di atas gambar -->
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-brand-700 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase shadow-sm">UI/UX Design</span>
                    </div>

                    <div class="p-6">
                        <span class="text-[10px] font-bold text-brand-600 uppercase tracking-wider">UI/UX Design</span>
                        <h3 class="font-bold text-lg text-slate-900 mt-1 mb-2">Skintopia</h3>
                        <p class="text-slate-600 text-xs mb-4">Merancang konsep aplikasi Skintopia sebagai solusi digital yang berfokus pada kebutuhan pengguna dalam perawatan kulit</p>
                        <!-- Tombol link ke prototype Figma -->
                        <a href="https://www.figma.com/proto/wIk0ZSIFydvLri9RcU7L7G/skintopia?node-id=0-1&t=dMZxULi3ddjgFV62-1" target="_blank" class="text-xs font-bold text-brand-600 hover:underline inline-flex items-center">
                            Buka prototype <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                 <!-- Projek UI/UX -->
                <div class="project-card uiux group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-lg transition">
    
                     <!-- Bagian Gambar Projek (Hanya 1 yang dipakai) -->
                      <div class="h-48 bg-slate-100 overflow-hidden relative">
                        <!-- Ganti 'belatani.png' dengan nama file gambar yang ada di folder public/images/ kamu -->
                        <img src="{{ asset('images/belitani.png') }}" alt="BeliTani App" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        
                        <!-- Label badge di atas gambar -->
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-brand-700 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase shadow-sm">UI/UX Design</span>
                    </div>

                    <div class="p-6">
                        <span class="text-[10px] font-bold text-brand-600 uppercase tracking-wider">UI/UX Design</span>
                        <h3 class="font-bold text-lg text-slate-900 mt-1 mb-2">BeliTani</h3>
                        <p class="text-slate-600 text-xs mb-4">Merancang konsep aplikasi BeliTani sebagai solusi digital yang berfokus pada kebutuhan pengguna dalam membeli dan menjual produk pertanian</p>
                        <!-- Tombol link ke prototype Figma -->
                        <a href="https://www.figma.com/proto/sG8g9qQYrC5q2NaE3qZoU1/Lomba-UI-UX?node-id=0-1&t=g2R9fHXn2fpiJikK-1" target="_blank" class="text-xs font-bold text-brand-600 hover:underline inline-flex items-center">
                            Buka prototype <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Projek UI/UX -->
                <div class="project-card uiux group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-lg transition">
    
                     <!-- Bagian Gambar Projek (Hanya 1 yang dipakai) -->
                      <div class="h-48 bg-slate-100 overflow-hidden relative">
                        <!-- Ganti 'binGO!.png' dengan nama file gambar yang ada di folder public/images/ kamu -->
                        <img src="{{ asset('images/binGO!.png') }}" alt="Bingo App" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        
                        <!-- Label badge di atas gambar -->
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-brand-700 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase shadow-sm">UI/UX Design</span>
                    </div>

                    <div class="p-6">
                        <span class="text-[10px] font-bold text-brand-600 uppercase tracking-wider">UI/UX Design</span>
                        <h3 class="font-bold text-lg text-slate-900 mt-1 mb-2">BinGO!</h3>
                        <p class="text-slate-600 text-xs mb-4">Merancang konsep aplikasi Bingo sebagai solusi digital yang berfokus pada kebutuhan pengguna dalam membeli dan menjual produk pertanian</p>
                        <!-- Tombol link ke prototype Figma -->
                        <a href="https://www.figma.com/proto/7MdaFgrPM566DorpH0vxcg?node-id=0-1&t=odplz6Xnl8PXXC0H-6" target="_blank" class="text-xs font-bold text-brand-600 hover:underline inline-flex items-center">
                            Buka prototype <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                 <!-- Projek UI/UX -->
                <div class="project-card uiux group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-lg transition">
    
                     <!-- Bagian Gambar Projek (Hanya 1 yang dipakai) -->
                      <div class="h-48 bg-slate-100 overflow-hidden relative">
                        <!-- Ganti 'binGO!.png' dengan nama file gambar yang ada di folder public/images/ kamu -->
                        <img src="{{ asset('images/CleanEra.png') }}" alt="CleanEra App" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        
                        <!-- Label badge di atas gambar -->
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-brand-700 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase shadow-sm">UI/UX Design</span>
                    </div>

                    <div class="p-6">
                        <span class="text-[10px] font-bold text-brand-600 uppercase tracking-wider">UI/UX Design</span>
                        <h3 class="font-bold text-lg text-slate-900 mt-1 mb-2">CleanEra</h3>
                        <p class="text-slate-600 text-xs mb-4">Merancang konsep aplikasi CleanEra untuk membantu pengguna mengelola dan melaporkan masalah kebersihan.</p>
                        <!-- Tombol link ke prototype Figma -->
                        <a href="https://www.figma.com/proto/sj96s0tiXuuhUWWACX9xM4/CleanEra?node-id=0-1&t=yPQ6Oou3UDgPHI1b-1" target="_blank" class="text-xs font-bold text-brand-600 hover:underline inline-flex items-center">
                            Buka prototype <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Projek Web Dev -->
                 

                <div class="project-card webdev group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-lg transition">
                    <div class="h-48 bg-slate-100 flex items-center justify-center">
                        <i class="fa-solid fa-desktop text-4xl text-brand-500"></i>
                    </div>
                    <div class="p-6">
                        <span class="text-[10px] font-bold text-brand-600 uppercase tracking-wider">Web Development</span>
                        <h3 class="font-bold text-lg text-slate-900 mt-1 mb-2">Lost and Found</h3>
                        <p class="text-slate-600 text-xs mb-4">Merancang konsep aplikasi untuk membantu pengguna melaporkan dan menemukan barang yang hilang maupun ditemukan.</p>
                       <div class="flex items-center gap-3 mt-4">
                        <!-- Tombol link ke Web -->
                        <a href="https://lostandfound.wasmer.dev/" target="_blank" class="text-xs font-bold text-brand-600 hover:underline inline-flex items-center">
                            Buka demo live  <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>

                        <a href="#" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 transition"><i class="fa-brands fa-github mr-1"></i> GitHub</a>
                        </div>
                    </div>
                </div>

                <div class="project-card webdev group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-lg transition">
                    <div class="h-48 bg-slate-100 flex items-center justify-center">
                        <i class="fa-solid fa-desktop text-4xl text-brand-500"></i>
                    </div>
                    <div class="p-6">
                        <span class="text-[10px] font-bold text-brand-600 uppercase tracking-wider">Web Development</span>
                        <h3 class="font-bold text-lg text-slate-900 mt-1 mb-2">Sistem Inventaris IP</h3>
                        <p class="text-slate-600 text-xs mb-4">Aplikasi manajemen aset berbasis Laravel SSR dengan fitur ekspor CSV & dashboard statistik.</p>
                        <div class="flex items-center gap-3 mt-4">
                             <!-- Tombol link ke Web -->
                        <a href="" target="_blank" class="text-xs font-bold text-brand-600 hover:underline inline-flex items-center">
                            Buka demo live  <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                            <a href="#" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 transition"><i class="fa-brands fa-github mr-1"></i> GitHub</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengalaman Organisasi -->
    <section id="experience" class="py-16 bg-white border-y border-slate-100">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-slate-900 mb-8 text-center">Pengalaman Organisasi</h2>
            <div class="border-l-2 border-brand-500 pl-6 space-y-8">
                <div>
                    <span class="text-xs font-semibold text-brand-600 uppercase">Himpunan Mahasiswa Informatika (HMIF) UNTIRTA</span>
                    <h3 class="text-lg font-bold text-slate-900">Staff Research and Development   </h3>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PENGALAMAN KERJA -->
    <section id="experience" class="py-16 bg-white border-y border-slate-100">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-slate-900 mb-8 text-center">Pengalaman Kerja</h2>
            <div class="border-l-2 border-brand-500 pl-6 space-y-8">
                <div>
                    <span class="text-xs font-semibold text-brand-600 uppercase">Magang / Kerja Praktik</span>
                    <h3 class="text-lg font-bold text-slate-900">Sistem Informasi (SIS) Division — PT PLN Indonesia Power UBP Suralaya</h3>
                    <p class="text-xs text-slate-500 mb-2">Terlibat dalam pengembangan modul master data pada Sistem Informasi Peminjaman Inventaris berbasis web dengan membangun fitur Dashboard, Data Pegawai, Data Barang, Profile, dan Grafik Peminjaman Barang, sekaligus merancang tampilan antarmuka agar informasi inventaris tersaji secara terstruktur dan mudah digunakan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SOFT SKILL & HARD SKILL -->
    <section id="skills" class="py-16 bg-slate-50">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-slate-900 mb-8 text-center">Keahlian (Skills)</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2"><i class="fa-solid fa-code text-brand-600"></i> Hard Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Laravel / PHP</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Flutter & GetX</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Tailwind CSS</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">MySQL / PostgreSQL</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Figma (UI/UX)</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2"><i class="fa-solid fa-users text-brand-600"></i> Soft Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Problem Solving</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Team Collaboration</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Time Management</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">Analytical Thinking</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function filterProjects(category) {
        const cards = document.querySelectorAll('.project-card');
        const buttons = document.querySelectorAll('.filter-btn');

        buttons.forEach(btn => {
            btn.classList.remove('bg-brand-600', 'text-white');
            btn.classList.add('bg-slate-100', 'text-slate-600');
        });

        const activeBtn = document.getElementById(`btn-${category}`);
        if(activeBtn) {
            activeBtn.classList.remove('bg-slate-100', 'text-slate-600');
            activeBtn.classList.add('bg-brand-600', 'text-white');
        }

        cards.forEach(card => {
            if (category === 'all' || card.classList.contains(category)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endpush