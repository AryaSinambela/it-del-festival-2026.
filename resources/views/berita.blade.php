<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - IT Del Festival 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-800">IT DEL <span class="text-yellow-500">FESTIVAL</span></a>
            <div class="space-x-6 font-medium">
                <a href="/" class="text-gray-600 hover:text-blue-700">Beranda</a>
                <a href="/berita" class="text-blue-700 border-b-2 border-blue-700 pb-1">Berita Event</a>
                <a href="#" class="text-gray-600 hover:text-blue-700">Unduh Panduan</a>
                <a href="/kontak" class="text-gray-600 hover:text-blue-700">Kontak Panitia</a>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 text-center">Update Informasi & Berita Terkini</h1>

        @if($articles->isEmpty())
            <div class="bg-amber-50 border border-amber-200 text-amber-900 px-6 py-8 rounded-xl text-center max-w-lg mx-auto shadow-sm">
                <div class="text-yellow-600 text-3xl mb-2">💡</div>
                <p class="font-bold text-lg">Belum ada info atau pengumuman lomba.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($articles as $article)
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-lg transition flex flex-col">
                        <div class="h-48 w-full bg-gray-200 overflow-hidden">
                            @if($article->image)
                                <img src="{{ asset('storage/posts/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-blue-800 flex items-center justify-center text-white font-bold text-lg">
                                    IT Del Festival
                                </div>
                            @endif
                        </div>
                        <div class="p-6 flex-1">
                            <h2 class="text-xl font-bold text-blue-900 mb-2">{{ $article->title }}</h2>
                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($article->content, 100) }}</p>
                            <span class="text-xs text-yellow-700 font-bold bg-yellow-100 px-2 py-1 rounded">
                                {{ $article->created_at->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif 
    </main>

</body>
</html>