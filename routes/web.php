<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlbumController; // <--- TRES IMPORTANT (Ne pas oublier cette ligne)
use App\Models\Album;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $albums = Album::orderBy('created_at', 'desc')->get();
    return view('dashboard',compact('albums'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Route pour changer le statut Public/Privé
    Route::patch('/albums/{album}/toggle-status', [AlbumController::class, 'toggleStatus'])->name('albums.toggle');

    // On remet la route des albums ici !
    Route::resource('albums', AlbumController::class);
});

Route::post('albumns/{album}/photos', [PhotoController::class, 'store'])->name('photos.store');
Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');
// Route Accueil (Liste des albums)
Route::get('/', [GalleryController::class, 'index'])->name('home');

// Route Détail d'un album (ex: /gallery/match-lens-lille)
Route::get('/gallery/{album:slug}', [GalleryController::class, 'show'])->name('gallery.show');

require __DIR__.'/auth.php';
