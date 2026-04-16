<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $fillable = [
        'nome',
        'email',
        'senha', // Verifique se está escrito certo aqui
    ];

    // O Laravel precisa saber que a "senha" é o campo de autenticação
    public function getAuthPassword()
    {
        return $this->senha;
    }
}
