<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientesImagens extends Model
{
    use HasFactory;

    protected $table = 'clientes_imagens';

    protected $primaryKey = "id";

    public $timestamps = false;

    protected $fillable = [
        'cliente_id',
        'caminho',
        'tipo',
        'principal',
    ];

}