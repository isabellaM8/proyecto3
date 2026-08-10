<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revision extends Model
{
    use HasFactory;

    // Le indicamos a Laravel el nombre exacto de la tabla en la BD
    protected $table = 'revisions';

    protected $fillable = [
        'codigo',
        'filtro',
        'aceite',
        'frenos',
        'coche_id',
    ];

    public function coche()
    {
        return $this->belongsTo(Coche::class);
    }
}
