<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Recibo extends Model
{
    protected $fillable = [
        'cliente_id',
        'remesa_id',
        'importe',
        'concepto',
        'fecha_cobro',
        'estado',
        'end_to_end_id',
        'motivo_devolucion',
        'fecha_estado',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function remesa()
    {
        return $this->belongsTo(Remesa::class);
    }

    /**
     * Devuelve SOLO la parte base del concepto, limpiando:
     *   - Rangos de fechas tipo (dd/mm/yyyy-dd/mm/yyyy)
     *   - Repeticiones del nombre del cliente (nombre + apellidos, apellidos
     *     suelto, o nombre suelto) que hayan quedado en la BD de conceptos
     *     antiguos.
     *
     * Así evitamos que al componer el concepto completo aparezca duplicado
     * el periodo y el nombre si en la BD todavía están "sucios".
     */
    public function conceptoBase(): string
    {
        $base = trim((string) ($this->concepto ?? ''));
        if ($base === '') {
            return '';
        }

        // 1) Quitar rangos de fechas (dd/mm/yyyy-dd/mm/yyyy), con tolerancia
        //    a espacios alrededor del guion y a años de 2 o 4 dígitos.
        $base = preg_replace(
            '#\s*\(\s*\d{1,2}/\d{1,2}/\d{2,4}\s*-\s*\d{1,2}/\d{1,2}/\d{2,4}\s*\)\s*#u',
            ' ',
            $base
        );

        // 2) Quitar repeticiones del nombre del cliente (case-insensitive).
        $cliente = $this->cliente;
        if ($cliente) {
            $nombre    = trim((string) ($cliente->nombre ?? ''));
            $apellidos = trim((string) ($cliente->apellidos ?? ''));
            $completo  = trim($nombre . ' ' . $apellidos);

            // Probamos primero el nombre completo (es el patrón más específico)
            // y luego cada parte por separado por si solo apareció una.
            $candidatos = array_values(array_filter([$completo, $apellidos, $nombre], fn($v) => $v !== ''));

            foreach ($candidatos as $c) {
                $base = preg_replace(
                    '/\s*' . preg_quote($c, '/') . '\s*/iu',
                    ' ',
                    $base
                );
            }
        }

        // Normalizar espacios repetidos.
        return trim(preg_replace('/\s+/u', ' ', $base));
    }

    /**
     * Devuelve solo el sufijo que se añade al concepto base: "(fi-ff) nombre apellidos".
     * Se usa en la vista para el preview gris debajo del campo editable, que ya
     * muestra la base arriba y no tiene sentido repetirla.
     */
    public function conceptoSufijo(?Remesa $remesa = null): string
    {
        $partes = [];

        $remesa = $remesa ?? ($this->relationLoaded('remesa') ? $this->getRelation('remesa') : null);
        if ($remesa && ($remesa->fecha_inicio || $remesa->fecha_fin)) {
            $fi = $this->formatFecha($remesa->fecha_inicio);
            $ff = $this->formatFecha($remesa->fecha_fin);
            $partes[] = "({$fi}-{$ff})";
        }

        $cliente = $this->cliente;
        if ($cliente) {
            $nombre = trim(($cliente->nombre ?? '') . ' ' . ($cliente->apellidos ?? ''));
            if ($nombre !== '') {
                $partes[] = $nombre;
            }
        }

        return implode(' ', $partes);
    }

    /**
     * Concepto completo que se enseña en la tabla y sale en el XML.
     * Formato: "<concepto_base> (<fi>-<ff>) <nombre apellidos>".
     *
     * El usuario solo escribe la parte base ("GIMNASIA MANTENIMIENTO (L-M-J 10:30-11:30)");
     * el periodo se toma de la remesa y el nombre del cliente.
     *
     * Se puede pasar la remesa explícitamente para evitar N+1 cuando se
     * itera sobre $remesa->recibos desde la vista.
     */
    public function conceptoCompleto(?Remesa $remesa = null): string
    {
        $partes = [];

        $base = $this->conceptoBase();
        if ($base !== '') {
            $partes[] = $base;
        }

        // Si no nos pasan la remesa, usar la relación (solo se carga si ya está,
        // para no provocar N+1 en vistas con muchos recibos).
        $remesa = $remesa ?? ($this->relationLoaded('remesa') ? $this->getRelation('remesa') : null);

        if ($remesa && ($remesa->fecha_inicio || $remesa->fecha_fin)) {
            $fi = $this->formatFecha($remesa->fecha_inicio);
            $ff = $this->formatFecha($remesa->fecha_fin);
            $partes[] = "({$fi}-{$ff})";
        }

        $cliente = $this->cliente;
        if ($cliente) {
            $nombre = trim(($cliente->nombre ?? '') . ' ' . ($cliente->apellidos ?? ''));
            if ($nombre !== '') {
                $partes[] = $nombre;
            }
        }

        return implode(' ', $partes);
    }

    /**
     * Formatea una fecha a d/m/Y aceptando Carbon, DateTime o string.
     * Así funciona aunque el cast 'date' no esté configurado en la Remesa.
     */
    private function formatFecha($valor): string
    {
        if (!$valor) {
            return '—';
        }
        try {
            if ($valor instanceof \DateTimeInterface) {
                return $valor->format('d/m/Y');
            }
            return Carbon::parse((string) $valor)->format('d/m/Y');
        } catch (\Throwable $e) {
            return '—';
        }
    }
}
