<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMR Competition 2026 - Portal Resmi Lomba Kepalangmerahan</title>
    
    <!-- Meta Description -->
    <meta name="description" content="Portal Pendaftaran dan Informasi Resmi PMR Competition 2026. Menyelenggarakan kompetisi pertolongan pertama, tandu darurat, paduan kesehatan, dan cerdas cermat.">
    
    <!-- Vite Assets -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.ts']); ?>
</head>
<body class="font-sans antialiased text-gray-800 bg-slate-50 selection:bg-red-500 selection:text-white">

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-[9999] flex flex-col gap-2 pointer-events-auto"></div>

    <!-- ------------------------------------------------------------- -->
    <!-- NAVIGATION BAR -->
    <!-- ------------------------------------------------------------- -->
    <nav class="sticky top-0 z-40 w-full bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo / Brand -->
                <a href="#home" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-red-600 flex items-center justify-center text-white font-extrabold shadow-md shadow-red-200 transition-transform group-hover:scale-105">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <!-- Custom Red Cross Cross Shape -->
                            <path d="M10.5 3h3v7.5H21v3h-7.5V21h-3v-7.5H3v-3h7.5V3z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-lg font-black text-gray-950 tracking-tight leading-none">PMR COMPETITION</span>
                        <span class="text-xs font-bold text-red-600 tracking-widest uppercase">Nasional 2026</span>
                    </div>
                </a>

                <!-- Desktop Menu Links -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#home" class="text-sm font-medium text-red-600 tracking-wide transition-colors hover:text-red-700">Beranda</a>
                    <a href="#about" class="text-sm font-medium text-gray-600 tracking-wide transition-colors hover:text-red-600">Tentang</a>
                    <a href="#competition" class="text-sm font-medium text-gray-600 tracking-wide transition-colors hover:text-red-600">Kategori</a>
                    <a href="#schedule" class="text-sm font-medium text-gray-600 tracking-wide transition-colors hover:text-red-600">Jadwal</a>
                    <a href="#awards" class="text-sm font-medium text-gray-600 tracking-wide transition-colors hover:text-red-600">Penghargaan</a>
                    <a href="#faq" class="text-sm font-medium text-gray-600 tracking-wide transition-colors hover:text-red-600">FAQ</a>
                    <a href="#contact" class="text-sm font-medium text-gray-600 tracking-wide transition-colors hover:text-red-600">Kontak</a>
                </div>

                <!-- Action Button -->
                <div class="hidden md:flex items-center">
                    <button type="button" class="open-register-btn bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-red-100 hover:bg-red-700 hover:shadow-red-200 transition-all duration-200 cursor-pointer">
                        Daftar Sekarang
                    </button>
                </div>

                <!-- Hamburger Mobile Menu Trigger -->
                <div class="flex md:hidden">
                    <button id="mobile-menu-btn" type="button" class="text-gray-600 hover:text-red-600 focus:outline-none p-2 rounded-lg" aria-label="Toggle Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16m-7 6h7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Links Container -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-gray-100 py-3 px-4 shadow-inner">
            <div class="flex flex-col gap-1.5">
                <a href="#home" class="block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all">Beranda</a>
                <a href="#about" class="block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all">Tentang</a>
                <a href="#competition" class="block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all">Kategori Lomba</a>
                <a href="#schedule" class="block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all">Jadwal Event</a>
                <a href="#awards" class="block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all">Penghargaan</a>
                <a href="#faq" class="block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all">FAQ</a>
                <a href="#contact" class="block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all">Kontak</a>
                <button type="button" class="open-register-btn mt-3 w-full bg-red-600 text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow-md hover:bg-red-700 transition-all">
                    Daftar Sekarang
                </button>
            </div>
        </div>
    </nav>


    <!-- ------------------------------------------------------------- -->
    <!-- HERO SECTION -->
    <!-- ------------------------------------------------------------- -->
    <section id="home" class="relative overflow-hidden bg-gradient-to-br from-white via-red-50/20 to-slate-100 py-16 md:py-28">
        <!-- Abstract Background Ornaments -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-10 right-10 w-96 h-96 bg-red-200/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-10 left-10 w-96 h-96 bg-indigo-100/30 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Hero Left Content Column -->
                <div class="lg:col-span-7 text-center lg:text-left space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full border border-red-200 tracking-wider uppercase">
                        <span>🔴 PMR COMPETITION 2026</span>
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-gray-950 tracking-tight leading-none">
                        Wujudkan Jiwa <br class="hidden sm:block">
                        <span class="text-red-600">Kemanusiaan Muda</span> <br>
                        Melalui Ajang Kreasi!
                    </h1>
                    
                    <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Ajang kompetisi nasional kepanduan Palang Merah Remaja (PMR) Wira & Madya 2026. Pertandingkan ketangkasan klinis, kecepatan rakit tandu, public speaking promosi kesehatan, serta asah wawasan akademik kebencanaan.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start items-center">
                        <button type="button" class="open-register-btn bg-red-600 text-white px-8 py-4 rounded-xl font-bold shadow-xl shadow-red-200 hover:bg-red-700 hover:shadow-red-300 transition-all duration-200 w-full sm:w-auto text-center cursor-pointer">
                            Daftar Sekarang
                        </button>
                        <a href="#competition" class="bg-white border border-gray-200 text-gray-800 px-8 py-4 rounded-xl font-bold hover:bg-gray-50 transition-all duration-200 w-full sm:w-auto text-center shadow-sm">
                            Pelajari Kategori
                        </a>
                    </div>

                    <!-- Highlight Metrics -->
                    <div class="pt-8 border-t border-gray-100 grid grid-cols-3 gap-4 max-w-md mx-auto lg:mx-0">
                        <div>
                            <span class="block text-2xl sm:text-3xl font-black text-gray-950">Free</span>
                            <span class="text-xs text-gray-500 font-medium">Biaya Registrasi</span>
                        </div>
                        <div>
                            <span class="block text-2xl sm:text-3xl font-black text-gray-950">4</span>
                            <span class="text-xs text-gray-500 font-medium">Bidang Kompetisi</span>
                        </div>
                        <div>
                            <span class="block text-2xl sm:text-3xl font-black text-gray-950 reg-count-badge"><?php echo e($registrationsCount); ?></span>
                            <span class="text-xs text-gray-500 font-medium">Sekolah Terdaftar</span>
                        </div>
                    </div>
                </div>

                <!-- Hero Right Media Column (Interactive Cards) -->
                <div class="lg:col-span-5 relative flex flex-col justify-center items-center">
                    <!-- Elegant Promo Card -->
                    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-2xl border border-gray-100 w-full max-w-sm relative z-10 transition-transform hover:-translate-y-1 duration-300">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-red-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5a2 2 0 10-2 2h2zm0 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs text-red-600 font-bold uppercase tracking-wider">Piala Bergilir</span>
                                <h3 class="font-bold text-gray-950">Juara Umum Nasional</h3>
                            </div>
                        </div>
                        
                        <div class="mt-6 space-y-4">
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500 font-medium">Total Hadiah Pembinaan</span>
                                    <span class="text-xs font-bold text-red-600">Official PMI</span>
                                </div>
                                <span class="block text-2xl font-black text-gray-950 mt-1">Rp 17.500.000</span>
                            </div>

                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4.5 h-4.5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Sertifikat Berakreditasi Nasional</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4.5 h-4.5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Starter Kit Relawan & Atribut Resmi PMI</span>
                            </div>
                        </div>

                        <!-- Direct Launch Button -->
                        <button type="button" class="open-register-btn mt-6 w-full py-3 bg-slate-900 text-white font-bold rounded-2xl text-xs tracking-wider uppercase hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                            <span>Daftarkan Kontingen Sekolah</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Ambient background decorative block behind the card -->
                    <div class="absolute -bottom-6 right-6 w-full max-w-sm h-full bg-red-600/5 rounded-3xl blur-md pointer-events-none transform translate-x-4 translate-y-4"></div>
                </div>

            </div>
        </div>
    </section>


    <!-- ------------------------------------------------------------- -->
    <!-- ABOUT / TENTANG SECTION -->
    <!-- ------------------------------------------------------------- -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Column (Visual Card) -->
                <div class="lg:col-span-5 order-2 lg:order-1">
                    <div class="bg-slate-900 p-8 rounded-3xl text-white shadow-xl relative overflow-hidden">
                        <!-- Abstract glow -->
                        <div class="absolute top-0 right-0 w-48 h-48 bg-red-600/30 rounded-full blur-2xl"></div>
                        
                        <span class="text-xs font-bold text-red-500 uppercase tracking-widest block">Prinsip Kepanduan</span>
                        <h3 class="text-2xl font-black mt-2 tracking-tight">7 Prinsip Dasar Gerakan Palang Merah</h3>
                        
                        <p class="text-slate-400 text-sm mt-4 leading-relaxed">
                            Ajang PMR Competition 2026 dilandasi oleh semangat luhur kepalangmerahan dunia yang wajib dijunjung tinggi oleh seluruh peserta lomba:
                        </p>

                        <!-- Prinsip List -->
                        <div class="mt-6 space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="w-5 h-5 rounded-full bg-red-600/20 text-red-500 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">1</div>
                                <span class="text-xs text-slate-300 font-medium">Kemanusiaan &amp; Kesamaan Hak Keadilan</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-5 h-5 rounded-full bg-red-600/20 text-red-500 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">2</div>
                                <span class="text-xs text-slate-300 font-medium">Kenetralan &amp; Kemandirian Mandiri</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-5 h-5 rounded-full bg-red-600/20 text-red-500 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">3</div>
                                <span class="text-xs text-slate-300 font-medium">Kesukarelaan Tanpa Pamrih Sosial</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-5 h-5 rounded-full bg-red-600/20 text-red-500 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">4</div>
                                <span class="text-xs text-slate-300 font-medium">Kesatuan &amp; Kesemestaan Kerja Relawan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Texts) -->
                <div class="lg:col-span-7 order-1 lg:order-2 space-y-6">
                    <span class="text-xs font-bold text-red-600 uppercase tracking-widest block">🔴 Mengenal Lomba</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-950 tracking-tight leading-none">
                        Membentuk Generasi Tanggap, Tangkas, dan Berkarakter Kemanusiaan
                    </h2>
                    
                    <p class="text-gray-600 text-base leading-relaxed">
                        PMR Competition 2026 merupakan program kompetisi kepalangmerahan terpadu tingkat nasional. Kegiatan ini diinisiasi untuk menguji sekaligus membekali para kader muda Palang Merah Remaja dengan penguasaan kurikulum pertolongan pertama taktis, teknik evakuasi darurat, orisinalitas media kampanye kesehatan masyarakat, serta kecerdasan teori PMI.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4">
                        <div class="border-l-4 border-red-600 pl-4">
                            <h4 class="font-bold text-gray-950 text-sm">Respons Kemanusiaan</h4>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Mengasah kesiapan mental, kecepatan koordinasi, dan ketepatan pertolongan korban dalam keadaan darurat bencana.</p>
                        </div>
                        <div class="border-l-4 border-red-600 pl-4">
                            <h4 class="font-bold text-gray-950 text-sm">Solidaritas Sosial</h4>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Mempersatukan kontingen PMR dari berbagai daerah sekolah untuk saling berkolaborasi, belajar, dan berkreasi.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ------------------------------------------------------------- -->
    <!-- COMPETITION CATEGORIES SECTION -->
    <!-- ------------------------------------------------------------- -->
    <section id="competition" class="py-20 bg-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
                <span class="text-xs font-bold text-red-600 uppercase tracking-widest block">Lomba Utama</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-950 tracking-tight">Empat Bidang Kompetisi PMR</h2>
                <p class="text-gray-600 text-sm sm:text-base">
                    Pilih bidang keahlian terbaik tim Anda. Setiap sekolah diperkenankan mendaftarkan maksimal 1 tim pada masing-masing bidang di bawah ini.
                </p>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Category 1: Pertolongan Pertama -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm hover:shadow-xl hover:border-red-100 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center font-bold">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <!-- First Aid Kit Icon -->
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h4m-2-2v4"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-extrabold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100 uppercase tracking-wider">Lomba Beregu</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-950 mt-5">Pertolongan Pertama (PP)</h3>
                        <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                            Skenario penanganan kegawatdaruratan medis nyata untuk menguji respon taktis, ketepatan klinis pembalutan, pembidaian, dan ketahanan mental tim.
                        </p>
                        
                        <div class="mt-6 space-y-4">
                            <div class="text-xs text-gray-600 bg-slate-50 p-4 rounded-xl border border-slate-100 leading-relaxed">
                                <span class="font-bold text-gray-950 block mb-1">Ketentuan Utama Lomba:</span>
                                Satu tim terdiri atas 4 orang pelaku. Menangani kasus simulasi pingsan, fraktur, pendarahan luar, dan luka bakar dalam waktu maksimal 12 menit. Setiap anggota tim wajib memahami konsep pertolongan pertama dasar Palang Merah. Waktu dihitung presisi sejak tim memasuki area simulasi korban.
                            </div>
                            <!-- Grading Details -->
                            <div>
                                <span class="text-xs font-bold text-gray-950 block mb-2">Aspek Penilaian Juri:</span>
                                <div class="grid grid-cols-2 gap-2 text-[11px] text-gray-600">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>APD &amp; Triage (25%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Balut Bidai (35%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Akurasi Diagnosa (20%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Manajemen Tim (20%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" data-category="Pertolongan Pertama" class="open-register-btn mt-6 w-full py-3 bg-red-600 text-white font-bold rounded-2xl text-xs hover:bg-red-700 transition-all flex items-center justify-center gap-1.5">
                        <span>Pilih Kategori Ini</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>

                <!-- Category 2: Pendidikan Kesehatan -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm hover:shadow-xl hover:border-red-100 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center font-bold">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <!-- Megaphone/Campaign icon -->
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-extrabold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100 uppercase tracking-wider">Penyuluhan</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-950 mt-5">Pendidikan Kesehatan (PK)</h3>
                        <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                            Penyampaian penyuluhan kampanye kreatif, komunikatif, dan edukatif bertema kebersihan diri, donor darah remaja, serta pencegahan penyakit menular.
                        </p>
                        
                        <div class="mt-6 space-y-4">
                            <div class="text-xs text-gray-600 bg-slate-50 p-4 rounded-xl border border-slate-100 leading-relaxed">
                                <span class="font-bold text-gray-950 block mb-1">Ketentuan Utama Lomba:</span>
                                Menyajikan materi berdurasi maksimal 8 menit menggunakan media pameran orisinal (alat peraga fisik atau infografis buatan tim) diikuti 5 menit intervensi juri.
                            </div>
                            <!-- Grading Details -->
                            <div>
                                <span class="text-xs font-bold text-gray-950 block mb-2">Aspek Penilaian Juri:</span>
                                <div class="grid grid-cols-2 gap-2 text-[11px] text-gray-600">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Kelengkapan Medis (30%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Media Kreatif (35%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Public Speaking (20%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Tanya-Jawab Juri (15%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" data-category="Pendidikan Kesehatan" class="open-register-btn mt-6 w-full py-3 bg-red-600 text-white font-bold rounded-2xl text-xs hover:bg-red-700 transition-all flex items-center justify-center gap-1.5">
                        <span>Pilih Kategori Ini</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>

                <!-- Category 3: Pasang Bongkar Tandu -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm hover:shadow-xl hover:border-red-100 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center font-bold">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <!-- Physical / Tandu assembly icon -->
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 15H19c0 .553-.448 1-1 1h-2c-.552 0-1-.447-1-1v-2c0-.553.448-1 1-1h3.382l-.714-2.14a2 2 0 00-1.9-1.36h-3.535a2 2 0 01-1.414-.586l-1.085-1.086A2 2 0 0010.414 6H7a2 2 0 00-2 2v6h3a1 1 0 011 1v2"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-extrabold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100 uppercase tracking-wider">Adu Kecepatan</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-950 mt-5">Pasang Bongkar Tandu</h3>
                        <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                            Ajang adu ketangkasan fisik, kecepatan waktu perakitan, kerapian, kekencangan simpul, dan presisi jarak antar silang tandu bambu darurat.
                        </p>
                        
                        <div class="mt-6 space-y-4">
                            <div class="text-xs text-gray-600 bg-slate-50 p-4 rounded-xl border border-slate-100 leading-relaxed">
                                <span class="font-bold text-gray-950 block mb-1">Ketentuan Utama Lomba:</span>
                                Dirakit berpasangan (2 orang pelaksana utama) menggunakan 2 batang bambu induk utama panjang murni, anak silang penyangga tandu, serta tali rami PMI standar.
                            </div>
                            <!-- Grading Details -->
                            <div>
                                <span class="text-xs font-bold text-gray-950 block mb-2">Aspek Penilaian Juri:</span>
                                <div class="grid grid-cols-2 gap-2 text-[11px] text-gray-600">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Kecepatan Rakit (40%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Kekuatan Simpul (30%)</span>
                                        </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Presisi Bentang (20%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Kerapian Akhir (10%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" data-category="Pasang Bongkar Tandu" class="open-register-btn mt-6 w-full py-3 bg-red-600 text-white font-bold rounded-2xl text-xs hover:bg-red-700 transition-all flex items-center justify-center gap-1.5">
                        <span>Pilih Kategori Ini</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>

                <!-- Category 4: Cerdas Cermat -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm hover:shadow-xl hover:border-red-100 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center font-bold">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <!-- Academic quiz icon -->
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-extrabold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100 uppercase tracking-wider">Cerdas Cermat</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-950 mt-5">Cerdas Cermat PMR</h3>
                        <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                            Tantangan kecerdasan akademik beregu menguji pemahaman sejarah kepalangmerahan dunia, hukum kemanusiaan internasional, donor darah, dan obat keluarga.
                        </p>
                        
                        <div class="mt-6 space-y-4">
                            <div class="text-xs text-gray-600 bg-slate-50 p-4 rounded-xl border border-slate-100 leading-relaxed">
                                <span class="font-bold text-gray-950 block mb-1">Ketentuan Utama Lomba:</span>
                                Sesi kualifikasi tertulis (Pilihan Ganda), diikuti babak semifinalis interaktif, serta panggung finalis berbel rebutan dengan aturan poin minus.
                            </div>
                            <!-- Grading Details -->
                            <div>
                                <span class="text-xs font-bold text-gray-950 block mb-2">Aspek Penilaian Juri:</span>
                                <div class="grid grid-cols-2 gap-2 text-[11px] text-gray-600">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Kecepatan Bel (25%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Akurasi Lisan (45%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Kerjasama Tim (15%)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-600"></div>
                                        <span>Strategi Bel (15%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" data-category="Cerdas Cermat" class="open-register-btn mt-6 w-full py-3 bg-red-600 text-white font-bold rounded-2xl text-xs hover:bg-red-700 transition-all flex items-center justify-center gap-1.5">
                        <span>Pilih Kategori Ini</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>

            </div>
        </div>
    </section>


    <!-- ------------------------------------------------------------- -->
    <!-- TIMELINE / JOURNEY SECTION -->
    <!-- ------------------------------------------------------------- -->
    <section id="schedule" class="py-20 bg-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto space-y-3 mb-16">
                <span class="text-xs font-bold text-red-600 uppercase tracking-widest block">Roadmap Kegiatan</span>
                <h2 class="text-3xl font-black text-gray-950 tracking-tight">Timeline &amp; Agenda Lomba</h2>
                <p class="text-gray-500 text-sm">
                    Ikuti setiap fase penting PMR Competition 2026. Persiapkan kelengkapan dokumen administrasi sekolah secara matang.
                </p>
            </div>

            <!-- Horizontal Timeline Stepper Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- Step 1 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden">
                    <span class="absolute top-2 right-4 text-4xl font-black text-slate-100 select-none">01</span>
                    <span class="text-xs font-extrabold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100">Registrasi</span>
                    <h3 class="font-bold text-gray-950 mt-5 text-base">Pendaftaran Kontingen</h3>
                    <p class="text-[11px] text-gray-400 font-bold mt-1">10 Jan - 15 Feb 2026</p>
                    <p class="text-xs text-gray-500 mt-3 leading-relaxed">
                        Pengunggahan kelengkapan mandiri berkas administrasi tim, rekomendasi pembina, dan pemilihan bidang lomba di portal.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden">
                    <span class="absolute top-2 right-4 text-4xl font-black text-slate-100 select-none">02</span>
                    <span class="text-xs font-extrabold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100">Technical</span>
                    <h3 class="font-bold text-gray-950 mt-5 text-base">Verifikasi &amp; TM</h3>
                    <p class="text-[11px] text-gray-400 font-bold mt-1">20 Feb - 05 Mar 2026</p>
                    <p class="text-xs text-gray-500 mt-3 leading-relaxed">
                        Verifikasi lisensi kepengurusan PMR aktif sekolah oleh PMI Wilayah dan penentuan juklak-juknis dewan juri.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden">
                    <span class="absolute top-2 right-4 text-4xl font-black text-slate-100 select-none">03</span>
                    <span class="text-xs font-extrabold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100">Main Event</span>
                    <h3 class="font-bold text-gray-950 mt-5 text-base">Hari Utama Lomba</h3>
                    <p class="text-[11px] text-gray-400 font-bold mt-1">20 Maret 2026</p>
                    <p class="text-xs text-gray-500 mt-3 leading-relaxed">
                        Pelaksanaan seluruh simulasi pos kebencanaan, panggung cerdas cermat, serta presentasi kampanye kesehatan gabungan.
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden">
                    <span class="absolute top-2 right-4 text-4xl font-black text-slate-100 select-none">04</span>
                    <span class="text-xs font-extrabold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-100">Closing</span>
                    <h3 class="font-bold text-gray-950 mt-5 text-base">Pengumuman Juara</h3>
                    <p class="text-[11px] text-gray-400 font-bold mt-1">22 Maret 2026</p>
                    <p class="text-xs text-gray-500 mt-3 leading-relaxed">
                        Pesta penganugerahan trofi piala bergilir kehormatan PMI, pemberian piagam nasional berkredit, dan penutupan acara.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- ------------------------------------------------------------- -->
    <!-- AWARDS / PODIUM SECTION -->
    <!-- ------------------------------------------------------------- -->
    <section id="awards" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto space-y-3 mb-16">
                <span class="text-xs font-bold text-red-600 uppercase tracking-widest block">Hadiah Pembinaan</span>
                <h2 class="text-3xl font-black text-gray-950 tracking-tight">Penghargaan Juara Umum</h2>
                <p class="text-gray-500 text-sm">
                    Rebut trofi fisik kebanggaan, piagam berangka akreditasi penuh PMI, serta paket starter kit relawan kemanusiaan tingkat nasional.
                </p>
            </div>

            <!-- Awards Podium Columns -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch max-w-5xl mx-auto">
                
                <!-- 2nd Place Card -->
                <div class="bg-white border-2 border-gray-100 hover:border-gray-200 rounded-3xl p-6 sm:p-8 flex flex-col justify-between shadow-sm transition-all duration-300 order-2 md:order-1">
                    <div class="space-y-4">
                        <span class="text-5xl">🥈</span>
                        <h4 class="text-lg font-bold text-gray-500">2nd Place</h4>
                        <span class="block text-3xl font-black text-gray-950">Rp 5.000.000</span>
                        <p class="text-xs font-semibold text-gray-700">Juara Kedua Umum Nasional</p>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Medali Perak Fisik, Piagam Prestasi Resmi PP-PMI, dan Starter Kit Relawan Kemanusiaan.
                        </p>
                    </div>
                </div>

                <!-- 1st Place Card (High Contrast Deep Red) -->
                <div class="bg-red-600 text-white rounded-3xl p-6 sm:p-8 flex flex-col justify-between shadow-xl shadow-red-100 transform md:-translate-y-4 transition-transform hover:scale-[1.02] duration-300 order-1 md:order-2">
                    <div class="space-y-4">
                        <span class="text-5xl">🏆</span>
                        <h4 class="text-lg font-bold text-red-200">1st Place</h4>
                        <span class="block text-4xl font-black text-white">Rp 10.000.000</span>
                        <p class="text-xs font-bold text-white">Juara Pertama Umum Piala Bergilir</p>
                        <p class="text-xs text-red-100 leading-relaxed">
                            Trofi Emas Kehormatan PMI, Dana Dukungan Pembinaan, Piagam Penghargaan Kreditasi, &amp; Kemitraan Program.
                        </p>
                    </div>
                </div>

                <!-- 3rd Place Card -->
                <div class="bg-white border-2 border-gray-100 hover:border-gray-200 rounded-3xl p-6 sm:p-8 flex flex-col justify-between shadow-sm transition-all duration-300 order-3 md:order-3">
                    <div class="space-y-4">
                        <span class="text-5xl">🥉</span>
                        <h4 class="text-lg font-bold text-amber-700">3rd Place</h4>
                        <span class="block text-3xl font-black text-gray-950">Rp 2.500.000</span>
                        <p class="text-xs font-semibold text-gray-700">Juara Ketiga Umum Nasional</p>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Medali Perunggu Fisik, Piagam Prestasi Resmi PP-PMI, dan Starter Paket Relawan Muda.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ------------------------------------------------------------- -->
    <!-- DYNAMIC REGISTRATIONS SUBSECTION (DASHBOARD) -->
    <!-- ------------------------------------------------------------- -->
    <section class="py-20 bg-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
                <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-950">Daftar Kontingen Sekolah</h3>
                        <p class="text-xs text-gray-500">Melihat daftar sekolah yang sudah sukses terdaftar dalam database</p>
                    </div>
                    <div class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-xs font-bold border border-red-100 flex items-center gap-1.5">
                        <span>Total:</span>
                        <span class="reg-count-badge font-black"><?php echo e($registrationsCount); ?></span>
                    </div>
                </div>

                <!-- Scrollable Registrations dynamic element box -->
                <div id="registrations-list" class="space-y-4 max-h-[400px] overflow-y-auto pr-2">
                    <!-- Loading State Placeholder -->
                    <div class="text-center py-8 text-gray-500">
                        <svg class="animate-spin h-6 w-6 text-red-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-xs mt-2">Memuat daftar kontingen dari database...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ------------------------------------------------------------- -->
    <!-- FAQ SECTION -->
    <!-- ------------------------------------------------------------- -->
    <section id="faq" class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center space-y-3 mb-16">
                <span class="text-xs font-bold text-red-600 uppercase tracking-widest block">Pertanyaan Umum</span>
                <h2 class="text-3xl font-black text-gray-950 tracking-tight">Tanya &amp; Jawab Lomba</h2>
                <p class="text-gray-500 text-sm">
                    Butuh bantuan atau informasi mendalam terkait alur registrasi, delegasi, atau teknis lomba? Temukan jawabannya di bawah ini.
                </p>
            </div>

            <!-- FAQ List Accordion Grid -->
            <div class="space-y-4">
                
                <!-- FAQ Item 1 -->
                <div class="faq-container bg-slate-50 border border-slate-100 rounded-2xl p-5 hover:border-slate-200 transition-all duration-200">
                    <button type="button" class="faq-btn w-full flex justify-between items-center text-left focus:outline-none">
                        <span class="font-bold text-gray-900 text-sm sm:text-base">Bagaimana cara melakukan registrasi tim sekolah kami?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-answer hidden mt-4 pt-4 border-t border-slate-200/60 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Anda dapat langsung mendaftar dengan mengklik tombol "Daftar Sekarang" atau "Register" di navigasi maupun banner utama. Isi nama sekolah, pembimbing pendamping, kapten tim, serta data 3 anggota pendukung secara valid.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-container bg-slate-50 border border-slate-100 rounded-2xl p-5 hover:border-slate-200 transition-all duration-200">
                    <button type="button" class="faq-btn w-full flex justify-between items-center text-left focus:outline-none">
                        <span class="font-bold text-gray-900 text-sm sm:text-base">Siapa sajakah yang berhak menjadi pembina pendamping?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-answer hidden mt-4 pt-4 border-t border-slate-200/60 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Pembina pendamping adalah guru pembina PMR resmi yang ditunjuk oleh Kepala Sekolah melalui Surat Tugas dari institusi sekolah yang bersangkutan.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-container bg-slate-50 border border-slate-100 rounded-2xl p-5 hover:border-slate-200 transition-all duration-200">
                    <button type="button" class="faq-btn w-full flex justify-between items-center text-left focus:outline-none">
                        <span class="font-bold text-gray-900 text-sm sm:text-base">Apakah diperbolehkan satu sekolah mengirimkan lebih dari 1 tim?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-answer hidden mt-4 pt-4 border-t border-slate-200/60 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Ya, diperbolehkan. Sebuah sekolah dapat mendaftarkan maksimal 1 tim berkarya pada masing-masing bidang lomba yang berbeda (maksimal berpartisipasi di 4 kategori).
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-container bg-slate-50 border border-slate-100 rounded-2xl p-5 hover:border-slate-200 transition-all duration-200">
                    <button type="button" class="faq-btn w-full flex justify-between items-center text-left focus:outline-none">
                        <span class="font-bold text-gray-900 text-sm sm:text-base">Berapakah biaya pendaftaran pendelegasian tim?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-answer hidden mt-4 pt-4 border-t border-slate-200/60 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Biaya registrasi ditiadakan (Gratis) guna memacu inklusivitas kepatuhan sosial budaya kepanduan kemanusiaan di seluruh wilayah nusantara.
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ------------------------------------------------------------- -->
    <!-- CONTACT SECTION -->
    <!-- ------------------------------------------------------------- -->
    <section id="contact" class="py-20 bg-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-stretch">
                
                <!-- Contact Info Column -->
                <div class="lg:col-span-5 bg-slate-900 text-white rounded-3xl p-8 flex flex-col justify-between shadow-lg relative overflow-hidden">
                    <div class="absolute inset-0 pointer-events-none">
                        <div class="absolute -bottom-10 right-10 w-48 h-48 bg-red-600/20 rounded-full blur-2xl"></div>
                    </div>

                    <div class="space-y-6 relative">
                        <span class="text-xs font-bold text-red-500 uppercase tracking-widest block">Hubungi Panitia</span>
                        <h3 class="text-2xl font-black tracking-tight leading-snug">Ada Pertanyaan Lain? Hubungi Kami</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Hubungi sekretariat pendaftaran PMI untuk mendapatkan bantuan teknis mengenai formulir, juklak juknis lomba, atau verifikasi.
                        </p>

                        <div class="space-y-4 pt-4">
                            <div class="flex items-center gap-3 text-xs sm:text-sm">
                                <span class="text-xl">📍</span>
                                <span class="text-slate-300">Gedung Pusat PMI, Jl. Gatot Subroto No. 96, Jakarta</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs sm:text-sm">
                                <span class="text-xl">📧</span>
                                <span class="text-slate-300">pmr.competition2026@pmi.or.id</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs sm:text-sm">
                                <span class="text-xl">📞</span>
                                <span class="text-slate-300">+62 812-3456-7890</span>
                            </div>
                        </div>
                    </div>

                    <!-- Small Brand Footer -->
                    <div class="pt-8 border-t border-slate-800 text-[11px] text-slate-500 mt-8 relative">
                        <span>Layanan pengaduan dibuka Senin-Jumat pukul 08:00 - 16:00 WIB.</span>
                    </div>
                </div>

                <!-- Contact Form Column -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm flex flex-col justify-center">
                    <h4 class="text-xl font-bold text-gray-950 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span>Kirim Pesan Langsung</span>
                    </h4>

                    <form id="contact-form" action="<?php echo e(route('contact')); ?>" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                                <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Email Sekolah</label>
                                <input type="email" name="email" required placeholder="Contoh: smpn1@school.id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Isi Pesan / Pertanyaan</label>
                            <textarea name="message" rows="4" required placeholder="Tuliskan detail pertanyaan atau keluhan pendaftaran Anda di sini..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs tracking-wider uppercase transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <span>Kirim Pesan Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>


    <!-- ------------------------------------------------------------- -->
    <!-- FOOTER SECTION -->
    <!-- ------------------------------------------------------------- -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6 pb-8 border-b border-slate-900">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-600 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M10.5 3h3v7.5H21v3h-7.5V21h-3v-7.5H3v-3h7.5V3z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-white font-bold text-base tracking-tight leading-none">PMR COMPETITION 2026</span>
                        <span class="text-[10px] text-red-500 font-bold uppercase tracking-wider">Palang Merah Indonesia</span>
                    </div>
                </div>

                <div class="flex gap-6 text-xs font-semibold">
                    <a href="#about" class="hover:text-white transition-all">Tentang</a>
                    <a href="#competition" class="hover:text-white transition-all">Lomba</a>
                    <a href="#quiz" class="hover:text-white transition-all">Kuis</a>
                    <a href="#schedule" class="hover:text-white transition-all">Timeline</a>
                    <a href="#contact" class="hover:text-white transition-all">Hubungi Panitia</a>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-8 text-[11px] text-slate-600">
                <p>&copy; 2026 PMR Competition. Portal Resmi Kepemudaan Palang Merah Indonesia. Hak Cipta Dilindungi.</p>
                <div class="flex gap-4">
                    <span>Relawan Muda, Berbakti Untuk Negeri</span>
                </div>
            </div>
        </div>
    </footer>


    <!-- ------------------------------------------------------------- -->
    <!-- REGISTRATION MODAL -->
    <!-- ------------------------------------------------------------- -->
    <div id="register-modal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm justify-center items-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-lg shadow-2xl border border-gray-100 overflow-hidden transform scale-100 transition-transform duration-300">
            
            <!-- Modal Header -->
            <div class="bg-slate-900 p-6 text-white flex justify-between items-center">
                <div>
                    <h3 class="font-extrabold text-lg">Pendaftaran Kontingen</h3>
                    <p class="text-xs text-slate-400 mt-1">Lengkapi data tim perwakilan sekolah Anda dengan valid</p>
                </div>
                <button id="close-register-btn" type="button" class="w-8 h-8 rounded-full bg-slate-800 hover:bg-slate-700 flex items-center justify-center text-slate-300 transition-all focus:outline-none" aria-label="Close Modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form id="register-form" action="<?php echo e(route('register')); ?>" method="POST" class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                <?php echo csrf_field(); ?>
                
                <!-- School & Category Section -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Nama Sekolah</label>
                        <input type="text" name="school_name" required placeholder="Contoh: SMA Negeri 1 Jakarta" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Kategori Lomba</label>
                        <select name="category" id="category-select" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                            <option value="">-- Pilih Kategori Lomba --</option>
                            <option value="Pertolongan Pertama">Pertolongan Pertama</option>
                            <option value="Pendidikan Kesehatan">Pendidikan Kesehatan</option>
                            <option value="Pasang Bongkar Tandu">Pasang Bongkar Tandu</option>
                            <option value="Cerdas Cermat">Cerdas Cermat</option>
                        </select>
                    </div>
                </div>

                <!-- Mentor Name & Captain Name -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Pembimbing Pendamping</label>
                        <input type="text" name="mentor_name" required placeholder="Nama Guru Pembina" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Kapten Tim</label>
                        <input type="text" name="captain_name" required placeholder="Nama Siswa Kapten" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                    </div>
                </div>

                <!-- Members Group -->
                <div class="pt-2 border-t border-gray-100">
                    <span class="block text-xs font-bold text-gray-900 mb-3 uppercase tracking-wider">Daftar Anggota Pendukung:</span>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-500 mb-1">Anggota 1</label>
                            <input type="text" name="member_1" required placeholder="Nama Lengkap Anggota 1" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-500 mb-1">Anggota 2</label>
                            <input type="text" name="member_2" required placeholder="Nama Lengkap Anggota 2" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-500 mb-1">Anggota 3</label>
                            <input type="text" name="member_3" required placeholder="Nama Lengkap Anggota 3" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-red-500 focus:bg-white transition-all outline-none text-gray-900">
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full mt-4 py-3.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-2xl text-xs tracking-wider uppercase transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Kirim Formulir Pendaftaran</span>
                </button>
            </form>
        </div>
    </div>

</body>
</html>
<?php /**PATH /app/applet/resources/views/welcome.blade.php ENDPATH**/ ?>