<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'slug', 
        'subtitle', 
        'icono', 
        'descripcion_breve', 
        'descripcion_extensa', 
        'imagen_principal',
        'visible'
    ];

    /**
     * Relación con los subservicios
     */
    public function subServices()
    {
        return $this->hasMany(SubService::class);
    }
}
