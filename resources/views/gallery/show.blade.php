<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $album->title }} - Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<div class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600 mb-2 inline-block">← Retour aux albums</a>
        <h1 class="text-3xl font-bold text-gray-900">{{ $album->title }}</h1>
        <p class="text-gray-500 mt-1">{{ \Carbon\Carbon::parse($album->date_event)->format('d F Y') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($album->photos as $photo)
            <a data-fslightbox="gallery" href="{{ asset('storage/' . $photo->path) }}" class="block overflow-hidden rounded shadow hover:opacity-90 transition">
                <img src="{{ asset('storage/' . $photo->path) }}" class="w-full h-64 object-cover" alt="Photo">
            </a>
        @endforeach
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/fslightbox/3.0.9/index.min.js"></script>
</body>
</html>
