<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recibo;
use App\Models\Cliente;
use App\Models\Remesa;

class ReciboController extends Controller
{

    public function estado(Recibo $recibo, $estado)
    {
        $estadosPermitidos = ['pendiente', 'cobrado', 'devuelto'];
        if (!in_array($estado, $estadosPermitidos, true)) {
            return back()->with('error', '✗ Estado no válido.');
        }
        $recibo->update(['estado' => $estado]);
        return back();
    }

    /**
     * Actualiza el estado de un recibo desde un formulario (PATCH).
     * Pensado para la edición inline en la vista de la remesa.
     */
    public function actualizarEstado(Request $request, Recibo $recibo)
    {
        $data = $request->validate([
            'estado' => 'required|in:pendiente,cobrado,devuelto',
        ]);

        $recibo->update(['estado' => $data['estado']]);

        return back()->with('success', "✓ Estado del recibo #{$recibo->id} actualizado a {$data['estado']}.");
    }

    /**
     * "Volver a solicitar" un recibo no cobrado: clona el recibo como uno nuevo
     * pendiente sin remesa, de forma que entre en la próxima remesa que se genere.
     */
    public function volverASolicitar(Recibo $recibo)
    {
        if ($recibo->estado === 'cobrado') {
            return back()->with('error', '✗ El recibo ya está cobrado, no se puede volver a solicitar.');
        }

        // Evita duplicar si ya existe un recibo pendiente sin remesa para el mismo cliente e importe
        $yaExiste = Recibo::where('cliente_id', $recibo->cliente_id)
            ->where('importe', $recibo->importe)
            ->whereNull('remesa_id')
            ->where('estado', 'pendiente')
            ->exists();

        if ($yaExiste) {
            return back()->with('error', '✗ Ya hay un recibo pendiente para este cliente esperando a la próxima remesa.');
        }

        Recibo::create([
            'cliente_id' => $recibo->cliente_id,
            'remesa_id'  => null,
            'importe'    => $recibo->importe,
            'concepto'   => $recibo->concepto,
            'fecha_cobro'=> now(),
            'estado'     => 'pendiente',
        ]);

        return back()->with('success', "✓ Recibo #{$recibo->id} añadido de nuevo como pendiente. Se incluirá en la próxima remesa que generes.");
    }

    /**
     * Alta de un recibo dentro de una remesa concreta.
     * Formulario completo: nombre, apellidos, dni, iban, importe.
     * Si el DNI ya existe se reutiliza el cliente; si no, se crea.
     * No permitido si la remesa ya está presentada.
     */
    public function storeEnRemesa(Request $request, Remesa $remesa)
    {
        if ($remesa->estado === 'presentada') {
            return back()->with('error', '✗ La remesa ya está presentada, no puedes añadir recibos.');
        }

        $request->merge([
            'dni'  => trim(strtoupper((string) $request->dni)),
            'iban' => str_replace(' ', '', strtoupper((string) $request->iban)),
        ]);

        $request->validate([
            'nombre'    => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni'       => 'nullable|string|max:20',
            'iban'      => 'nullable|string|max:24',
            'importe'   => 'required|numeric|min:0.01',
            'concepto'  => 'nullable|string|max:255',
        ]);

        $dni = trim($request->dni);
        $iban = trim($request->iban);

        if ($dni !== '' && !$this->validarDNI($dni)) {
            return back()->with('error', 'El DNI/NIE no es válido.');
        }
        if ($iban !== '' && !$this->validarIBAN($iban)) {
            return back()->with('error', 'El IBAN no es válido.');
        }

        try {
            if ($dni !== '') {
                $cliente = Cliente::firstOrCreate(
                    ['dni' => $dni],
                    ['nombre' => $request->nombre, 'apellidos' => $request->apellidos, 'iban' => $iban]
                );
            } else {
                $cliente = Cliente::where('nombre', $request->nombre)
                    ->where('apellidos', $request->apellidos)
                    ->first();
                if (!$cliente) {
                    $cliente = Cliente::create([
                        'nombre' => $request->nombre,
                        'apellidos' => $request->apellidos,
                        'dni' => null,
                        'iban' => $iban,
                    ]);
                }
            }

            // Actualizar IBAN si el cliente lo tenía vacío
            if ($iban && (!$cliente->iban || $cliente->iban === '')) {
                $cliente->update(['iban' => $iban]);
            }

            Recibo::create([
                'cliente_id'  => $cliente->id,
                'remesa_id'   => $remesa->id,
                'importe'     => $request->importe,
                'concepto'    => $request->concepto,
                'fecha_cobro' => now(),
                'estado'      => 'cobrado',
            ]);

            return back()->with('success', "✓ Recibo añadido a la remesa #{$remesa->id}.");
        } catch (\Exception $e) {
            return back()->with('error', '✗ Error al añadir el recibo: ' . $e->getMessage());
        }
    }

    /**
     * Edición inline de un recibo dentro de la vista de la remesa.
     * Campos permitidos: nombre / apellidos / dni / iban del cliente, importe del recibo.
     * Solo si la remesa no está presentada (salvo 'estado', que tiene su propia ruta).
     */
    public function updateEnRemesa(Request $request, Recibo $recibo)
    {
        $remesa = $recibo->remesa;
        if ($remesa && $remesa->estado === 'presentada') {
            return response()->json(['error' => 'La remesa está presentada, solo puedes cambiar el estado.'], 403);
        }

        $request->validate([
            'nombre'    => 'sometimes|string|max:100',
            'apellidos' => 'sometimes|string|max:100',
            'dni'       => 'sometimes|string|max:20',
            'iban'      => 'sometimes|string|min:24|max:24',
            'importe'   => 'sometimes|numeric|min:0',
            'concepto'  => 'sometimes|nullable|string|max:255',
        ]);

        try {
            if ($request->has('importe')) {
                $recibo->update(['importe' => $request->importe]);
            }

            if ($request->has('concepto')) {
                $concepto = trim((string) $request->input('concepto'));

                // Sanitiza por si llega "sucio" (rangos de fechas y nombre del
                // cliente que se pudieran haber pegado). Al componer el concepto
                // completo, tanto en la tabla como en el XML, el periodo y el
                // nombre se añaden automáticamente; no deben quedar en la base.
                if ($concepto !== '') {
                    // Quitar rangos de fechas (dd/mm/yyyy-dd/mm/yyyy)
                    $concepto = preg_replace(
                        '#\s*\(\s*\d{1,2}/\d{1,2}/\d{2,4}\s*-\s*\d{1,2}/\d{1,2}/\d{2,4}\s*\)\s*#u',
                        ' ',
                        $concepto
                    );

                    // Quitar repeticiones del nombre del cliente
                    if ($recibo->cliente) {
                        $nombre    = trim((string) ($recibo->cliente->nombre ?? ''));
                        $apellidos = trim((string) ($recibo->cliente->apellidos ?? ''));
                        $completo  = trim($nombre . ' ' . $apellidos);

                        foreach (array_filter([$completo, $apellidos, $nombre]) as $c) {
                            $concepto = preg_replace(
                                '/\s*' . preg_quote($c, '/') . '\s*/iu',
                                ' ',
                                $concepto
                            );
                        }
                    }

                    $concepto = trim(preg_replace('/\s+/u', ' ', $concepto));
                }

                $recibo->update(['concepto' => $concepto !== '' ? $concepto : null]);
            }

            $datosCliente = $request->only(['nombre', 'apellidos', 'dni', 'iban']);
            if (!empty($datosCliente) && $recibo->cliente) {
                if (isset($datosCliente['dni'])) {
                    $datosCliente['dni'] = trim(strtoupper($datosCliente['dni']));
                    if (!$this->validarDNI($datosCliente['dni'])) {
                        return response()->json(['error' => 'El DNI/NIE no es válido.'], 422);
                    }
                    $existe = Cliente::where('dni', $datosCliente['dni'])
                        ->where('id', '!=', $recibo->cliente_id)
                        ->first();
                    if ($existe) {
                        return response()->json(['error' => 'Ya existe una persona con ese DNI.'], 422);
                    }
                }
                if (isset($datosCliente['iban'])) {
                    $datosCliente['iban'] = str_replace(' ', '', strtoupper($datosCliente['iban']));
                    if (!$this->validarIBAN($datosCliente['iban'])) {
                        return response()->json(['error' => 'El IBAN no es válido.'], 422);
                    }
                }
                $recibo->cliente->update($datosCliente);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Elimina un recibo (solo si su remesa no está presentada).
     */
    public function destroyEnRemesa(Recibo $recibo)
    {
        if ($recibo->remesa && $recibo->remesa->estado === 'presentada') {
            return back()->with('error', '✗ No puedes eliminar recibos de una remesa presentada.');
        }

        $recibo->delete();
        return back()->with('success', '✓ Recibo eliminado.');
    }

    /**
     * Importar recibos desde CSV dentro de una remesa concreta.
     * Columnas esperadas: nombre, apellidos, dni, iban, cuantia.
     * Reutiliza cliente por DNI si ya existe.
     */
    public function importarEnRemesa(Request $request, Remesa $remesa)
    {
        if ($remesa->estado === 'presentada') {
            return back()->with('error', '✗ La remesa está presentada, no puedes importar.');
        }

        $request->validate(['csv_file' => 'required|file']);

        $path = $request->file('csv_file')->getRealPath();
        $lines = file($path);
        if (!$lines) {
            return back()->with('error', '✗ No se pudo leer el archivo.');
        }

        $separator = (strpos($lines[0], ';') !== false) ? ';' : ',';
        $rows = array_map(fn($l) => str_getcsv($l, $separator), $lines);
        $header = array_map(fn($h) => strtolower(trim(trim(preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $h), " \t\n\r\0\x0B'\""))), $rows[0]);
        unset($rows[0]);

        $importados = 0; $saltados = 0;$saltadosiban=0;$saltadosdni=0;
        foreach ($rows as $row) {
            if (empty($row) || count($row) < count($header)) { continue; }
            $data = @array_combine($header, $row);
            if (!$data) { $saltados++; continue; }

            // DNI: puede venir como 'dni' o 'documento'
            $dniRaw = $data['dni'] ?? $data['documento'] ?? '';
            $dni = str_replace([' ', '-', '.'], '', trim(strtoupper($dniRaw)));
            $iban = isset($data['iban']) ? str_replace([' ', '-'], '', strtoupper(trim($data['iban']))) : '';
            $importe = (float) str_replace(',', '.', $data['cuantia'] ?? $data['importe'] ?? 0);
            $concepto = trim($data['concepto'] ?? $data['tarifa'] ?? '');

            // Datos del mandato SEPA (opcionales, útiles al importar desde XML)
            $referencia = trim($data['referencia'] ?? $data['referencia_mandato'] ?? '');
            $fechaFirmaRaw = $data['fecha de firma'] ?? $data['fecha_firma'] ?? $data['fecha_firma_mandato'] ?? null;
            $fechaFirma = null;
            if ($fechaFirmaRaw) {
                try {
                    $fechaFirma = \Carbon\Carbon::parse(trim($fechaFirmaRaw))->format('Y-m-d');
                } catch (\Throwable $e) {
                    $fechaFirma = null;
                }
            }


            if ($importe <= 0) { $saltados++; continue; }
            if ($iban !== '' && !$this->validarIBAN($iban)) { $saltados++; continue; }

            // Buscar cliente con la mejor clave disponible:
            //   1) DNI
            //   2) referencia_mandato (la del SEPA si viene en el CSV)
            //   3) nombre + apellidos
            $nombre = trim($data['nombre'] ?? 'Sin nombre');
            $apellidos = trim($data['apellidos'] ?? '');

            $cliente = null;
            if ($dni !== '') {
                $cliente = Cliente::where('dni', $dni)->first();
            }
            if (!$cliente && $referencia !== '') {
                $cliente = Cliente::where('referencia_mandato', $referencia)->first();
            }
            if (!$cliente) {
                $cliente = Cliente::where('nombre', $nombre)
                    ->where('apellidos', $apellidos)
                    ->first();
            }

            if (!$cliente) {
                $cliente = Cliente::create([
                    'nombre'              => $nombre,
                    'apellidos'           => $apellidos,
                    'dni'                 => $dni !== '' ? $dni : null,
                    'iban'                => $iban,
                    'referencia_mandato'  => $referencia !== '' ? $referencia : null,
                    'fecha_firma_mandato' => $fechaFirma,
                ]);
            } else {
                // Completar campos vacíos sin pisar los que ya tiene el cliente.
                $cambios = [];
                if ($iban && (!$cliente->iban || $cliente->iban === '')) {
                    $cambios['iban'] = $iban;
                }
                if ($referencia !== '' && !$cliente->referencia_mandato) {
                    $cambios['referencia_mandato'] = $referencia;
                }
                if ($fechaFirma && !$cliente->fecha_firma_mandato) {
                    $cambios['fecha_firma_mandato'] = $fechaFirma;
                }
                if ($dni !== '' && !$cliente->dni) {
                    $cambios['dni'] = $dni;
                }
                if (!empty($cambios)) {
                    $cliente->update($cambios);
                }
            }

            Recibo::create([
                'cliente_id'  => $cliente->id,
                'remesa_id'   => $remesa->id,
                'importe'     => $importe,
                'concepto'    => $concepto ?: null,
                'fecha_cobro' => now(),
                'estado'      => 'cobrado',
            ]);
            $importados++;
        }

        $msg = "✓ Importados {$importados} recibos en la remesa #{$remesa->id}.";
        if ($saltados > 0) { $msg .= " ({$saltados} rechazados)";  $msg .= " ({$saltadosdni} rechazados por dni)";  $msg .= " ({$saltadosiban} rechazados por iban)";}
        return back()->with('success', $msg);
    }

    private function validarDNI($dni)
    {
        $dni = str_replace(' ', '', strtoupper($dni));
        if (!preg_match('/^[0-9]{8}[TRWAGMYFPDXBNJZSQVHLCKE]$|^[XYZ][0-9]{7}[TRWAGMYFPDXBNJZSQVHLCKE]$/', $dni)) {
            return false;
        }
        $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
        if (preg_match('/^[XYZ]/', $dni)) {
            $numero = str_replace(['X', 'Y', 'Z'], ['0', '1', '2'], substr($dni, 0, 1)) . substr($dni, 1, 7);
        } else {
            $numero = substr($dni, 0, 8);
        }
        return $letras[$numero % 23] === substr($dni, -1);
    }

    private function validarIBAN($iban)
    {
        $iban = str_replace(' ', '', strtoupper($iban));
        if (strlen($iban) != 24) return false;
        $letras = ["A"=>10,"B"=>11,"C"=>12,"D"=>13,"E"=>14,"F"=>15,"G"=>16,"H"=>17,"I"=>18,"J"=>19,"K"=>20,"L"=>21,"M"=>22,"N"=>23,"O"=>24,"P"=>25,"Q"=>26,"R"=>27,"S"=>28,"T"=>29,"U"=>30,"V"=>31,"W"=>32,"X"=>33,"Y"=>34,"Z"=>35];
        $invertido = substr($iban, 4) . substr($iban, 0, 4);
        $numerico = "";
        foreach (str_split($invertido) as $char) {
            $numerico .= is_numeric($char) ? $char : $letras[$char];
        }
        return bcmod($numerico, '97') === '1';
    }
}