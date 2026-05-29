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
    Schema::create('notas', function (Blueprint $table) {
        $table->id(); // bigint (PK) Autoincremental [cite: 36]
        $table->string('titulo', 120); // Obligatorio, máximo 120 caracteres [cite: 36]
        $table->text('contenido'); // Obligatorio [cite: 36]
        $table->string('categoria', 40); // Obligatorio (Personal, Trabajo, Estudio, Ideas) [cite: 36]
        $table->boolean('fijada')->default(false); // Por defecto false [cite: 36]
        $table->timestamps(); // created_at y updated_at [cite: 36]
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
