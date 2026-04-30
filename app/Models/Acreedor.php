<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acreedor extends Model
{
    protected $table = 'acreedores';

    protected $fillable = [
        'nombre',
        'id_acreedor',
        'iban',
        'bic',
        'pais',
        'direccion_linea1',
        'direccion_linea2',
    ];

    /**
     * Devuelve el acreedor "activo" (el primero). Si no existe, crea uno por defecto
     * para que la app nunca falle.
     */
    public static function actual(): self
    {
        return static::first() ?? static::create([
            'nombre'      => 'AINAHI',
            'id_acreedor' => 'ES8500054831392J',
            'iban'        => 'ES9121000418450200051332',
            'bic'         => 'CAIXESBBXXX',
            'pais'        => 'ES',
        ]);
    }
}
