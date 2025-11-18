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
        Schema::create('films', function (Blueprint $table) {
            $table->id(); // id : identifiant unique auto-incrémenté
            $table->string('titre'); // titre : chaîne de caractères pour le titre
            $table->date('date_sortie'); // date_sortie : stocke uniquement la date
            $table->string('realisateur')->nullable()->after('titre');
            $table->string('genre')->nullable()->after('realisateur');
            $table->text('synopsis')->nullable(); // synopsis : texte long, peut être nul
            $table->integer('duree'); // duree : nombre entier pour les minutes
            $table->decimal('note', 3, 1)->nullable(); // note : nombre décimal (ex: 4.5), peut être nul
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
