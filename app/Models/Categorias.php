<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorias extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $primaryKey = "id";

    public $timestamps = true;

    protected $fillable = [
        'nome',
        'descricao'
    ];
    
}