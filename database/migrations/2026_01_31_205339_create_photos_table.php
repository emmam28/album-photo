<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            //Lien vers l'album.Si on supprime l'album, on supprime les photos avec.
            $table->foreignId('album_id')->constrained()->onDelete('cascade');
            $table->string('path');//Chemin de la photo
            $table->string('caption')->nullable();//legende de la photo tres optionelle
            $table->integer('sort_order')->default(0);//Changer ordre d'affichage
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
