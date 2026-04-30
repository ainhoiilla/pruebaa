<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recibo;

class ExtractoController extends Controller
{
    /**
     * Muestra el formulario para subir un extracto bancario CAMT.053 / CAMT.054.
     */
    public function formulario()
    {
        return view('remesas.importar_extracto');
    }

    /**
     * Procesa el extracto subido, detecta cobros (CRDT) y devoluciones (DBIT + RtrInf),
     * y actualiza el estado de los recibos correspondientes.
     *
     * La conciliación se hace por EndToEndId, que se guarda en el recibo al generar el XML
     * de la remesa. Si un EndToEndId del extracto no encuentra recibo se ignora.
     */
    public function procesar(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xml,txt',
        ]);

        try {
            $contenido = file_get_contents($request->file('archivo')->getRealPath());

            // Los CAMT suelen venir con un xmlns que rompe SimpleXML; lo quitamos.
            $contenido = preg_replace('/\sxmlns="[^"]+"/', '', $contenido, 1);

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($contenido);
            if ($xml === false) {
                $errores = array_map(fn($e) => trim($e->message), libxml_get_errors());
                libxml_clear_errors();
                return back()->with('error', '✗ El XML no es válido: ' . implode(' · ', $errores));
            }

            // Detectamos tipo: CAMT.053 → Stmt, CAMT.054 → Ntfctn
            $entradas = $xml->xpath('//Ntry');
            if (empty($entradas)) {
                return back()->with('error', '✗ No se han encontrado entradas (Ntry) en el extracto. ¿Seguro que es un CAMT.053/054?');
            }

            $totalCobrados = 0;
            $totalDevueltos = 0;
            $noEncontrados = 0;
            $yaProcesados = 0;

            foreach ($entradas as $ntry) {
                $cdtDbt = (string) ($ntry->CdtDbtInd ?? '');   // CRDT (entrada/cobro) | DBIT (salida/devolución)
                $bookingDt = (string) ($ntry->BookgDt->Dt ?? $ntry->ValDt->Dt ?? '');

                // Puede haber varias TxDtls por Ntry (batch) o una suelta
                $transacciones = $ntry->xpath('.//TxDtls');
                if (empty($transacciones)) {
                    $transacciones = [$ntry]; // fallback
                }

                foreach ($transacciones as $tx) {
                    $e2e = (string) ($tx->Refs->EndToEndId ?? '');
                    if ($e2e === '') {
                        continue;
                    }

                    $recibo = Recibo::where('end_to_end_id', $e2e)->first();
                    if (!$recibo) {
                        $noEncontrados++;
                        continue;
                    }

                    // Motivo de devolución si existe
                    $motivo = (string) ($tx->RtrInf->Rsn->Cd ?? $ntry->NtryDtls->TxDtls->RtrInf->Rsn->Cd ?? '');

                    // Determinar estado nuevo:
                    // - CRDT sin RtrInf → cobrado
                    // - DBIT o con RtrInf → devuelto
                    $nuevoEstado = ($cdtDbt === 'CRDT' && $motivo === '')
                        ? 'cobrado'
                        : 'devuelto';

                    if ($recibo->estado === $nuevoEstado) {
                        $yaProcesados++;
                        continue;
                    }

                    $recibo->estado = $nuevoEstado;
                    $recibo->fecha_estado = $bookingDt ?: now()->format('Y-m-d');
                    if ($nuevoEstado === 'devuelto') {
                        $recibo->motivo_devolucion = $motivo ?: null;
                        $totalDevueltos++;
                    } else {
                        $recibo->motivo_devolucion = null;
                        $totalCobrados++;
                    }
                    $recibo->save();
                }
            }

            $resumen = "✓ Extracto procesado. Cobrados: {$totalCobrados} · Devueltos: {$totalDevueltos}";
            if ($yaProcesados > 0) {
                $resumen .= " · Ya conciliados: {$yaProcesados}";
            }
            if ($noEncontrados > 0) {
                $resumen .= " · Sin recibo asociado: {$noEncontrados}";
            }

            return redirect()->route('remesas.index')->with('success', $resumen);
        } catch (\Exception $e) {
            return back()->with('error', '✗ Error al procesar el extracto: ' . $e->getMessage());
        }
    }
}
