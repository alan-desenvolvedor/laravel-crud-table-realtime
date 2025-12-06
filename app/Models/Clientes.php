<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clientes extends Model
{
    use HasFactory;
    protected $table = 'clientes';
    protected $primaryKey = "id";
    public $timestamps = true;

    protected $fillable = [
        'categoria_id',
        'nome',
        'email',
        'telefone',
        'cpf',
        'data_nascimento',
        'endereco',
        'cidade',
        'estado',
        'cep',
        'imagem_principal_id',
    ];

    public function categorias()
    {
        return $this->belongsTo(Categorias::class, 'categoria_id', 'id');
    }

    public function imagemPrincipal()
    {
        return $this->hasOne(ClientesImagens::class, 'id', 'imagem_principal_id');
    }

}