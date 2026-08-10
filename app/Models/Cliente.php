<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nif',
        'nombre',
        'direccion',
        'ciudad',
        'telefono',
    ];

    public function coches()
    {
        return $this->hasMany(Coche::class);
    }
}
