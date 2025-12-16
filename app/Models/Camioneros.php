<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Camioneros extends Model
{
  use HasFactory;
  protected $table="camioneros";
  protected $fillable = [
    'documento',
        'nombre',
        'apellido',
        'fecha_nacimiento',
        'licencia',
        'telefono'
  ];
  // Relación muchos a muchos con Camiones
  public function camiones(): BelongsToMany
    {
        return $this->belongsToMany(Camion::class, 'camioneros_camiones', 'camionero_id', 'camion_id')
                    ->withTimestamps();
    }

    // Relación uno a muchos con Paquetes
    public function paquetes(): HasMany
    {
        return $this->hasMany(Paquete::class);
    }
}
