<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'apellidos',
        'dni',
        'iban',
        'referencia_mandato',
        'fecha_firma_mandato',
    ];

    protected $casts = [
        'fecha_firma_mandato' => 'date',
    ];

    public function recibos()
    {
        return $this->hasMany(Recibo::class);
    }
}
