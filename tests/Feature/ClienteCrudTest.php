<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Clientes;

class ClienteCrudTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function adicionar()
    {
        $cliente = Clientes::create([
            'nome' => 'Teste',
            'email' => 'teste@example.com',
            'telefone' => '999999999',
            'categoria_id' => 1,
            'cpf' => '11122233344',
            'data_nascimento' => '1990-01-01',
            'cep' => '00000-000',
            'endereco' => 'Rua A',
            'cidade' => 'Cidade',
            'estado' => 'SP',
        ]);

        $this->assertDatabaseHas('clientes', [
            'email' => 'teste@example.com'
        ]);
    }

    /** @test */
    public function atualizar()
    {
        $cliente = Clientes::create([
            'nome' => 'Antigo',
            'email' => 'old@example.com',
            'telefone' => '999999999',
            'categoria_id' => 1,
            'cpf' => '11122233344',
            'data_nascimento' => '1990-01-01',
            'cep' => '00000-000',
            'endereco' => 'Rua A',
            'cidade' => 'Cidade',
            'estado' => 'SP',
        ]);

        $cliente->update([
            'nome' => 'Novo'
        ]);

        $this->assertDatabaseHas('clientes', [
            'nome' => 'Novo'
        ]);
    }

    /** @test */
    public function excluir()
    {
        $cliente = Clientes::create([
            'nome' => 'Excluir',
            'email' => 'excluir@example.com',
            'telefone' => '999999999',
            'categoria_id' => 1,
            'cpf' => '11122233344',
            'data_nascimento' => '1990-01-01',
            'cep' => '00000-000',
            'endereco' => 'Rua A',
            'cidade' => 'Cidade',
            'estado' => 'SP',
        ]);

        $cliente->delete();

        $this->assertDatabaseMissing('clientes', [
            'email' => 'excluir@example.com'
        ]);
    }
}
