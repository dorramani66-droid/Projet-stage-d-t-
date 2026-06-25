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
        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('prompt_utilisateur');
            $table->json('contenu_ia')->nullable();
            $table->json('produits_ids')->nullable();
            $table->longText('newsletter_html');
            $table->text('whatsapp_message')->nullable();
            $table->string('catalogue_pdf_path')->nullable();
            $table->enum('statut', ['brouillon', 'envoye', 'echec'])->default('brouillon');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletters');
    }
};