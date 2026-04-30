<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Remesa extends Model
{
    protected $fillable = [
        'nombre',
        'fecha_creacion',
        'fecha_inicio',
        'fecha_fin',
        'fecha_cobro',
        'estado',
    ];

    protected $casts = [
        'fecha_creacion' => 'date',
        'fecha_inicio'   => 'date',
        'fecha_fin'      => 'date',
        'fecha_cobro'    => 'date',
    ];

    public function recibos()
    {
        return $this->hasMany(Recibo::class);
    }

    /**
     * Recibos que realmente saldrán en el XML SEPA.
     * Mismo filtro que RemesaController::generarXml(): basta con que el
     * cliente tenga IBAN (el DNI del deudor no es obligatorio en pain.008).
     */
    public function recibosValidosXml()
    {
        return $this->recibos->filter(function ($recibo) {
            $cliente = $recibo->cliente;
            if (!$cliente) {
                return false;
            }
            return trim($cliente->iban ?? '') !== '';
        });
    }

    /**
     * Suma de los recibos que realmente van a salir en el XML.
     */
    public function totalXml(): float
    {
        return (float) $this->recibosValidosXml()
            ->sum(fn($r) => round($r->importe, 2));
    }

    /**
     * Número de recibos válidos que realmente van a salir en el XML.
     */
    public function countXml(): int
    {
        return $this->recibosValidosXml()->count();
    }
}
