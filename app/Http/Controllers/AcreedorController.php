<?php

namespace App\Http\Controllers;

use App\Models\Acreedor;
use Illuminate\Http\Request;

class AcreedorController extends Controller
{
    public function edit()
    {
        $acreedor = Acreedor::actual();
        return view('acreedor.edit', compact('acreedor'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nombre'           => 'required|string|max:140',
            'id_acreedor'      => 'required|string|max:35',
            'iban'             => 'required|string|max:34',
            'bic'              => 'nullable|string|max:11',
            'pais'             => 'required|string|size:2',
            'direccion_linea1' => 'nullable|string|max:140',
            'direccion_linea2' => 'nullable|string|max:140',
        ]);

        // Normalizar
        $data['iban'] = strtoupper(str_replace([' ', '-'], '', $data['iban']));
        $data['bic']  = $data['bic'] ? strtoupper(trim($data['bic'])) : null;
        $data['pais'] = strtoupper($data['pais']);
        $data['id_acreedor'] = strtoupper(str_replace(' ', '', $data['id_acreedor']));

        $acreedor = Acreedor::actual();
        $acreedor->update($data);

        return redirect()->route('acreedor.edit')
            ->with('success', '✓ Datos del acreedor actualizados.');
    }
}
