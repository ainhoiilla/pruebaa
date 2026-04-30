<?php

namespace App\Http\Controllers;



use App\Models\Cliente;

use Illuminate\Http\Request;

class ClienteController extends Controller
{

    public function index()
    {
        $clientes = Cliente::orderBy('apellidos')->orderBy('nombre')->get();
        return view('clientes.index', [
            'clientes' => $clientes,
        ]);
    }

    // Edición inline JSON de un cliente
    // Campos aceptados: nombre, apellidos, dni, iban, referencia_mandato, fecha_firma_mandato
    public function updateInline(Request $request, Cliente $cliente)
    {
        $data = $request->only([
            'nombre', 'apellidos', 'dni', 'iban',
            'referencia_mandato', 'fecha_firma_mandato',
        ]);

        if (isset($data['dni'])) {
            $data['dni'] = trim(strtoupper($data['dni']));
        }
        if (isset($data['iban'])) {
            $data['iban'] = str_replace(' ', '', strtoupper($data['iban']));
        }
        if (isset($data['referencia_mandato'])) {
            $data['referencia_mandato'] = trim($data['referencia_mandato']);
            // Permitimos vaciar el mandato enviando una cadena vacía
            if ($data['referencia_mandato'] === '') {
                $data['referencia_mandato'] = null;
            }
        }
        if (isset($data['fecha_firma_mandato'])) {
            $data['fecha_firma_mandato'] = $this->parseFecha($data['fecha_firma_mandato']);
        }

        $validated = validator($data, [
            'nombre'              => 'sometimes|string|max:100',
            'apellidos'           => 'sometimes|string|max:100',
            'dni'                 => 'sometimes|nullable|string|min:9|max:9',
            'iban'                => 'sometimes|string|min:24|max:24',
            'referencia_mandato'  => 'sometimes|nullable|string|max:50',
            'fecha_firma_mandato' => 'sometimes|nullable|date',
        ])->validate();

        if (isset($validated['dni']) && $validated['dni']) {
            if (!$this->validarDNI($validated['dni'])) {
                return response()->json(['error' => 'El DNI/NIE no es válido.'], 422);
            }
            $exists = Cliente::where('dni', $validated['dni'])->where('id', '!=', $cliente->id)->exists();
            if ($exists) {
                return response()->json(['error' => 'Ya existe una persona con ese DNI.'], 422);
            }
        }
        if (isset($validated['iban']) && !$this->validarIBAN($validated['iban'])) {
            return response()->json(['error' => 'El IBAN no es válido.'], 422);
        }

        if (isset($validated['referencia_mandato']) && $validated['referencia_mandato'] !== null) {
            $exists = Cliente::where('referencia_mandato', $validated['referencia_mandato'])
                ->where('id', '!=', $cliente->id)->exists();
            if ($exists) {
                return response()->json(['error' => 'Ya existe una persona con esa referencia de mandato.'], 422);
            }
        }

        $cliente->update($validated);
        return response()->json(['success' => true]);
    }

    // GUARDAR UNA PERSONA EN LA BASE DE DATOS
    public function store(Request $request)
    {
        $request->merge([
            'dni' => trim(strtoupper($request->dni)),
            'iban' => str_replace(' ', '', strtoupper($request->iban)),
            'referencia_mandato'  => $request->referencia_mandato ? trim($request->referencia_mandato) : null,
            'fecha_firma_mandato' => $request->fecha_firma_mandato ?: null,
        ]);

        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni' => 'required|string|min:9|max:9|unique:clientes,dni',
            'iban' => 'required|string|min:24|max:24',
            'referencia_mandato'  => 'nullable|string|max:50|unique:clientes,referencia_mandato',
            'fecha_firma_mandato' => 'nullable|date',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.string' => 'Los apellidos deben ser un texto válido.',
            'apellidos.max' => 'Los apellidos no pueden tener más de 100 caracteres.',
            'dni.required' => 'El DNI es obligatorio.',
            'dni.string' => 'El DNI debe ser un texto válido.',
            'dni.min' => 'El DNI debe tener 9 caracteres.',
            'dni.max' => 'El DNI debe tener 9 caracteres.',
            'dni.unique' => 'Ya existe una persona con ese DNI.',
            'iban.required' => 'El IBAN es obligatorio.',
            'iban.string' => 'El IBAN debe ser un texto válido.',
            'iban.min' => 'El IBAN debe tener 24 caracteres.',
            'iban.max' => 'El IBAN debe tener 24 caracteres.',
            'referencia_mandato.unique' => 'Ya existe una persona con esa referencia de mandato.',
            'referencia_mandato.max'    => 'La referencia del mandato no puede superar 50 caracteres.',
            'fecha_firma_mandato.date'  => 'La fecha de firma del mandato no es válida.',
        ]);

        if (!$this->validarDNI($request->dni)) {
            return redirect()->back()->with('error', 'El DNI/NIE no es válido. Verifica el dígito de control.');
        }

        if (!$this->validarIBAN($request->iban)) {
            return redirect()->back()->with('error', 'El IBAN no es válido. Verifica el formato y los dígitos de control.');
        }

        try {
            Cliente::create([
                'nombre'              => $request->nombre,
                'apellidos'           => $request->apellidos,
                'dni'                 => $request->dni,
                'iban'                => $request->iban,
                'referencia_mandato'  => $request->referencia_mandato,
                'fecha_firma_mandato' => $this->parseFecha($request->fecha_firma_mandato),
            ]);

            return redirect()->back()->with('success', '✓ Persona creada correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', '✗ Error al guardar la persona: ' . $e->getMessage());
        }
    }

    // editar los datos del usuario
    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update($request->all());
        return back();
    }

    // eliminar los datos
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return back();
    }

    /**
     * Importación masiva de CLIENTES desde CSV.
     *
     * Columnas soportadas en la cabecera: nombre, apellidos, dni (opcional),
     * iban, referencia (referencia_mandato), fecha de firma (fecha_firma_mandato).
     *
     * Se acepta cualquier fila que tenga AL MENOS un identificador útil:
     *   - DNI, o
     *   - IBAN (fuentes tipo remesas SEPA que no traen DNI).
     *
     * Detección de duplicados por la mejor clave disponible:
     *   1) DNI
     *   2) referencia_mandato
     *   3) IBAN + apellidos (fallback)
     */
    public function importar(Request $request)
    {
        ini_set('auto_detect_line_endings', true);

        $request->validate([
            'csv_file' => 'required|file',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();

        $lines = file($path);
        if (!$lines) {
            return back()->with('error', 'No se pudo leer el archivo.');
        }

        $firstLine = $lines[0];
        $separator = (strpos($firstLine, ';') !== false) ? ';' : ',';

        $rows = array_map(function ($line) use ($separator) {
            return str_getcsv($line, $separator);
        }, $lines);

        $header = array_map(function ($h) {
            $clean = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $h);
            $clean = trim($clean, " \t\n\r\0\x0B'\"");
            return strtolower(trim($clean));
        }, $rows[0]);

        unset($rows[0]);

        $importados = 0;
        $duplicados = 0;
        $erroresSkipped = 0;

        foreach ($rows as $row) {
            if (empty($row) || count($row) < count($header)) {
                continue;
            }

            $data = array_combine($header, $row);

            // DNI (opcional): puede venir como 'dni' o 'documento'
            $dniRaw = $data['dni'] ?? $data['documento'] ?? null;
            $dni = $dniRaw ? str_replace([' ', '-', '.'], '', trim(strtoupper($dniRaw))) : null;

            // IBAN
            $iban = isset($data['iban']) ? str_replace([' ', '-'], '', strtoupper(trim($data['iban']))) : '';
            if ($iban && !$this->validarIBAN($iban)) {
                $erroresSkipped++;
                continue;
            }

            // Campos opcionales del mandato
            $referencia = trim($data['referencia'] ?? $data['referencia_mandato'] ?? '');
            $fechaFirma = $this->parseFecha($data['fecha de firma'] ?? $data['fecha_firma'] ?? $data['fecha_firma_mandato'] ?? null);

            $nombre    = trim($data['nombre'] ?? 'Sin nombre');
            $apellidos = trim($data['apellidos'] ?? '');

            // Necesitamos al menos DNI o IBAN para identificar a la persona.
            if (empty($dni) && empty($iban)) {
                $erroresSkipped++;
                continue;
            }

            // Buscar cliente existente con la mejor clave disponible.
            $clienteExistente = null;
            if ($dni) {
                $clienteExistente = Cliente::where('dni', $dni)->first();
            }
            if (!$clienteExistente && $referencia) {
                $clienteExistente = Cliente::where('referencia_mandato', $referencia)->first();
            }
            if (!$clienteExistente && $iban && $apellidos !== '') {
                $clienteExistente = Cliente::where('iban', $iban)
                    ->where('apellidos', $apellidos)
                    ->where('nombre', $nombre)
                    ->first();
            }

            if ($clienteExistente) {
                $cambios = [];
                if ($dni && $dni !== $clienteExistente->dni)                                          $cambios['dni'] = $dni;
                if ($iban && $iban !== $clienteExistente->iban)                                       $cambios['iban'] = $iban;
                if ($referencia && $referencia !== $clienteExistente->referencia_mandato)             $cambios['referencia_mandato'] = $referencia;
                if ($fechaFirma && $fechaFirma !== optional($clienteExistente->fecha_firma_mandato)?->format('Y-m-d')) $cambios['fecha_firma_mandato'] = $fechaFirma;
                if (!empty($cambios)) $clienteExistente->update($cambios);
                $duplicados++;
                continue;
            }

            Cliente::create([
                'nombre'              => $nombre,
                'apellidos'           => $apellidos,
                'dni'                 => $dni ?: null,
                'iban'                => $iban,
                'referencia_mandato'  => $referencia ?: null,
                'fecha_firma_mandato' => $fechaFirma,
            ]);

            $importados++;
        }

        $mensaje = "✓ Se han importado $importados clientes.";
        if ($duplicados > 0) {
            $mensaje .= " ($duplicados ya existían y se han actualizado/omitido)";
        }
        if ($erroresSkipped > 0) {
            $mensaje .= " ($erroresSkipped filas rechazadas por datos inválidos o sin DNI/IBAN)";
        }

        return redirect()->back()->with('success', $mensaje);
    }

    private function validarDNI($dni)
    {
        $dni = str_replace(' ', '', strtoupper($dni));

        // Validar formato: 8 dígitos + 1 letra (DNI) o letra + 7 dígitos + letra (NIE)
        if (!preg_match('/^[0-9]{8}[TRWAGMYFPDXBNJZSQVHLCKE]$|^[XYZ][0-9]{7}[TRWAGMYFPDXBNJZSQVHLCKE]$/', $dni)) {
            return false;
        }

        // Tabla de letras válidas para DNI
        $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';

        // Si es NIE, convertir a número
        if (preg_match('/^[XYZ]/', $dni)) {
            $numero = str_replace(['X', 'Y', 'Z'], ['0', '1', '2'], substr($dni, 0, 1)) . substr($dni, 1, 7);
        } else {
            $numero = substr($dni, 0, 8);
        }

        // Calcular la letra esperada
        $resto = $numero % 23;
        $letraEsperada = $letras[$resto];
        $letraReal = substr($dni, -1);

        return $letraEsperada === $letraReal;
    }

    private function validarIBAN($iban)
    {
        $iban = str_replace(' ', '', strtoupper($iban));
        if (strlen($iban) != 24)
            return false;

        // España es ES + 22 dígitos.
        // Convertimos letras a números: E=14, S=28
        $letras = [
            "A" => 10,
            "B" => 11,
            "C" => 12,
            "D" => 13,
            "E" => 14,
            "F" => 15,
            "G" => 16,
            "H" => 17,
            "I" => 18,
            "J" => 19,
            "K" => 20,
            "L" => 21,
            "M" => 22,
            "N" => 23,
            "O" => 24,
            "P" => 25,
            "Q" => 26,
            "R" => 27,
            "S" => 28,
            "T" => 29,
            "U" => 30,
            "V" => 31,
            "W" => 32,
            "X" => 33,
            "Y" => 34,
            "Z" => 35
        ];

        // Reordenar: mover los 4 primeros caracteres al final
        $invertido = substr($iban, 4) . substr($iban, 0, 4);

        $numerico = "";
        foreach (str_split($invertido) as $char) {
            $numerico .= is_numeric($char) ? $char : $letras[$char];
        }

        // Calcular módulo 97 usando bcmod para números grandes
        return bcmod($numerico, '97') === '1';
    }

    private function parseFecha($val): ?string
    {
        if (!$val || trim($val) === '') return null;
        try {
            return \Carbon\Carbon::parse(trim($val))->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
