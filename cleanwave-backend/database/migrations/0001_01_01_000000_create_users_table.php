<?php
// database/migrations/0001_01_01_000000_create_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Clé primaire auto-incrémentée
            $table->string('nom'); // Nom de l'utilisateur
            $table->string('email')->unique(); // Email unique pour éviter les doublons
            $table->timestamp('email_verified_at')->nullable(); // Pour la vérification email
            $table->string('password'); // Mot de passe hashé
            // Utiliser string au lieu d'enum pour plus de flexibilité
            $table->string('type')->default('citoyen'); // administrateur, collecteur, citoyen
            $table->rememberToken(); // Token "Se souvenir de moi"
            $table->timestamps(); // created_at et updated_at
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // Table pour les tokens Sanctum
       
    }
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};