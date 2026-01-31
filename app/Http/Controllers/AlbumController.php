<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;   // <-- Important : Pour utiliser Str::slug
use App\Models\Album;         // <-- Important : Pour utiliser le modèle Album
use Illuminate\Support\Facades\Storage;
class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // On affichera la liste ici plus tard
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('albums.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation (Correction : ajout des guillemets)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date_event' => 'required|date',
            'description' => 'nullable',
        ]);

        // 2. Génération du slug et des valeurs par défaut
        // "Lens vs Marseille" devient "lens-vs-marseille-20240131"
        $validated['slug'] = Str::slug($validated['title']) . '-' . now()->format('Ymd');
        $validated['is_public'] = false; // Privé par défaut

        // 3. Création de l'album en base de données
        Album::create($validated);

        // 4. Redirection vers le dashboard
        return redirect()->route('dashboard')->with('success', 'Album créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Album $album)
    {
        $album->load('photos');

        return view('albums.show', compact('album'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Album $album)
    {



        // 1. On supprime physiquement le dossier des photos de cet album
        Storage::disk('public')->deleteDirectory('albums/' . $album->id);

        // 2. On supprime l'album de la base de données
        // (Les photos en BDD seront supprimées automatiquement grâce au "cascade" qu'on a mis dans la migration)
        $album->delete();

        return back()->with('success', 'Album et photos supprimés !');

    }

    // Nouvelle méthode pour le bouton Publier/Brouillon
    public function toggleStatus(Album $album)
    {
        // On inverse la valeur (Si c'est vrai ça devient faux, et inversement)
        $album->is_public = ! $album->is_public;
        $album->save();

        $status = $album->is_public ? 'PUBLIC' : 'PRIVÉ (Brouillon)';
        return back()->with('success', "L'album est maintenant $status.");
    }
}
