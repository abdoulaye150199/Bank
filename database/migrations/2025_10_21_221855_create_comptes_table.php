<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('comptes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('numeroCompte')->unique();
            $table->string('titulaireCompte');
            $table->string('typeCompte');
            $table->decimal('solde', 15, 2)->default(0.00);
            $table->timestamp('dateCreation');
            $table->string('statutCompte')->default('actif');
            $table->uuid('client_id');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->timestamps();
            
            $table->index(['client_id', 'numeroCompte']);
            $table->index(['typeCompte', 'statutCompte']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comptes');
    }
};
