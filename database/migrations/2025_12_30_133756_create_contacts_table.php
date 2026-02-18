<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            // Lien avec l'utilisateur connecté (nullable pour les visiteurs non connectés)
            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');

            $table->enum('status', ['new', 'replied', 'closed'])->default('new');
            $table->timestamp('replied_at')->nullable();

            $table->timestamps();

            // Clé étrangère vers users
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
