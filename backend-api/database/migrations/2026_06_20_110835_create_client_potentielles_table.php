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
        Schema::create('client_potentielles', function (Blueprint $table) {
            // 1. Identifiant unique (Auto-incrémenté)
            $table->id();

            // 2. Informations de contact de base
            $table->string('nom');
            $table->string('email')->unique(); // 'unique' empêche d'avoir deux fois le même e-mail

            // 3. Statut du prospect (ex: 'Nouveau', 'En cours', 'Converti')
            $table->string('status');

            // 4. Informations sur le profil du client (Acceptent les valeurs vides : nullable)
            $table->string('secteur')->nullable(); 
            $table->text('interet_potentielle')->nullable(); // 'text' permet d'écrire de longs paragraphes
            $table->string('source')->nullable(); // D'où vient-il ? (ex: 'WhatsApp', 'Facebook')

            // 5. Estimations financières et statistiques
            // decimal(10,2) signifie : 10 chiffres au total, dont 2 après la virgule (ex: 1500.50 €)
            $table->decimal('estimations_valeur', 10, 2)->default(0.00);
            
            // integer pour stocker un pourcentage de réussite (ex: 75 pour 75%)
            $table->integer('probabilite_reussi')->default(0);

            // 6. Zone de texte pour tes remarques ou les retours de l'IA
            $table->text('notes')->nullable();

            // 7. Crée automatiquement deux colonnes : created_at et updated_at (dates de création/modification)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_potentielles');
    }
};