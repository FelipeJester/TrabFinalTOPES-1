<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- Faltava essa linha aqui, tá ligado?
use Illuminate\Database\Eloquent\Model;

class Carro extends Model
{
    use HasFactory;

    protected $fillable = [
        'modelo',
        'marca',
        'ano',
        'preco',
        'foto',
    ];
}