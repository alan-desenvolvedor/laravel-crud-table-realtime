<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('categorias')) {
            Schema::create('categorias', function (Blueprint $table) {
                $table->id();
                $table->string('nome');
                $table->text('descricao')->nullable();
                $table->timestamps();
            });
        }

        $categorias = [
            ['nome' => 'Cliente VIP', 'descricao' => 'Clientes premium com benefícios especiais'],
            ['nome' => 'Cliente Regular', 'descricao' => 'Cliente comum sem classificação especial'],
            ['nome' => 'Cliente Empresa', 'descricao' => 'Clientes corporativos'],
            ['nome' => 'Cliente Novo', 'descricao' => 'Clientes recém cadastrados'],
            ['nome' => 'Cliente Inativo', 'descricao' => 'Clientes sem atividade recente'],
        ];

        foreach ($categorias as $categoria) {
            DB::table('categorias')->updateOrInsert(
                ['nome' => $categoria['nome']],
                $categoria
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
