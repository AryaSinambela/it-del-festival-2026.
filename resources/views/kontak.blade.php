<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Pengaduan - IT Del Festival 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AlpineJS untuk membuat dropdown FAQ bisa diklik buka-tutup dengan lancar -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white text-gray-800 font-sans">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-800 tracking-wide">IT DEL <span class="text-yellow-500">FESTIVAL</span></a>
            <div class="space-x-6 font-medium">
                <a href="/" class="text-gray-600 hover:text-blue-700">Beranda</a>
                <a href="/berita" class="text-gray-600 hover:text-blue-700">Berita Event</a>
                <a href="#" class="text-gray-600 hover:text-blue-700">Unduh Panduan</a>
                <a href="/kontak" class="text-blue-700 border-b-2 border-blue-700 pb-1">Kontak Panitia</a>
            </div>
        </div>
    </nav>

    <!-- CONTENT WRAPPER -->
    <main class="max-w-4xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-gray-900 mb-2 text-center">Layanan Pengaduan & FAQ</h1>
        <p class="text-gray-600 text-center mb-12">Punya pertanyaan seputar IT Del Festival atau Olimpiade? Cek jawaban cepat di bawah atau hubungi langsung panitia kami.</p>

        <!-- SECTION 1: PERTANYAAN UMUM (FAQ) -->
        <section class="mb-16">
            <h2 class="text-2xl font-bold text-blue-950 mb-6 flex items-center gap-2">
                <span>💡</span> Pertanyaan yang Sering Diajukan (FAQ)
            </h2>
            
            <div class="space-y-4">
                <!-- FAQ 1 -->
                <div x-data="{ open: false }" class="border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                    <button @click="open = !open" class="w-full text-left p-5 font-bold text-blue-900 bg-gray-50 flex justify-between items-center hover:bg-gray-100 transition">
                        <span>Bagaimana alur pendaftaran peserta IT Del Festival 2026?</span>
                        <span x-show="!open">▼</span><span x-show="open">▲</span>
                    </button>
                    <div x-show="open" x-transition class="p-5 border-t border-gray-200 bg-white text-gray-600 leading-relaxed">
                        Pendaftaran dapat dilakukan secara daring melalui tombol <strong>Google Form</strong> yang tersedia di halaman utama website ini. Pastikan berkas pendukung telah diunggah dengan lengkap sebelum mengirimkan formulir.
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div x-data="{ open: false }" class="border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                    <button @click="open = !open" class="w-full text-left p-5 font-bold text-blue-900 bg-gray-50 flex justify-between items-center hover:bg-gray-100 transition">
                        <span>Di mana saya bisa melihat ketentuan teknis masing-masing perlombaan?</span>
                        <span x-show="!open">▼</span><span x-show="open">▲</span>
                    </button>
                    <div x-show="open" x-transition class="p-5 border-t border-gray-200 bg-white text-gray-600 leading-relaxed">
                        Seluruh syarat dan ketentuan khusus perlombaan umum maupun olimpiade terangkum lengkap di dalam <strong>Rulebook (Buku Panduan)</strong> yang dapat diunduh pada menu navigasi bagian atas.
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div x-data="{ open: false }" class="border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                    <button @click="open = !open" class="w-full text-left p-5 font-bold text-blue-900 bg-gray-50 flex justify-between items-center hover:bg-gray-100 transition">
                        <span>Apakah diperbolehkan mendaftar lebih dari satu cabang perlombaan?</span>
                        <span x-show="!open">▼</span><span x-show="open">▲</span>
                    </button>
                    <div x-show="open" x-transition class="p-5 border-t border-gray-200 bg-white text-gray-600 leading-relaxed">
                        Peserta diperbolehkan mendaftar lebih dari satu cabang perlombaan, selama jadwal pelaksanaan *technical meeting* atau pelaksanaan lomba tidak saling bentrok.
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: CONTACT PERSON WHATSAPP -->
        <section>
            <h2 class="text-2xl font-bold text-blue-950 mb-6 flex items-center gap-2">
                <span>📞</span> Kontak Person Resmi Panitia
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Group 1: IT Del Festival -->
                <div class="bg-blue-50 border border-blue-100 p-6 rounded-2xl shadow-sm">
                    <h3 class="text-lg font-bold text-blue-900 mb-4 pb-2 border-b border-blue-200">
                        🏆 Panitia IT Del Festival
                    </h3>
                    <div class="space-y-3">
                        <a href="https://wa.me/6282160178906" target="_blank" class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100 hover:border-green-500 hover:shadow-sm transition group">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Laura Simamora</p>
                                <p class="text-xs text-gray-500">+62 821-6017-8906</p>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-lg group-hover:bg-green-500 group-hover:text-white transition">Chat WA</span>
                        </a>
                        <a href="https://wa.me/6282213836730" target="_blank" class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100 hover:border-green-500 hover:shadow-sm transition group">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Martogi Sihotang</p>
                                <p class="text-xs text-gray-500">+62 822-1383-6730</p>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-lg group-hover:bg-green-500 group-hover:text-white transition">Chat WA</span>
                        </a>
                    </div>
                </div>

                <!-- Group 2: Olimpiade IT Del -->
                <div class="bg-yellow-50 border border-yellow-100 p-6 rounded-2xl shadow-sm">
                    <h3 class="text-lg font-bold text-blue-900 mb-4 pb-2 border-b border-yellow-200">
                        ✏️ Panitia Olimpiade IT Del
                    </h3>
                    <div class="space-y-3">
                        <a href="https://wa.me/6285373339913" target="_blank" class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100 hover:border-green-500 hover:shadow-sm transition group">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Sarah Armina Siregar</p>
                                <p class="text-xs text-gray-500">0853-7333-9913</p>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-lg group-hover:bg-green-500 group-hover:text-white transition">Chat WA</span>
                        </a>
                        <a href="https://wa.me/6281269454699" target="_blank" class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100 hover:border-green-500 hover:shadow-sm transition group">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Ruth Fanysia Angel Silalahi</p>
                                <p class="text-xs text-gray-500">0812-6945-4699</p>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-lg group-hover:bg-green-500 group-hover:text-white transition">Chat WA</span>
                        </a>
                        <a href="https://wa.me/6285262216663" target="_blank" class="flex items-center justify-between p-3 bg-white rounded-xl border border-gray-100 hover:border-green-500 hover:shadow-sm transition group">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Bethania Simangunsong</p>
                                <p class="text-xs text-gray-500">0852-6221-6663</p>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-lg group-hover:bg-green-500 group-hover:text-white transition">Chat WA</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

</body>
</html>