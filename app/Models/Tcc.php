<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tcc extends Model
{
    protected $table = 'tcc';

    protected $fillable = [
        'titulo',
        'aluno',
        'orientador',
        'paginas',
        'data',
        'hora',
        'resumo',
        'palavras_chave',
        'arquivo',
        'banca_id'
    ];

    public function banca()
    {
        return $this->belongsTo(Banca::class);
    }
}
