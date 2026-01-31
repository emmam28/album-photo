<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio Photo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">

<nav class="bg-white shadow mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Prizm</h1>
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 font-bold">Admin</a>
            @else
                <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-900">Connexion</a>
            @endauth
        </div>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <h2 class="text-3xl font-bold mb-6 text-center">Derniers Albums</h2>

    @if($albums->isEmpty())
        <div class="text-center py-20 bg-white rounded-lg shadow">
            <p class="text-gray-500 text-xl">Aucun album public pour le moment.</p>
            <p class="text-sm text-gray-400 mt-2">(Pense à passer "is_public" à 1 dans la base de données !)</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($albums as $album)
                <a href="{{ route('gallery.show', $album) }}" class="group block bg-white rounded-lg shadow overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="h-64 overflow-hidden bg-gray-200 relative">
                        @if($album->cover_image_path)
                            <img src="{{ asset('storage/' . $album->cover_image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @elseif($album->photos->first())
                            <img src="{{ asset('storage/' . $album->photos->first()->path) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">Pas de photo</div>
                        @endif

                        <div class="absolute top-2 right-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                            {{ \Carbon\Carbon::parse($album->date_event)->format('d M Y') }}
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600">{{ $album->title }}</h3>
                        <p class="text-gray-600 mt-2 text-sm line-clamp-2">{{ $album->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>
