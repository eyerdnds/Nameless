<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'usuarios_id',
        'gorra_id',
        'cantidad'
    ];

    public function gorra()  
    {  
        return $this->belongsTo(Gorra::class);  
    }  

    public function user()  
    {  
        return $this->belongsTo(Usuarios::class, "usuarios_id");  
    }
}
