<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Remesas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
            padding: 40px 0;
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            padding: 40px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 36px;
            gap: 20px;
        }

        .header-title h1 {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 6px;
        }

        .header-title p {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 0;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .table-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
            --bs-table-color: #ffffff;
            --bs-table-bg: transparent;
            --bs-table-hover-color: #ffffff;
            --bs-table-hover-bg: rgba(99, 102, 241, 0.1);
            color: #ffffff !important;
        }

        .table thead th {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.1)) !important;
            text-transform: uppercase;
            font-size: 0.72rem;
            font-weight: 800;
            color: #a5b4fc !important;
            padding: 16px 20px;
            border: none;
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
            letter-spacing: 1px;
        }
        .table-sort {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            background: transparent;
            color: inherit;
            font: inherit;
            text-transform: inherit;
            letter-spacing: inherit;
            padding: 0;
        }
        .table-sort.align-start { justify-content: flex-start; }
        .table-sort.align-end { justify-content: flex-end; }
        .table-sort .sort-icon {
            font-size: 0.8rem;
            opacity: 0.55;
            transition: opacity 0.2s, transform 0.2s;
        }
        .table-sort.is-active .sort-icon {
            opacity: 1;
            transform: translateY(-1px);
        }
        .table-sort:hover .sort-icon { opacity: 0.9; }

        .table tbody td {
            padding: 16px 20px;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            vertical-align: middle;
            color: #ffffff !important;
        }

        .table tbody tr {
            transition: all 0.2s;
            cursor: pointer;
        }

        .table tbody tr.fila-remesa:hover {
            cursor: pointer;
        }

        .col-actions .btn-view,
        .col-actions form { cursor: default; }

        .table tbody tr:nth-child(odd) {
            background: rgba(30, 41, 59, 0.5) !important;
        }

        .table tbody tr:nth-child(even) {
            background: rgba(15, 23, 42, 0.4) !important;
        }

        .table tbody tr:hover {
            background: rgba(99, 102, 241, 0.15) !important;
            box-shadow: inset 3px 0 0 #6366f1;
        }

        .remesa-id {
            font-weight: 800;
            color: #ffffff !important;
            font-size: 0.95rem;
        }

        .remesa-date {
            color: #e0e7ff !important;
            font-size: 0.82rem;
        }

        .recibos-count {
            text-align: center;
            font-weight: 700;
            color: #ffffff !important;
        }

        .total-amount {
            text-align: center;
            font-weight: 800;
            color: #c7d2fe !important;
            font-size: 1.05rem;
        }

        .btn-download {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .btn-view {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: rgba(255, 255, 255, 0.06);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s;
            margin-right: 6px;
        }

        .btn-view:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            transform: translateY(-2px);
        }
        .pagination-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
            background: rgba(15, 23, 42, 0.6);
            flex-wrap: wrap;
        }
        .pagination-info {
            color: #94a3b8;
            font-size: 0.84rem;
        }
        .pagination-controls {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }
        .pagination-btn {
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.05);
            color: #cbd5e1;
            font-size: 0.82rem;
            font-weight: 700;
        }
        .pagination-btn:hover:not(:disabled) {
            background: rgba(99,102,241,0.16);
            color: white;
        }
        .pagination-btn.is-active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-color: transparent;
            color: white;
        }
        .pagination-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .status-stack {
            display: flex;
            flex-direction: column;
            gap: 4px;
            align-items: center;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            min-width: 110px;
            justify-content: center;
        }

        .status-pill .dot {
            width: 7px; height: 7px; border-radius: 50%;
        }

        .pill-cobrado  { background: rgba(34,197,94,0.12);  color:#4ade80; border:1px solid rgba(34,197,94,0.3); }
        .pill-cobrado .dot  { background:#22c55e; }
        .pill-pendiente{ background: rgba(234,179,8,0.12);  color:#facc15; border:1px solid rgba(234,179,8,0.3); }
        .pill-pendiente .dot{ background:#eab308; }
        .pill-devuelto { background: rgba(239,68,68,0.12);  color:#f87171; border:1px solid rgba(239,68,68,0.3); }
        .pill-devuelto .dot { background:#ef4444; }

        .empty-state {
            text-align: center;
            padding: 64px 20px;
        }

        .empty-state-icon {
            font-size: 3.5rem;
            color: #334155;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            color: #94a3b8;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .empty-state p { color: #475569; margin-bottom: 24px; }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
        }

        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .alert {
            border-radius: 14px;
            border: none;
            padding: 14px 20px;
            font-size: 0.9rem;
            font-weight: 500;
            animation: alertIn 0.4s ease-out;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.12), rgba(34, 197, 94, 0.06));
            color: #4ade80;
            border-left: 4px solid #22c55e;
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(239, 68, 68, 0.06));
            color: #f87171;
            border-left: 4px solid #ef4444;
        }

        @keyframes alertIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── KPIs ── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }
        .kpi-card {
            background: rgba(15,23,42,0.6);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-height: 92px;
        }
        .kpi-label {
            color: #94a3b8;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            display: flex; align-items: center; gap: 6px;
        }
        .kpi-value {
            color: #ffffff;
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .kpi-sub { color: #64748b; font-size: 0.75rem; }
        .kpi-card.accent-indigo { border-color: rgba(99,102,241,0.35); }
        .kpi-card.accent-green  { border-color: rgba(34,197,94,0.35); }
        .kpi-card.accent-yellow { border-color: rgba(234,179,8,0.35); }
        .kpi-card.accent-red    { border-color: rgba(239,68,68,0.35); }

        /* ── Tabs ── */
        .tabs-bar {
            display: inline-flex;
            background: rgba(15,23,42,0.6);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            padding: 4px;
            gap: 4px;
            margin-bottom: 18px;
        }
        .tab-btn {
            padding: 10px 18px;
            border-radius: 10px;
            background: transparent;
            color: #94a3b8;
            font-weight: 700;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
        }
        .tab-btn:hover { color: #e2e8f0; }
        .tab-btn.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            box-shadow: 0 4px 14px rgba(99,102,241,0.35);
        }
        .tab-btn .count {
            background: rgba(255,255,255,0.12);
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
        }
        .tab-btn.active .count { background: rgba(255,255,255,0.25); }

        @media (max-width: 768px) {
            .glass-card { padding: 20px; }
            .header-section { flex-direction: column; align-items: flex-start; }
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 1200px;">
        @include('partials.header')
        <div class="glass-card">
            <div class="header-section">
                <div class="header-title">
                    <h1>Historial de Remesas</h1>
                    <p>Consulta y descarga remesas generadas</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button type="button"
                            class="btn-back"
                            style="background: linear-gradient(135deg, #6366f1, #8b5cf6); border-color: transparent; color: white; cursor: pointer;"
                            data-bs-toggle="modal"
                            data-bs-target="#modalCrearRemesa">
                        <i class="bi bi-plus-circle-fill"></i> Crear remesa
                    </button>
                </div>
            </div>

            {{-- Buscador + filtro --}}
            <div class="d-flex gap-2 flex-wrap mb-3">
                <div style="position:relative; flex:1 1 260px;">
                    <i class="bi bi-search" style="position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#475569;"></i>
                    <input type="text" id="remesasSearch" placeholder="Buscar por nº de remesa o fecha..."
                           style="width:100%; padding:11px 14px 11px 44px; background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); border-radius:14px; color:#e2e8f0; font-size:0.9rem;">
                </div>
                <select id="remesasFilter"
                        style="min-width:200px; padding:11px 14px; background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); border-radius:14px; color:#e2e8f0; font-size:0.9rem;">
                    <option value="">Todos los estados</option>
                    <option value="pendiente">Pendientes</option>
                    <option value="presentada">Presentadas</option>
                    <option value="devuelto">Con devueltos</option>
                </select>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-auto mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-auto mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                </div>
            @endif

            @php
                $totalActivas     = $remesas->where('estado', '!=', 'presentada')->count();
                $totalPresentadas = $remesas->where('estado', 'presentada')->count();
                $totalCobrados    = $remesas->sum('recibos_cobrados_sum_importe');
                $totalPendientes  = $remesas->sum('recibos_pendientes_sum_importe');
                $totalDevueltos   = $remesas->sum('recibos_devueltos_sum_importe');
                $nCobrados        = $remesas->sum('recibos_cobrados_count');
                $nPendientes      = $remesas->sum('recibos_pendientes_count');
                $nDevueltos       = $remesas->sum('recibos_devueltos_count');
            @endphp

            

            {{-- Pestañas Activas / Historial --}}
            <div class="tabs-bar" role="tablist" aria-label="Vista de remesas">
                <button type="button" class="tab-btn active" data-tab="activas" role="tab" aria-selected="true">
                    <i class="bi bi-lightning-charge-fill"></i> Activas
                    <span class="count">{{ $totalActivas }}</span>
                </button>
                <button type="button" class="tab-btn" data-tab="historial" role="tab" aria-selected="false">
                    <i class="bi bi-archive-fill"></i> Historial
                    <span class="count">{{ $totalPresentadas }}</span>
                </button>
            </div>

            @if($remesas->count() > 0)
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table align-middle" id="tablaRemesas">
                            <thead>
                                <tr>
                                    <th><button type="button" class="table-sort align-start" data-sort-key="id">ID / Fecha <span class="sort-icon">↕</span></button></th>
                                    <th class="text-center"><button type="button" class="table-sort" data-sort-key="estado">Estado remesa <span class="sort-icon">↕</span></button></th>
                                    <th class="text-center"><button type="button" class="table-sort" data-sort-key="recibos">N.º Recibos <span class="sort-icon">↕</span></button></th>
                                    <th class="text-center"><button type="button" class="table-sort" data-sort-key="devueltos">Desglose <span class="sort-icon">↕</span></button></th>
                                    <th class="text-end"><button type="button" class="table-sort align-end" data-sort-key="cobradoPendiente">Cobrado / Pendiente <span class="sort-icon">↕</span></button></th>
                                    <th class="text-end"><button type="button" class="table-sort align-end" data-sort-key="total">Total <span class="sort-icon">↕</span></button></th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($remesas as $remesa)
                                <tr class="fila-remesa" data-estado="{{ $remesa->estado }}" data-devueltos="{{ $remesa->recibos_devueltos_count }}" data-href="{{ route('remesas.ver', $remesa->id) }}"
                                    data-sort-id="{{ $remesa->id }}"
                                    data-sort-estado="{{ $remesa->estado }}"
                                    data-sort-recibos="{{ $remesa->recibos_count }}"
                                    data-sort-devueltos="{{ $remesa->recibos_devueltos_count }}"
                                    data-sort-cobradopendiente="{{ ($remesa->recibos_cobrados_sum_importe ?? 0) + ($remesa->recibos_pendientes_sum_importe ?? 0) }}"
                                    data-sort-total="{{ $remesa->recibos_sum_importe ?? 0 }}">
                                    <td>
                                        <div class="remesa-id">{{ $remesa->nombre ?? 'Remesa #'.$remesa->id }}</div>
                                        <div class="remesa-date">
                                            <i class="bi bi-clock-history" style="opacity:0.6; margin-right:4px;"></i>
                                            Creada: {{ $remesa->created_at->format('d/m/Y H:i') }}
                                        </div>
                                        @php
                                            $fi = $remesa->fecha_inicio ? \Carbon\Carbon::parse($remesa->fecha_inicio)->format('d/m/Y') : null;
                                            $ff = $remesa->fecha_fin    ? \Carbon\Carbon::parse($remesa->fecha_fin)->format('d/m/Y')    : null;
                                        @endphp
                                        @if($fi || $ff)
                                            <div class="remesa-periodo" style="margin-top:4px; font-size:0.78rem; color:#a5b4fc;">
                                                <i class="bi bi-calendar-range" style="margin-right:4px;"></i>
                                                Periodo: {{ $fi ?? '—' }} → {{ $ff ?? '—' }}
                                            </div>
                                        @else
                                            <div class="remesa-periodo" style="margin-top:4px; font-size:0.78rem; color:#64748b;">
                                                <i class="bi bi-calendar-x" style="margin-right:4px;"></i>
                                                Sin periodo asignado
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center" data-search-skip>
                                        @if($remesa->estado === 'presentada')
                                            <span class="status-pill" style="background: rgba(99,102,241,0.15); color:#a5b4fc; border:1px solid rgba(99,102,241,0.35);" title="Remesa ya presentada">
                                                <i class="bi bi-lock-fill"></i> Presentada
                                            </span>
                                        @elseif($remesa->recibos_count > 0)
                                            <form method="POST" action="{{ route('remesas.presentar', $remesa->id) }}" class="d-inline"
                                                  onsubmit="return confirm('¿Marcar la remesa como presentada? Una vez presentada solo se podrá modificar el estado de los recibos.');">
                                                @csrf
                                                <button type="submit" class="status-pill pill-pendiente"
                                                        style="border:1px solid rgba(234,179,8,0.3); cursor:pointer;"
                                                        title="Clic para marcar como presentada">
                                                    <i class="bi bi-pencil-fill"></i> Pendiente
                                                </button>
                                            </form>
                                        @else
                                            <span class="status-pill pill-pendiente" title="Remesa vacía: añade recibos antes de presentar">
                                                <i class="bi bi-pencil-fill"></i> Pendiente
                                            </span>
                                        @endif
                                    </td>
                                    <td class="recibos-count">{{ $remesa->recibos_count }}</td>
                                    <td>
                                        <div class="status-stack">
                                            <span class="status-pill pill-cobrado" title="Cobrados">
                                                <span class="dot"></span> {{ $remesa->recibos_cobrados_count }} cobrados
                                            </span>
                                            <span class="status-pill pill-pendiente" title="Pendientes">
                                                <span class="dot"></span> {{ $remesa->recibos_pendientes_count }} pendientes
                                            </span>
                                            <span class="status-pill pill-devuelto" title="Devueltos">
                                                <span class="dot"></span> {{ $remesa->recibos_devueltos_count }} devueltos
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-end" data-search-skip>
                                        <div style="display:flex; flex-direction:column; gap:2px; align-items:flex-end;">
                                            <span style="color:#4ade80; font-weight:700; font-size:0.85rem;">
                                                <i class="bi bi-check2-circle"></i>
                                                {{ number_format($remesa->recibos_cobrados_sum_importe ?? 0, 2, ',', '.') }}€
                                            </span>
                                            <span style="color:#facc15; font-weight:700; font-size:0.85rem;">
                                                <i class="bi bi-hourglass-split"></i>
                                                {{ number_format($remesa->recibos_pendientes_sum_importe ?? 0, 2, ',', '.') }}€
                                            </span>
                                        </div>
                                    </td>
                                    <td class="total-amount">{{ number_format($remesa->recibos_sum_importe, 2, ',', '.') }}€</td>
                                    <td class="text-end col-actions" data-search-skip>
                                        @if($remesa->estado !== 'presentada' && $remesa->recibos_count > 0)
                                            <form method="POST" action="{{ route('remesas.presentar', $remesa->id) }}" class="d-inline"
                                                  onsubmit="return confirm('¿Marcar la remesa como presentada? Todos los recibos pasarán a cobrados.');">
                                                @csrf
                                                <button type="submit" class="btn-view" title="Presentar remesa" style="color:#86efac; border-color: rgba(34,197,94,0.4); background: rgba(34,197,94,0.1);">
                                                    <i class="bi bi-check2-square"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('remesas.descargar', $remesa->id) }}" class="btn-view" title="Descargar XML">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <form method="POST" action="{{ route('remesas.duplicar', $remesa->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-view" title="Duplicar remesa">
                                                <i class="bi bi-files"></i>
                                            </button>
                                        </form>
                                        @if($remesa->estado !== 'presentada')
                                            <form method="POST" action="{{ route('remesas.destroy.custom', $remesa->id) }}" class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar esta remesa y todos sus recibos?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-view" title="Eliminar" style="color:#f87171; border-color: rgba(239,68,68,0.3);">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div id="remesasPagination" class="pagination-bar"></div>
                </div>
                <div id="emptyTab" class="empty-state" style="display:none;">
                    <div class="empty-state-icon"><i class="bi bi-funnel"></i></div>
                    <h3>Sin resultados</h3>
                    <p>No hay remesas que coincidan con esta vista o filtro.</p>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <h3>No hay remesas</h3>
                    <p>Crea tu primera remesa desde el botón de arriba.</p>
                    <button type="button" class="btn-home" data-bs-toggle="modal" data-bs-target="#modalCrearRemesa">
                        <i class="bi bi-plus-circle"></i> Crear remesa
                    </button>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.alert-auto').forEach(function(alert) {
                setTimeout(function() {
                    alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(function() { alert.remove(); }, 500);
                }, 4000);
            });

            // Buscador + filtro + ordenación + paginación remesas
            const search = document.getElementById('remesasSearch');
            const filter = document.getElementById('remesasFilter');
            const remesasBody = document.querySelector('#tablaRemesas tbody');
            const remesasRows = Array.from(document.querySelectorAll('.fila-remesa'));
            const remesasPagination = document.getElementById('remesasPagination');
            const remesasSortButtons = document.querySelectorAll('#tablaRemesas [data-sort-key]');
            const remesasState = {
                currentPage: 1,
                perPage: 10,
                sortKey: null,
                sortDirection: 'desc',
            };

            function textoBuscable(row) {
                return Array.from(row.querySelectorAll('td'))
                    .filter(td => !td.hasAttribute('data-search-skip'))
                    .map(td => td.innerText)
                    .join(' ')
                    .toLowerCase();
            }

            function sortValue(row, key) {
                switch (key) {
                    case 'id':
                        return Number(row.dataset.sortId || 0);
                    case 'estado':
                        return row.dataset.sortEstado || '';
                    case 'recibos':
                        return Number(row.dataset.sortRecibos || 0);
                    case 'devueltos':
                        return Number(row.dataset.sortDevueltos || 0);
                    case 'cobradoPendiente':
                        return Number(row.dataset.sortCobradopendiente || 0);
                    case 'total':
                        return Number(row.dataset.sortTotal || 0);
                    default:
                        return textoBuscable(row);
                }
            }

            function compareRows(a, b, key, direction) {
                const aValue = sortValue(a, key);
                const bValue = sortValue(b, key);
                const factor = direction === 'desc' ? -1 : 1;

                if (typeof aValue === 'number' && typeof bValue === 'number') {
                    return (aValue - bValue) * factor;
                }

                return String(aValue).localeCompare(String(bValue), 'es', { numeric: true }) * factor;
            }

            function updateSortButtons() {
                remesasSortButtons.forEach(button => {
                    const active = button.dataset.sortKey === remesasState.sortKey;
                    button.classList.toggle('is-active', active);
                    button.querySelector('.sort-icon').textContent = active
                        ? (remesasState.sortDirection === 'desc' ? '↓' : '↑')
                        : '↕';
                });
            }

            function renderPagination(container, totalItems, state, onChange) {
                if (!container) return;

                const totalPages = Math.max(1, Math.ceil(totalItems / state.perPage));
                const currentPage = Math.min(state.currentPage, totalPages);
                state.currentPage = currentPage;

                if (totalItems === 0) {
                    container.innerHTML = '<div class="pagination-info">No hay resultados para paginar.</div>';
                    return;
                }

                const start = (currentPage - 1) * state.perPage + 1;
                const end = Math.min(start + state.perPage - 1, totalItems);
                const pages = [];
                const from = Math.max(1, currentPage - 2);
                const to = Math.min(totalPages, currentPage + 2);

                for (let page = from; page <= to; page++) {
                    pages.push(`
                        <button type="button" class="pagination-btn ${page === currentPage ? 'is-active' : ''}" data-page="${page}">
                            ${page}
                        </button>
                    `);
                }

                container.innerHTML = `
                    <div class="pagination-info">Mostrando ${start}-${end} de ${totalItems} registros</div>
                    <div class="pagination-controls">
                        <button type="button" class="pagination-btn" data-page="1" ${currentPage === 1 ? 'disabled' : ''}>«</button>
                        <button type="button" class="pagination-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>‹</button>
                        ${pages.join('')}
                        <button type="button" class="pagination-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>›</button>
                        <button type="button" class="pagination-btn" data-page="${totalPages}" ${currentPage === totalPages ? 'disabled' : ''}>»</button>
                    </div>
                `;

                container.querySelectorAll('[data-page]').forEach(button => {
                    button.addEventListener('click', function () {
                        const nextPage = Number(this.dataset.page);
                        if (!Number.isNaN(nextPage) && nextPage !== state.currentPage) {
                            state.currentPage = nextPage;
                            onChange();
                        }
                    });
                });
            }

            let currentTab = 'activas';
            function filtrar() {
                const q = (search?.value || '').toLowerCase().trim();
                const est = filter?.value || '';

                let filteredRows = remesasRows.filter(row => {
                    const txt = textoBuscable(row);
                    const matchTexto = !q || txt.includes(q);
                    let matchEstado = true;
                    if (est === 'devuelto') {
                        matchEstado = parseInt(row.dataset.devueltos || '0', 10) > 0;
                    } else if (est) {
                        matchEstado = row.dataset.estado === est;
                    }
                    const esPresentada = row.dataset.estado === 'presentada';
                    const matchTab = currentTab === 'activas' ? !esPresentada : esPresentada;
                    return matchTexto && matchEstado && matchTab;
                });

                if (remesasState.sortKey) {
                    filteredRows = filteredRows.sort((a, b) => compareRows(a, b, remesasState.sortKey, remesasState.sortDirection));
                }

                const totalItems = filteredRows.length;
                const totalPages = Math.max(1, Math.ceil(totalItems / remesasState.perPage));
                if (remesasState.currentPage > totalPages) {
                    remesasState.currentPage = totalPages;
                }

                const start = (remesasState.currentPage - 1) * remesasState.perPage;
                const pageRows = filteredRows.slice(start, start + remesasState.perPage);
                const hiddenRows = remesasRows.filter(row => !filteredRows.includes(row));

                [...filteredRows, ...hiddenRows].forEach(row => remesasBody.appendChild(row));
                remesasRows.forEach(row => { row.style.display = 'none'; });
                pageRows.forEach(row => { row.style.display = ''; });

                const emptyTab = document.getElementById('emptyTab');
                if (emptyTab) emptyTab.style.display = totalItems === 0 ? '' : 'none';

                updateSortButtons();
                renderPagination(remesasPagination, totalItems, remesasState, filtrar);
            }

            if (search) {
                search.addEventListener('input', function () {
                    remesasState.currentPage = 1;
                    filtrar();
                });
            }
            if (filter) {
                filter.addEventListener('change', function () {
                    remesasState.currentPage = 1;
                    filtrar();
                });
            }
            remesasSortButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const key = this.dataset.sortKey;
                    if (remesasState.sortKey === key) {
                        remesasState.sortDirection = remesasState.sortDirection === 'desc' ? 'asc' : 'desc';
                    } else {
                        remesasState.sortKey = key;
                        remesasState.sortDirection = 'desc';
                    }
                    remesasState.currentPage = 1;
                    filtrar();
                });
            });

            // Tabs
            const kpiGrid = document.getElementById('kpiGrid');
            function aplicarVisibilidadKpis() {
                if (!kpiGrid) return;
                kpiGrid.style.display = currentTab === 'historial' ? 'none' : '';
            }
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.tab-btn').forEach(b => {
                        b.classList.remove('active');
                        b.setAttribute('aria-selected', 'false');
                    });
                    this.classList.add('active');
                    this.setAttribute('aria-selected', 'true');
                    currentTab = this.dataset.tab;
                    aplicarVisibilidadKpis();
                    remesasState.currentPage = 1;
                    filtrar();
                });
            });
            aplicarVisibilidadKpis();
            filtrar();

            // Navegación al hacer click en la fila (excepto en botones/enlaces/formularios)
            document.querySelectorAll('.fila-remesa').forEach(row => {
                row.addEventListener('click', function (e) {
                    if (e.target.closest('a, button, form, input, select, label')) return;
                    const href = this.dataset.href;
                    if (href) window.location = href;
                });
            });
        });
    </script>

    {{-- Modal: Crear remesa --}}
    <div class="modal fade" id="modalCrearRemesa" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#1e293b; color:#e2e8f0; border:1px solid rgba(255,255,255,0.08); border-radius:16px;">
          <form method="POST" action="{{ route('remesas.crearVacia') }}">
            @csrf
            <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.08);">
              <h5 class="modal-title"><i class="bi bi-plus-circle-fill me-2"></i>Crear remesa</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label for="remesaNombre" class="form-label" style="color:#94a3b8; font-weight:600; font-size:0.8rem; text-transform:uppercase;">Nombre</label>
                <input type="text" class="form-control"
                       id="remesaNombre" name="nombre" maxlength="150"
                       value="Remesa {{ now()->format('d/m/Y') }}"
                       style="background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); color:#e2e8f0;">
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="remesaFechaInicio" class="form-label" style="color:#94a3b8; font-weight:600; font-size:0.8rem; text-transform:uppercase;">Periodo — inicio</label>
                  <input type="date" class="form-control" id="remesaFechaInicio" name="fecha_inicio"
                         value="{{ now()->startOfMonth()->format('Y-m-d') }}"
                         style="background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); color:#e2e8f0;">
                </div>
                <div class="col-md-6">
                  <label for="remesaFechaFin" class="form-label" style="color:#94a3b8; font-weight:600; font-size:0.8rem; text-transform:uppercase;">Periodo — fin</label>
                  <input type="date" class="form-control" id="remesaFechaFin" name="fecha_fin"
                         value="{{ now()->endOfMonth()->format('Y-m-d') }}"
                         style="background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); color:#e2e8f0;">
                </div>
              </div>
              <small style="color:#64748b;">El periodo se usa como referencia del mes/intervalo que va a cubrir la remesa.</small>
              <div class="mt-3">
                <label for="remesaFechaCobro" class="form-label" style="color:#94a3b8; font-weight:600; font-size:0.8rem; text-transform:uppercase;">Fecha de cobro (XML)</label>
                <input type="date" class="form-control" id="remesaFechaCobro" name="fecha_cobro"
                       value="{{ now()->startOfMonth()->format('Y-m-d') }}"
                       style="background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); color:#e2e8f0;">
                <small style="color:#64748b;">Fecha que aparecerá como ReqdColltnDt en el XML SEPA.</small>
              </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.08);">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn" style="background:linear-gradient(135deg,#6366f1,#8b5cf6); color:white; font-weight:700;">
                <i class="bi bi-check-lg me-1"></i> Crear
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
