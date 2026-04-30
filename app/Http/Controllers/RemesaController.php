<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Remesa;
use App\Models\Recibo;
use App\Models\Cliente;
use App\Models\Acreedor;
use Illuminate\Support\Facades\DB;

class RemesaController extends Controller
{
    public function index()
    {
        // Obtenemos las remesas ordenadas por la más reciente
        $remesas = Remesa::withCount([
            'recibos',
            'recibos as recibos_cobrados_count' => function ($q) {
                $q->where('estado', 'cobrado');
            },
            'recibos as recibos_pendientes_count' => function ($q) {
                $q->where('estado', 'pendiente');
            },
            'recibos as recibos_devueltos_count' => function ($q) {
                $q->where('estado', 'devuelto');
            },
        ])
            ->withSum('recibos', 'importe')
            ->withSum([
                'recibos as recibos_cobrados_sum_importe' => function ($q) {
                    $q->where('estado', 'cobrado');
                }
            ], 'importe')
            ->withSum([
                'recibos as recibos_devueltos_sum_importe' => function ($q) {
                    $q->where('estado', 'devuelto');
                }
            ], 'importe')
            ->withSum([
                'recibos as recibos_pendientes_sum_importe' => function ($q) {
                    $q->where('estado', 'pendiente');
                }
            ], 'importe')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('remesas.index', compact('remesas'));
    }
    public function ver(Remesa $remesa)
    {
        $remesa->load('recibos.cliente');
        $clientes = Cliente::orderBy('nombre')->get();

        return view('remesas.ver', [
            'remesa' => $remesa,
            'clientes' => $clientes,
        ]);
    }

    /**
     * Crea una remesa vacía y redirige a su vista de detalle para ir
     * añadiendo recibos dentro. Acepta nombre y periodo (fecha_inicio /
     * fecha_fin) desde el modal que se abre al pulsar "Crear remesa".
     */
    public function crearVacia(Request $request)
    {
        $validated = $request->validate([
            'nombre'        => 'nullable|string|max:150',
            'fecha_inicio'  => 'nullable|date',
            'fecha_fin'     => 'nullable|date|after_or_equal:fecha_inicio',
            'fecha_cobro'   => 'nullable|date',
        ]);

        $nombre = $validated['nombre'] ?? ('Remesa ' . now()->format('d/m/Y'));

        $datos = [
            'fecha_creacion' => now(),
            'estado'         => 'pendiente',
        ];

        if (\Schema::hasColumn('remesas', 'nombre')) {
            $datos['nombre'] = $nombre;
        }
        if (\Schema::hasColumn('remesas', 'fecha_inicio')) {
            $datos['fecha_inicio'] = $validated['fecha_inicio'] ?? null;
        }
        if (\Schema::hasColumn('remesas', 'fecha_fin')) {
            $datos['fecha_fin'] = $validated['fecha_fin'] ?? null;
        }
        if (\Schema::hasColumn('remesas', 'fecha_cobro')) {
            $datos['fecha_cobro'] = $validated['fecha_cobro'] ?? null;
        }

        $remesa = Remesa::create($datos);

        return redirect()->route('remesas.ver', $remesa->id)
            ->with('success', "✓ Remesa creada. Añade recibos cuando quieras.");
    }

    /**
     * Actualiza los metadatos (nombre y periodo) de una remesa desde el
     * modal de edición dentro de la vista de detalle. No toca los recibos.
     */
    public function actualizarDatos(Request $request, Remesa $remesa)
    {
        if ($remesa->estado === 'presentada') {
            return back()->with('error', '✗ No se puede editar una remesa ya presentada.');
        }

        $validated = $request->validate([
            'nombre'        => 'nullable|string|max:150',
            'fecha_inicio'  => 'nullable|date',
            'fecha_fin'     => 'nullable|date|after_or_equal:fecha_inicio',
            'fecha_cobro'   => 'nullable|date',
        ]);

        if (\Schema::hasColumn('remesas', 'nombre')) {
            $remesa->nombre = $validated['nombre'] ?? $remesa->nombre;
        }
        if (\Schema::hasColumn('remesas', 'fecha_inicio')) {
            $remesa->fecha_inicio = $validated['fecha_inicio'] ?? null;
        }
        if (\Schema::hasColumn('remesas', 'fecha_fin')) {
            $remesa->fecha_fin = $validated['fecha_fin'] ?? null;
        }
        if (\Schema::hasColumn('remesas', 'fecha_cobro')) {
            $remesa->fecha_cobro = $validated['fecha_cobro'] ?? null;
        }
        $remesa->save();

        return back()->with('success', '✓ Datos de la remesa actualizados.');
    }

    /**
     * Duplica una remesa (incluyendo sus recibos) en estado pendiente.
     * Los recibos nuevos se crean con estado 'pendiente' y sin end_to_end_id.
     */
    public function duplicar(Remesa $remesa)
    {
        try {
            $nueva = DB::transaction(function () use ($remesa) {
                $nueva = Remesa::create([
                    'nombre'         => ($remesa->nombre ? $remesa->nombre . ' (copia)' : 'Remesa ' . now()->format('d/m/Y')),
                    'fecha_creacion' => now(),
                    'estado'         => 'pendiente',
                ]);

                foreach ($remesa->recibos as $r) {
                    Recibo::create([
                        'cliente_id' => $r->cliente_id,
                        'remesa_id'  => $nueva->id,
                        'importe'    => $r->importe,
                        'concepto'   => $r->concepto,
                        'fecha_cobro' => now(),
                        'estado'     => 'cobrado',
                    ]);
                }

                return $nueva;
            });

            return redirect()->route('remesas.ver', $nueva->id)
                ->with('success', "✓ Remesa #{$remesa->id} duplicada como #{$nueva->id}.");
        } catch (\Exception $e) {
            return back()->with('error', '✗ Error al duplicar: ' . $e->getMessage());
        }
    }

    /**
     * Finaliza y presenta la remesa: bloquea la edición y marca todos los
     * recibos como 'cobrado' con la fecha de cobro actual. Si más tarde el
     * banco devuelve alguno, se actualiza individualmente desde la vista.
     */
    public function presentar(Remesa $remesa)
    {
        if ($remesa->estado === 'presentada') {
            return back()->with('error', '✗ La remesa ya está presentada.');
        }
        if ($remesa->recibos()->count() === 0) {
            return back()->with('error', '✗ No puedes presentar una remesa vacía.');
        }

        DB::transaction(function () use ($remesa) {
            $remesa->recibos()->update([
                'estado' => 'cobrado',
                'fecha_cobro' => now(),
            ]);
            $remesa->estado = 'presentada';
            $remesa->save();
        });

        return back()->with('success', "✓ Remesa #{$remesa->id} finalizada. Todos los recibos quedan marcados como cobrados.");
    }

    /**
     * Elimina una remesa (solo si no está presentada).
     */
    public function destroyRemesa(Remesa $remesa)
    {
        if ($remesa->estado === 'presentada') {
            return back()->with('error', '✗ No se puede eliminar una remesa presentada.');
        }

        $remesa->recibos()->delete();
        $remesa->delete();

        return redirect()->route('remesas.index')->with('success', "✓ Remesa #{$remesa->id} eliminada.");
    }

    public function generarXml($remesaId)
    {
        $remesa = Remesa::with('recibos.cliente')->findOrFail($remesaId);
        $acreedor = Acreedor::actual();

        $ns = 'urn:iso:std:iso:20022:tech:xsd:pain.008.001.02';

        if ($remesa->recibos->isEmpty()) {
            throw new \Exception("Remesa sin recibos");
        }

        $nombreEmpresa = $this->sanitizeSepa($acreedor->nombre, 70);
        // ICS / Identificador del acreedor (formato ESxx + entidad + NIF).
        // Es lo que Cajamar/Genesis usa tanto en InitgPty como en CdtrSchmeId.
        $idAcreedor = strtoupper(preg_replace('/\s+/', '', $acreedor->id_acreedor));
        $ibanEmpresa = preg_replace('/\s+/', '', strtoupper($acreedor->iban));
        $bicEmpresa = $acreedor->bic ? strtoupper(preg_replace('/\s+/', '', $acreedor->bic)) : null;

        $now = now();
        $timestamp = $now->format('YmdHis');

        // MsgId estilo Genesis: PRE + YmdHis + 3 dígitos + ICS sin ES, max 35 chars.
        $icsSinEs = preg_replace('/^ES/', '', $idAcreedor);
        $rand3 = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
        $msgId = substr("PRE{$timestamp}{$rand3}{$icsSinEs}", 0, 35);

        // ───────────── Filtrar recibos sin IBAN ─────────────
        // El DNI del deudor NO es obligatorio en el SEPA pain.008 (solo se
        // exige el ICS del acreedor en CdtrSchmeId). Aceptamos cualquier
        // recibo cuyo cliente tenga IBAN válido.
        $recibosValidos = $remesa->recibos->filter(function ($recibo) {
            $cliente = $recibo->cliente;
            if (!$cliente) {
                return false;
            }
            return trim($cliente->iban ?? '') !== '';
        });

        if ($recibosValidos->isEmpty()) {
            throw new \Exception("Remesa sin recibos válidos (todos los clientes tienen IBAN vacío)");
        }

        // ───────────── Fecha de cobro para el XML ─────────────
        // Prioridad: fecha_cobro elegida en la remesa → día 1 del periodo → día 1 del mes actual.
        if (!empty($remesa->fecha_cobro)) {
            $fechaCobroPeriodo = \Carbon\Carbon::parse($remesa->fecha_cobro)->format('Y-m-d');
        } else {
            $periodoRef = $remesa->fecha_inicio ?? $remesa->fecha_fin ?? $now;
            try {
                $fechaCobroPeriodo = \Carbon\Carbon::parse($periodoRef)->startOfMonth()->format('Y-m-d');
            } catch (\Throwable $e) {
                $fechaCobroPeriodo = $now->copy()->startOfMonth()->format('Y-m-d');
            }
        }

        // ───────────── Agrupar recibos (todos comparten la misma fecha de cobro) ─────────────
        $grupos = $recibosValidos->groupBy(function ($recibo) use ($fechaCobroPeriodo) {
            return $fechaCobroPeriodo;
        })->sortKeys();

        $totalGeneral = number_format(
            $recibosValidos->sum(fn($r) => round($r->importe, 2)),
            2,
            '.',
            ''
        );
        $totalRecibos = $recibosValidos->count();

        $xml = new \SimpleXMLElement(
            '<?xml version="1.0" encoding="UTF-8"?><Document xmlns="' . $ns . '"></Document>'
        );

        $root = $xml->addChild('CstmrDrctDbtInitn', null, $ns);

        // ───────────── GRP HEADER ─────────────
        $grp = $root->addChild('GrpHdr', null, $ns);
        $grp->addChild('MsgId', $msgId, $ns);
        $grp->addChild('CreDtTm', $now->format('Y-m-d\TH:i:s'), $ns);
        $grp->addChild('NbOfTxs', (string) $totalRecibos, $ns);
        $grp->addChild('CtrlSum', $totalGeneral, $ns);

        $init = $grp->addChild('InitgPty', null, $ns);
        $init->addChild('Nm', $nombreEmpresa, $ns);

        // En Genesis InitgPty/Id/OrgId/Othr lleva SOLO el ICS (sin SchmeNm).
        $init->addChild('Id', null, $ns)
            ->addChild('OrgId', null, $ns)
            ->addChild('Othr', null, $ns)
            ->addChild('Id', $idAcreedor, $ns);

        // ───────────── Un PmtInf por cada fecha de cobro ─────────────
        $pmtInfSeq = 0;
        foreach ($grupos as $fechaCobro => $recibosGrupo) {
            $pmtInfSeq++;
            $pmtInfId = $idAcreedor . '-' . $timestamp . str_pad((string) $pmtInfSeq, 4, '0', STR_PAD_LEFT);

            $sumGrupo = number_format(
                $recibosGrupo->sum(fn($r) => round($r->importe, 2)),
                2,
                '.',
                ''
            );

            $pmtInf = $root->addChild('PmtInf', null, $ns);
            $pmtInf->addChild('PmtInfId', $pmtInfId, $ns);
            $pmtInf->addChild('PmtMtd', 'DD', $ns);
            $pmtInf->addChild('BtchBookg', 'true', $ns);
            $pmtInf->addChild('NbOfTxs', (string) $recibosGrupo->count(), $ns);
            $pmtInf->addChild('CtrlSum', $sumGrupo, $ns);

            $tp = $pmtInf->addChild('PmtTpInf', null, $ns);
            $tp->addChild('SvcLvl', null, $ns)->addChild('Cd', 'SEPA', $ns);
            $tp->addChild('LclInstrm', null, $ns)->addChild('Cd', 'CORE', $ns);
            $tp->addChild('SeqTp', 'RCUR', $ns);

            $pmtInf->addChild('ReqdColltnDt', $fechaCobro, $ns);

            $pmtInf->addChild('Cdtr', null, $ns)->addChild('Nm', $nombreEmpresa, $ns);

            // CdtrAcct: IBAN + Ccy EUR (Genesis incluye Ccy)
            $acct = $pmtInf->addChild('CdtrAcct', null, $ns);
            $acct->addChild('Id', null, $ns)->addChild('IBAN', $ibanEmpresa, $ns);
            $acct->addChild('Ccy', 'EUR', $ns);

            // CdtrAgt: BIC si está disponible, NOTPROVIDED en otro caso.
            $agt = $pmtInf->addChild('CdtrAgt', null, $ns)
                ->addChild('FinInstnId', null, $ns);
            if ($bicEmpresa) {
                $agt->addChild('BIC', $bicEmpresa, $ns);
            } else {
                $agt->addChild('Othr', null, $ns)->addChild('Id', 'NOTPROVIDED', $ns);
            }

            $pmtInf->addChild('ChrgBr', 'SLEV', $ns);

            // CdtrSchmeId con el ICS y SchmeNm/Prtry SEPA
            $cdtrSchmeId = $pmtInf->addChild('CdtrSchmeId', null, $ns)
                ->addChild('Id', null, $ns)
                ->addChild('PrvtId', null, $ns)
                ->addChild('Othr', null, $ns);
            $cdtrSchmeId->addChild('Id', $idAcreedor, $ns);
            $cdtrSchmeId->addChild('SchmeNm', null, $ns)->addChild('Prtry', 'SEPA', $ns);

            // ───────────── Recibos del grupo ─────────────
            $txSeq = 0;
            foreach ($recibosGrupo as $recibo) {
                $txSeq++;
                $cliente = $recibo->cliente;

                if (!$cliente) {
                    continue; // Recibo sin cliente, ya filtrado arriba
                }

                $iban = preg_replace('/\s+/', '', strtoupper($cliente->iban ?? ''));

                // Saltar clientes sin IBAN (red de seguridad). El DNI ya no
                // es requisito para construir el DrctDbtTxInf.
                if (!$iban) {
                    $txSeq--; // Revertir el incremento
                    continue;
                }

                $importe = number_format(round($recibo->importe, 2), 2, '.', '');

                // Mandato: referencia_mandato del cliente, o fallback a M{id}.
                $mandato = $cliente->referencia_mandato ?: ('M' . $cliente->id);
                $mandato = trim($mandato);

                // Fecha de firma del mandato real o created_at como fallback.
                $fechaFirma = $cliente->fecha_firma_mandato
                    ? $cliente->fecha_firma_mandato->format('Y-m-d')
                    : (optional($cliente->created_at)?->format('Y-m-d') ?? $now->format('Y-m-d'));

                $tx = $pmtInf->addChild('DrctDbtTxInf', null, $ns);

                $pmtId = $tx->addChild('PmtId', null, $ns);
                $pmtId->addChild(
                    'InstrId',
                    $timestamp . '-' . str_pad((string) $txSeq, 4, '0', STR_PAD_LEFT),
                    $ns
                );
                $endToEnd = $recibo->end_to_end_id
                    ?: ($timestamp . str_pad((string) $txSeq, 4, '0', STR_PAD_LEFT));
                $pmtId->addChild('EndToEndId', $endToEnd, $ns);

                $amt = $tx->addChild('InstdAmt', $importe, $ns);
                $amt->addAttribute('Ccy', 'EUR');

                $mndt = $tx->addChild('DrctDbtTx', null, $ns)
                    ->addChild('MndtRltdInf', null, $ns);
                $mndt->addChild('MndtId', $mandato, $ns);
                $mndt->addChild('DtOfSgntr', $fechaFirma, $ns);
                $mndt->addChild('AmdmntInd', 'false', $ns);

                // DbtrAgt: NOTPROVIDED (no manejamos BIC del deudor)
                $tx->addChild('DbtrAgt', null, $ns)
                    ->addChild('FinInstnId', null, $ns)
                    ->addChild('Othr', null, $ns)
                    ->addChild('Id', 'NOTPROVIDED', $ns);

                // Dbtr: solo Nm (Genesis no incluye PstlAdr)
                $dbtr = $tx->addChild('Dbtr', null, $ns);
                $dbtr->addChild(
                    'Nm',
                    $this->sanitizeSepa(trim(($cliente->nombre ?? '') . ' ' . ($cliente->apellidos ?? '')), 70),
                    $ns
                );

                // DbtrAcct: solo IBAN, sin Ccy
                $tx->addChild('DbtrAcct', null, $ns)
                    ->addChild('Id', null, $ns)
                    ->addChild('IBAN', $iban, $ns);

                // RmtInf: concepto completo (base + periodo remesa + nombre cliente)
                $conceptoFinal = $recibo->conceptoCompleto($remesa);
                if ($conceptoFinal !== '') {
                    $tx->addChild('RmtInf', null, $ns)
                        ->addChild('Ustrd', $this->sanitizeSepa($conceptoFinal, 140), $ns);
                }
            }
        }

        // ───────────── OUTPUT ─────────────
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($xml->asXML());

        if (ob_get_level()) {
            ob_end_clean();
        }

        return response($dom->saveXML())
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="remesa_' . $remesa->id . '.xml"');
    }

    /**
     * Limpia un string para que sea compatible con el juego de caracteres
     * SEPA (solo latinos básicos, sin acentos ni símbolos raros).
     */
    private function sanitizeSepa(?string $text, int $maxLen = 140): string
    {
        if ($text === null)
            return '';
        $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($t === false)
            $t = $text;
        // Caracteres permitidos por el estándar SEPA EPC
        $t = preg_replace('/[^A-Za-z0-9\/\-\?:\(\)\.,\'\+ ]/', ' ', $t);
        $t = preg_replace('/\s+/', ' ', $t);
        $t = trim($t);
        if (mb_strlen($t) > $maxLen) {
            $t = mb_substr($t, 0, $maxLen);
        }
        return $t;
    }
}
