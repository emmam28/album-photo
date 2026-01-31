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
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('title'); //pour le titre du l'ablum (ex Lille-Marseille)
            $table->string('slug');//URL (ex : lille-vs-marseille)
            $table->text('description')->nullable();//Description optionelle mais souvent mise
            $table->date('date_event');//Date de l'évenement
            $table->boolean('is_public')->default(false);//Par défaut on le met en faux
            $table->string('cover_image_path')->nullable();//Image de couverture optionnelle
            $table->timestamps();//Date de création et MAJ automatique


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
