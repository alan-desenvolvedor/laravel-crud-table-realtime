<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes_imagens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cliente_id')
                ->constrained('clientes')
                ->onDelete('cascade');

            $table->string('caminho');
            $table->string('tipo')->nullable();
            $table->boolean('principal')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes_imagens');
    }
};
