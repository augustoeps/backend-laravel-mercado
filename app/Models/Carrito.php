<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Carrito extends Model
{
    
    use HasFactory;

    protected $table = 'carrito';

    protected $fillable = [
        'user_id',
        'fecha_creacion',
        'activo',
    ];

    public $timestamps = false;

    // Relación con User (opcional)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
