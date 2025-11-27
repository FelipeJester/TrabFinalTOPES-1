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
    Schema::create('carros', function (Blueprint $table) {
        $table->id();
        $table->string('modelo'); // Ex: Civic
        $table->string('marca');  // Ex: Honda
        $table->integer('ano');   // Ex: 2022
        $table->decimal('preco', 10, 2); // Ex: 150000.00
        $table->string('foto'); // Caminho da foto (obrigatório pelo PDF)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carros');
    }
};
