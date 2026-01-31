<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Album : {{ $album->title }}
                </h2>

                @if($album->is_public)
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded border border-green-400">EN LIGNE</span>
                @else
                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-500">BROUILLON</span>
                @endif
            </div>

            <div class="flex gap-2">
                <form action="{{ route('albums.toggle', $album) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    @if($album->is_public)
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded text-sm">
                            🔒 Passer en Privé
                        </button>
                    @else
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                            🌍 Publier l'album
                        </button>
                    @endif
                </form>

                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="font-bold text-lg mb-4">Ajouter des photos</h3>

                    <form action="{{ route('photos.store', $album) }}" method="POST" enctype="multipart/form-data" class="flex items-end gap-4">
                        @csrf
                        <div class="flex-1">
                            <input type="file" name="photos[]" multiple required
                                   class="block w-full text-sm text-gray-500
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-full file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-blue-50 file:text-blue-700
                                   hover:file:bg-blue-100">
                            <p class="text-xs text-gray-500 mt-1">Tu peux sélectionner plusieurs fichiers d'un coup.</p>
                        </div>
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Uploader
                        </button>
                    </form>

                    @if ($errors->any())
                        <div class="mt-4 p-4 bg-red-100 text-red-700 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($album->photos as $photo)
                    <div class="relative group">
                        <img src="{{ asset('storage/' . $photo->path) }}" class="w-full h-48 object-cover rounded shadow-sm">

                        <form action="{{ route('photos.destroy', $photo) }}" method="POST"
                              class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity"
                              onsubmit="return confirm('Supprimer cette photo ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white p-1 rounded-full text-xs">
                                🗑️
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            @if($album->photos->isEmpty())
                <p class="text-center text-gray-500 py-10">Cet album est vide pour le moment.</p>
            @endif

        </div>
    </div>
</x-app-layout>
