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
    Schema::create('t_productos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->foreignId('categoria_id')->constrained('categorias'); // FK
        $table->integer('stock');
        $table->decimal('precio', 10, 2);
        $table->enum('estado', ['Activo', 'Inactivo']);
        $table->timestamps();
        $table->softDeletes();

    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_productos');
    }
};
