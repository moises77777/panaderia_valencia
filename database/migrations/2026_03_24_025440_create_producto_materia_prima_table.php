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
        Schema::create('producto_materia_prima', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pan')->constrained('producto', 'id_pan')->onDelete('cascade');
            $table->foreignId('id_materia_prima')->constrained('materia_prima', 'id_materia_prima')->onDelete('cascade');
            $table->decimal('cantidad_necesaria', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_materia_prima');
    }
};
