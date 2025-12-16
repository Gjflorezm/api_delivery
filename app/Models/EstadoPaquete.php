<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadosPaquete extends Model
{
    use HasFactory;

    protected $table = 'estados_paquetes';

    protected $fillable = ['estado'];

    // Un estado puede pertenecer a varios paquetes
    public function paquetes(): HasMany
    {
        return $this->hasMany(Paquete::class, 'estado_id');
    }
}