<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'nome',
        'categoria',
        'fabricante',
        'preco',
        'estoque',
        'imagem',
    ];

    public function movimentacoes()
    {
        return $this->hasMany(Movimentacao::class);
    }
}