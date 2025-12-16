<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Paquete extends Model
{
    use HasFactory;

    protected $table = 'paquetes';

    protected $fillable = [
        'camionero_id',
        'estado_id',
        'direccion'
    ];

    // Un paquete pertenece a un camionero
    public function camionero(): BelongsTo
    {
        return $this->belongsTo(Camioneros::class);
    }

    // Un paquete pertenece a un estado
    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadosPaquete::class, 'estado_id');
    }

    // Un paquete tiene un detalle
    public function detalle(): HasOne
    {
        return $this->hasOne(DetallesPaquete::class, 'paquete_id');
    }
}