<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gorra extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen'
    ];
}
