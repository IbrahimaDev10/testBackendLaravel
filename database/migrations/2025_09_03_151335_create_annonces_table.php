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
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('marque_id');
            $table->unsignedBigInteger('modele_id');
            $table->string('titre');
            //$table->string('marque');
            //$table->string('model');
            $table->integer('annee');
            $table->string('carburant');
            $table->string('transmission');
            $table->string('kilometrage');
            $table->string('ville');
            $table->integer('prix');
            $table->text('description');
            $table->boolean('disponible')->default(true);
            $table->enum('type', ['vente', 'location'])->default('vente');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('marque_id')->references('id')->on('marques')->cascadeOnDelete();
            $table->foreign('modele_id')->references('id')->on('modeles')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};
