<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('telefono')->nullable();
            $table->string('direccion')->nullable();
            $table->string('ciudad')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();

            // Relación 1:1 — un usuario tiene un solo perfil
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfiles');
    }
};
