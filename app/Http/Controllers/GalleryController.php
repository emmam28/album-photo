<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    // Page d'accueil : Liste des albums publics
    public function index()
    {
        // On prend seulement les albums marqués "is_public" = true
        // ASTUCE : Pour le test, si tu n'as pas mis tes albums en "public" dans la BDD,
        // enlève le "->where('is_public', true)" temporairement.
        $albums = Album::where('is_public', true)
            ->with('photos') // On charge les photos pour récupérer la couverture
            ->orderBy('date_event', 'desc')
            ->get();

        return view('welcome', compact('albums'));
    }

    // Page détail : Les photos d'un album
    public function show(Album $album)
    {
        // Si l'album est privé, on bloque l'accès (sauf si on est admin)
        if (! $album->is_public && ! auth()->check()) {
            abort(404);
        }

        return view('gallery.show', compact('album'));
    }
}
