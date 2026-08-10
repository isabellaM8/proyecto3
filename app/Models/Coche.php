<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Coche extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricula',
        'marca',
        'modelo',
        'color',
        'precio',
        'cliente_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function revisions()
    {
        return $this->hasMany(Revision::class);
    }
}
