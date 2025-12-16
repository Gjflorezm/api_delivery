<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoMercancia extends Model
{
    use HasFactory;

    protected $table = 'tipo_mercancia';

    protected $fillable = ['tipo'];

    // Un tipo de mercancía puede estar en muchos detalles
    public function detalles(): HasMany
    {
        return $this->hasMany(DetallesPaquete::class, 'tipo_mercancia_id');
    }
}