<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallesPaquete extends Model
{
    use HasFactory;

    protected $table = 'detalles_paquetes';

    protected $fillable = [
        'paquete_id',
        'tipo_mercancia_id',
        'dimension',
        'peso',
        'fecha_entrega'
    ];

    // Un detalle pertenece a un paquete
    public function paquete(): BelongsTo
    {
        return $this->belongsTo(Paquete::class, 'paquete_id');
    }

    // Un detalle pertenece a un tipo de mercancía
    public function tipoMercancia(): BelongsTo
    {
        return $this->belongsTo(TipoMercancia::class, 'tipo_mercancia_id');
    }
}
