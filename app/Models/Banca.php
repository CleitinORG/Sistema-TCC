<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banca extends Model
{
    protected $table = 'banca';

    protected $fillable = ['nome', 'titulacao'];

    public function tccs()
    {
        return $this->hasMany(Tcc::class);
    }
}
