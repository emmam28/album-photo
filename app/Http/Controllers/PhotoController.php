<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function store(Request $request, Album $album)
    {
        // 1. Validation (images uniquement, max 10Mo par image)
        $request->validate([
            'photos' => 'required',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240'
        ]);

        // 2. Boucle sur chaque fichier envoyé
        if($request->hasFile('photos')) {
            foreach($request->file('photos') as $file) {

                // Sauvegarde physique dans storage/app/public/albums/{id}
                $path = $file->store('albums/' . $album->id, 'public');

                // Sauvegarde en Base de Données
                $album->photos()->create([
                    'path' => $path,
                    'sort_order' => 0
                ]);
            }
        }

        return back()->with('success', 'Photos ajoutées !');
    }

    public function destroy(Photo $photo)
    {
        // 1. Supprimer le fichier du disque dur
        Storage::disk('public')->delete($photo->path);

        // 2. Supprimer la ligne en base de données
        $photo->delete();

        return back()->with('success', 'Photo supprimée.');
    }
}
