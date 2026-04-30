<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $remesa->nombre ?? 'Remesa #'.$remesa->id }}</title>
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
            padding: 32px 0;
        }

        .header-section {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 28px; gap: 20px; flex-wrap: wrap;
        }
        .header-title h1 {
            font-size: 2.2rem; font-weight: 800; letter-spacing: -1px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe, #a5b4fc);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            margin-bottom: 6px;
        }
        .header-title p { color: #64748b; font-size: 0.95rem; margin-bottom: 0; }

        .estado-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 12px; border-radius: 999px;
            font-size: 0.72rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px;
            margin-left: 10px;
        }
        .estado-badge.pendiente  { background: rgba(234,179,8,0.12);  color:#facc15; border:1px solid rgba(234,179,8,0.3); }
        .estado-badge.presentada { background: rgba(99,102,241,0.15); color:#a5b4fc; border:1px solid rgba(99,102,241,0.35); }

        .btn-top {
            padding: 10px 18px; border-radius: 12px;
            font-size: 0.85rem; font-weight: 600;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            color: #cbd5e1; text-decoration: none;
            transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 8px;
            cursor: pointer;
        }
        .btn-top:hover { background: rgba(255,255,255,0.1); color: white; }
        .btn-top.primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white; border: none;
        }
        .btn-top.primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,0.4); color:white; }
        .btn-top.danger {
            background: rgba(239,68,68,0.08);
            border-color: rgba(239,68,68,0.3);
            color:#f87171;
        }
        .btn-top.danger:hover { background: rgba(239,68,68,0.18); color:#fca5a5; }

        .glass-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 24px;
            transition: border-color 0.3s;
        }
        .glass-card:hover { border-color: rgba(99, 102, 241, 0.2); }
        .glass-card h2 {
            font-size: 1rem;
            font-weight: 700;
            color: #a5b4fc;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .glass-card h2 .step-num {
            width: 28px; height: 28px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 8px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.75rem; color: white; font-weight: 800;
        }

        .form-label, .glass-card label {
            color: #94a3b8; font-weight: 600; font-size: 0.8rem;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 6px; display: block;
        }
        .form-control, .form-select {
            background: rgba(15, 23, 42, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 0.9rem;
            color: #e2e8f0;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
            color: white;
        }
        .form-control::placeholder { color: #475569; }
        .form-select option { background: #1e293b; color: #e2e8f0; }
        .btn-save {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none; border-radius: 12px;
            color: white; font-weight: 700;
            padding: 11px 24px; font-size: 0.9rem;
            transition: all 0.3s;
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,0.4); color: white; }

        /* Barra de acciones de la remesa */
        .actions-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding: 18px 22px;
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 18px;
            backdrop-filter: blur(12px);
        }
        .actions-bar-hint {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #94a3b8;
            font-size: 0.85rem;
            max-width: 380px;
            line-height: 1.4;
        }
        .actions-bar-hint i {
            color: #a5b4fc;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .actions-bar-btns {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .actions-bar-btns > form { margin: 0; }
        @media (max-width: 768px) {
            .actions-bar { flex-direction: column; align-items: stretch; }
            .actions-bar-hint { max-width: none; }
            .actions-bar-btns { justify-content: flex-start; }
        }

        /* Header de la tabla de recibos con CTA destacado */
        .recibos-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .btn-add-recibo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            font-size: 0.9rem;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 0.2px;
        }
        .btn-add-recibo:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(99, 102, 241, 0.4);
            color: white;
        }
        .btn-add-recibo i { font-size: 1.05rem; }

        /* Backdrop del modal */
        .modal-backdrop.show { opacity: 0.7; background: #020617; }

        /* Modal glass — coherente con el resto del panel */
        .modal-glass {
            background: linear-gradient(180deg, rgba(30, 41, 59, 0.92), rgba(15, 23, 42, 0.96));
            backdrop-filter: blur(24px);
            border: 1px solid rgba(99, 102, 241, 0.18);
            border-radius: 24px;
            color: #e2e8f0;
            box-shadow:
                0 30px 80px rgba(2, 6, 23, 0.6),
                0 0 0 1px rgba(255, 255, 255, 0.04) inset;
            overflow: hidden;
        }
        .modal-glass .modal-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            padding: 22px 26px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(139, 92, 246, 0.06));
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .modal-title-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .modal-icon-circle {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.35);
            flex-shrink: 0;
        }
        .modal-glass .modal-title {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            line-height: 1.2;
        }
        .modal-subtitle {
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 600;
            margin-top: 2px;
        }
        .modal-close-btn {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.04);
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        .modal-close-btn:hover {
            background: rgba(239, 68, 68, 0.15);
            border-color: rgba(239, 68, 68, 0.4);
            color: #fca5a5;
            transform: rotate(90deg);
        }

        .modal-glass .modal-body {
            padding: 26px;
            max-height: calc(100vh - 220px);
        }
        .modal-glass .modal-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding: 18px 26px;
            background: rgba(15, 23, 42, 0.5);
            gap: 10px;
        }

        .modal-section-title {
            color: #a5b4fc;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }
        .modal-section-title i { font-size: 0.9rem; color: #818cf8; }

        .modal-glass label {
            color: #94a3b8;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
        }
        .modal-glass .form-control {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            border-radius: 12px;
            padding: 11px 14px;
            transition: all 0.2s;
        }
        .modal-glass .form-control::placeholder { color: #475569; }
        .modal-glass .form-control:focus {
            background: rgba(15, 23, 42, 0.9);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
            color: #fff;
        }

        /* Client picker dentro del modal */
        .modal-glass .client-picker {
            padding: 0;
            background: transparent;
            border: none;
        }
        .modal-glass .client-picker-copy span {
            color: #64748b;
            font-size: 0.82rem;
        }

        /* Botones del footer del modal */
        .btn-modal-cancel {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
            padding: 11px 22px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .btn-modal-cancel:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .btn-modal-save {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            color: white;
            padding: 11px 26px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-modal-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(99, 102, 241, 0.4);
            color: white;
        }

        /* Resumen */
        .summary-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 16px; margin-bottom: 24px;
        }
        @media (max-width: 768px) { .summary-grid { grid-template-columns: repeat(2, 1fr); } }
        .summary-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 18px 20px;
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
        }
        .summary-card.is-filter {
            cursor: pointer;
        }
        .summary-card.is-filter:hover {
            transform: translateY(-2px);
            border-color: rgba(99, 102, 241, 0.28);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.18);
        }
        .summary-card.is-active {
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.16);
        }
        .summary-card .label {
            font-size: 0.72rem; text-transform: uppercase;
            letter-spacing: 1px; color: #94a3b8; font-weight: 700;
            margin-bottom: 6px;
        }
        .summary-card .value { font-size: 1.4rem; font-weight: 800; color: #ffffff; }
        .summary-card .sub { font-size: 0.78rem; color: #94a3b8; margin-top: 2px; }
        .summary-card.cobrado   { border-left: 4px solid #22c55e; }
        .summary-card.pendiente { border-left: 4px solid #eab308; }
        .summary-card.devuelto  { border-left: 4px solid #ef4444; }
        .summary-card.total     { border-left: 4px solid #6366f1; }

        /* Buscador / filtro */
        .toolbar {
            display: flex; gap: 12px; flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .search-wrapper { position: relative; flex: 1 1 260px; }
        .search-wrapper i {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%); color: #475569; font-size: 1rem;
        }
        .search-wrapper .form-control {
            padding-left: 44px; border-radius: 14px;
        }
        .filter-select { min-width: 200px; border-radius: 14px !important; }

        .client-picker {
            margin-bottom: 22px;
            padding: 18px;
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.55);
            border: 1px solid rgba(99, 102, 241, 0.16);
        }
        .client-picker-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }
        .client-picker-copy strong {
            display: block;
            color: #e0e7ff;
            font-size: 0.95rem;
            margin-bottom: 4px;
        }
        .client-picker-copy span {
            color: #94a3b8;
            font-size: 0.84rem;
        }
        .client-search-shell { position: relative; }
        .client-search-shell .form-control { padding-right: 110px; }
        .client-clear-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.05);
            color: #cbd5e1;
            border-radius: 10px;
            padding: 6px 10px;
            font-size: 0.75rem;
            font-weight: 700;
            display: none;
        }
        .client-clear-btn:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .client-results {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            z-index: 15;
            padding: 8px;
            border-radius: 16px;
            background: rgba(15, 23, 42, 0.96);
            border: 1px solid rgba(99, 102, 241, 0.22);
            box-shadow: 0 18px 40px rgba(2, 6, 23, 0.45);
            max-height: 320px;
            overflow-y: auto;
        }
        .client-results.is-open { display: block; }
        .client-result-item {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 12px 14px;
            background: transparent;
            color: #e2e8f0;
            text-align: left;
            transition: background 0.2s, transform 0.2s;
        }
        .client-result-item:hover,
        .client-result-item.active {
            background: rgba(99, 102, 241, 0.14);
            transform: translateX(2px);
        }
        .client-result-title {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            margin-bottom: 4px;
            font-weight: 700;
            color: #f8fafc;
        }
        .client-result-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.76rem;
            color: #94a3b8;
        }
        .client-selected-pill {
            display: none;
            margin-top: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.22);
            color: #bbf7d0;
            font-size: 0.84rem;
        }
        .client-selected-pill strong { color: #f0fdf4; }
        .client-search-empty {
            padding: 14px;
            color: #94a3b8;
            font-size: 0.82rem;
            text-align: center;
        }

        /* Tabla */
        .table-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 28px;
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
            background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(139,92,246,0.1)) !important;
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
            padding: 15px 20px;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            vertical-align: middle;
            color: #ffffff !important;
        }
        .table tbody tr { transition: all 0.2s; }
        .table tbody tr:nth-child(odd)  { background: rgba(30, 41, 59, 0.5) !important; }
        .table tbody tr:nth-child(even) { background: rgba(15, 23, 42, 0.4) !important; }
        .table tbody tr:hover {
            background: rgba(99, 102, 241, 0.15) !important;
            box-shadow: inset 3px 0 0 #6366f1;
        }
        .table tfoot {
            background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(139,92,246,0.06));
            border-top: 2px solid rgba(99, 102, 241, 0.15);
        }
        .table tfoot td { padding: 16px 20px; border: none; }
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

        .iban-code {
            font-family: 'JetBrains Mono', monospace;
            background: rgba(99, 102, 241, 0.12);
            color: #c7d2fe;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.78rem;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        [contenteditable="true"] {
            outline: none;
            padding: 5px 8px;
            border-radius: 8px;
            transition: all 0.2s;
            color: #ffffff !important;
            border: 1px dashed rgba(165, 180, 252, 0.25);
            cursor: text;
        }
        [contenteditable="true"]:hover {
            background: rgba(99, 102, 241, 0.12);
            border-color: rgba(129, 140, 248, 0.5);
        }
        [contenteditable="true"]:focus {
            background: rgba(99, 102, 241, 0.18);
            border-color: #818cf8;
            border-style: solid;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
            color: #ffffff;
        }

        .recibo-id { font-weight: 800; color: #c7d2fe; }
        .val-importe { color: #e0e7ff !important; font-weight: 800; }
        .currency-symbol { color: #c7d2fe !important; font-weight: 700; }

        .estado-select {
            background: rgba(15, 23, 42, 0.6);
            color: #ffffff;
            border: 2px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 7px 12px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }
        .estado-select:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99,102,241,0.15); }
        .estado-select.cobrado   { color:#4ade80; border-color: rgba(34,197,94,0.4); }
        .estado-select.pendiente { color:#facc15; border-color: rgba(234,179,8,0.4); }
        .estado-select.devuelto  { color:#f87171; border-color: rgba(239,68,68,0.4); }
        .estado-select option { background: #1e293b; color: #e2e8f0; }

        .btn-link-danger {
            color: #f87171; background: none; border: none;
            cursor: pointer; font-size: 1.1rem;
            padding: 4px 8px; border-radius: 8px;
            transition: all 0.2s;
        }
        .btn-link-danger:hover { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

        .alert {
            border-radius: 14px; border: none;
            padding: 14px 20px; font-size: 0.9rem; font-weight: 500;
            animation: alertIn 0.4s ease-out;
        }
        .alert-success { background: linear-gradient(135deg, rgba(34,197,94,0.12), rgba(34,197,94,0.06)); color: #4ade80; border-left: 4px solid #22c55e; }
        .alert-danger  { background: linear-gradient(135deg, rgba(239,68,68,0.12), rgba(239,68,68,0.06)); color: #f87171; border-left: 4px solid #ef4444; }
        @keyframes alertIn {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .presentada-notice {
            background: rgba(99,102,241,0.08);
            border: 1px solid rgba(99,102,241,0.25);
            border-radius: 14px;
            padding: 16px 20px;
            color: #c7d2fe;
            font-size: 0.88rem;
            margin-bottom: 24px;
            display: flex; align-items: center; gap: 12px;
        }
        .presentada-notice i { font-size: 1.3rem; color: #a5b4fc; }

        @media (max-width: 768px) {
            body { padding: 16px 0; }
            .glass-card { padding: 20px; }
        }
    </style>
</head>
<body>
<div class="container" style="max-width: 1200px;">
    @include('partials.header')

    @php $presentada = $remesa->estado === 'presentada'; @endphp

    <div class="header-section">
        <div class="header-title">
            <h1>
                {{ $remesa->nombre ?? 'Remesa #'.$remesa->id }}

                @if(!$presentada)
                    <button type="button"
                            class="btn-top"
                            style="padding:6px 10px; font-size:0.8rem; margin-left:8px; vertical-align:middle;"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditarRemesa"
                            title="Editar nombre y periodo">
                        <i class="bi bi-pencil-square"></i> Editar
                    </button>
                @endif

                <span class="estado-badge {{ $remesa->estado }}">
                    <i class="bi bi-{{ $presentada ? 'lock-fill' : 'pencil-fill' }}"></i>
                    {{ ucfirst($remesa->estado) }}
                </span>
            </h1>
            <p>
                Creada el {{ $remesa->created_at->format('d/m/Y H:i') }}
                @if($remesa->fecha_inicio || $remesa->fecha_fin)
                    · Periodo:
                    {{ $remesa->fecha_inicio ? $remesa->fecha_inicio->format('d/m/Y') : '—' }}
                    →
                    {{ $remesa->fecha_fin ? $remesa->fecha_fin->format('d/m/Y') : '—' }}
                @endif
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('remesas.index') }}" class="btn-top">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            @if(!$presentada)
                <form method="POST" action="{{ route('remesas.destroy.custom', $remesa->id) }}" class="d-inline"
                      onsubmit="return confirm('¿Eliminar esta remesa y todos sus recibos? Esta acción no se puede deshacer.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-top danger">
                        <i class="bi bi-trash3"></i> Eliminar remesa
                    </button>
                </form>
            @endif
        </div>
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
    @if($errors->any())
        <div class="alert alert-danger alert-auto mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @if($presentada)
        <div class="presentada-notice">
            <i class="bi bi-lock-fill"></i>
            <div>
                Esta remesa está <b>finalizada</b>. Todos los recibos quedaron marcados como cobrados.
                Si el banco devuelve alguno más adelante, puedes cambiar su estado individualmente
                desde la tabla.
            </div>
        </div>
    @endif

    {{-- RESUMEN --}}
    @php
        $cobrados   = $remesa->recibos->where('estado', 'cobrado');
        $pendientes = $remesa->recibos->where('estado', 'pendiente');
        $devueltos  = $remesa->recibos->where('estado', 'devuelto');
        $totalImporte = $remesa->recibos->sum('importe');
    @endphp

    <div class="summary-grid">
        <div class="summary-card total is-filter" data-summary-filter="">
            <div class="label">Total remesa</div>
            <div class="value" id="summaryTotal">{{ number_format($cobrados->sum('importe') + $pendientes->sum('importe'), 2, ',', '.') }}€</div>
            <div class="sub"><span id="summaryCount">{{ $cobrados->count() + $pendientes->count() }}</span> recibos al cobro</div>
            <div class="sub" id="summaryDevueltosSub" style="margin-top: 2px; color: #f87171; font-size: 0.82rem;{{ $devueltos->count() === 0 ? ' display: none;' : '' }}">
                <i class="bi bi-dash-circle" style="font-size: 0.75rem;"></i>
                {{ number_format($devueltos->sum('importe'), 2, ',', '.') }}€ devueltos
            </div>

            {{-- Total que saldrá en el XML: solo recibos cuyo cliente tenga IBAN --}}
            @php
                $totalXmlImporte = $remesa->totalXml();
                $totalXmlCount   = $remesa->countXml();
                $totalRemesa     = $cobrados->sum('importe') + $pendientes->sum('importe') + $devueltos->sum('importe');
                $coincide        = abs($totalXmlImporte - $totalRemesa) < 0.005;
            @endphp
            <div class="sub" style="margin-top:6px; padding-top:6px; border-top:1px dashed rgba(255,255,255,0.08); color:#a5b4fc;">
                <i class="bi bi-file-earmark-code" style="font-size:0.75rem;"></i>
                Total a presentar al banco: <strong>{{ number_format($totalXmlImporte, 2, ',', '.') }}€</strong>
                ({{ $totalXmlCount }} recibos)
                @unless($coincide)
                    <span style="color:#facc15;" title="Hay recibos sin IBAN que no saldrán en el XML">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </span>
                @endunless
            </div>
        </div>
        <div class="summary-card cobrado is-filter" data-summary-filter="cobrado">
            <div class="label">Cobrados</div>
            <div class="value">{{ number_format($cobrados->sum('importe'), 2, ',', '.') }}€</div>
            <div class="sub">{{ $cobrados->count() }} recibos</div>
        </div>
        <div class="summary-card pendiente is-filter" data-summary-filter="pendiente">
            <div class="label">Pendientes</div>
            <div class="value">{{ number_format($pendientes->sum('importe'), 2, ',', '.') }}€</div>
            <div class="sub">{{ $pendientes->count() }} recibos</div>
        </div>
        <div class="summary-card devuelto is-filter" data-summary-filter="devuelto">
            <div class="label">Devueltos</div>
            <div class="value">{{ number_format($devueltos->sum('importe'), 2, ',', '.') }}€</div>
            <div class="sub">{{ $devueltos->count() }} recibos</div>
        </div>
    </div>

    {{-- BARRA DE ACCIONES DE LA REMESA --}}
    <div class="actions-bar">
        <div class="actions-bar-hint">
            <i class="bi bi-info-circle"></i>
            @if($presentada)
                Remesa presentada al banco. Puedes descargar el XML y actualizar el estado individual de cada recibo.
            @else
                Prepara la remesa añadiendo recibos. Cuando la tengas lista, descarga el XML y preséntala al banco.
            @endif
        </div>
        <div class="actions-bar-btns">
            @if($remesa->recibos->count() > 0)
                <a href="{{ route('remesas.descargar', $remesa->id) }}" class="btn-top primary">
                    <i class="bi bi-download"></i> Descargar XML para presentar al banco
                </a>
            @endif
            @if(!$presentada)
                <button type="button" class="btn-top"
                        onclick="document.getElementById('csvInput').click()"
                        style="background: linear-gradient(135deg, rgba(99,102,241,0.25), rgba(139,92,246,0.2)); border-color: rgba(99,102,241,0.45); color:#c7d2fe;">
                    <i class="bi bi-filetype-csv"></i> Importar recibos (CSV)
                </button>
                @if($remesa->recibos->count() > 0)
                    <form method="POST" action="{{ route('remesas.presentar', $remesa->id) }}" class="d-inline"
                          onsubmit="return confirm('¿Presentar la remesa al banco?');">
                        @csrf
                        <button type="submit" class="btn-top" style="background: linear-gradient(135deg, #22c55e, #16a34a); border-color: transparent; color: white;">
                            <i class="bi bi-bank2"></i> Presentar al banco
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>

    {{-- MODAL AÑADIR RECIBO --}}
    @if(!$presentada)
        <div class="modal fade" id="modalAnadirRecibo" tabindex="-1" aria-labelledby="modalAnadirReciboLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content modal-glass">
                    <div class="modal-header">
                        <div class="modal-title-wrap">
                            <div class="modal-icon-circle">
                                <i class="bi bi-plus-circle-fill"></i>
                            </div>
                            <div>
                                <h5 class="modal-title" id="modalAnadirReciboLabel">Añadir recibo</h5>
                                <div class="modal-subtitle">Remesa #{{ $remesa->id }}</div>
                            </div>
                        </div>
                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal" aria-label="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('recibos.storeEnRemesa', $remesa->id) }}">
                        @csrf
                        <div class="modal-body">
                            <div class="modal-section-title"><i class="bi bi-search"></i> Buscar cliente existente</div>
                            <div class="client-picker mb-4">
                                <div class="client-picker-copy mb-2">
                                    <span>Escribe nombre, apellidos, DNI o IBAN y al seleccionarlo rellenamos el formulario por ti.</span>
                                </div>
                                <div class="client-search-shell">
                                    <input type="text" id="clientSmartSearch" class="form-control" placeholder="Ej. Ana López, 12345678A o ES21...">
                                    <button type="button" id="clientSearchClear" class="client-clear-btn">Limpiar</button>
                                    <div id="clientSearchResults" class="client-results" role="listbox" aria-label="Resultados de clientes"></div>
                                </div>
                                <div id="clientSelectedPill" class="client-selected-pill"></div>
                            </div>

                            <div class="modal-section-title"><i class="bi bi-person-lines-fill"></i> Datos del recibo</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label>Nombre</label>
                                    <input id="reciboNombre" name="nombre" value="{{ old('nombre') }}" class="form-control" placeholder="Juan" required>
                                </div>
                                <div class="col-md-6">
                                    <label>Apellidos</label>
                                    <input id="reciboApellidos" name="apellidos" value="{{ old('apellidos') }}" class="form-control" placeholder="Pérez García" required>
                                </div>
                                <div class="col-md-4">
                                    <label>DNI</label>
                                    <input id="reciboDni" name="dni" value="{{ old('dni') }}" class="form-control" placeholder="12345678Z" required>
                                </div>
                                <div class="col-md-5">
                                    <label>IBAN</label>
                                    <input id="reciboIban" name="iban" value="{{ old('iban') }}" class="form-control" placeholder="ES21 0000 ..." required>
                                </div>
                                <div class="col-md-3">
                                    <label>Importe (€)</label>
                                    <input id="reciboImporte" name="importe" type="number" step="0.01" min="0.01" class="form-control" placeholder="0.00" required>
                                </div>
                                <div class="col-12">
                                    <label>Concepto</label>
                                    <input id="reciboConcepto" name="concepto" value="{{ old('concepto') }}" class="form-control" placeholder="Ej: GIMNASIA MANTENIMIENTO (L-M-J 10:30-11:30)">
                                    <small style="color:#64748b;">
                                        Escribe solo la descripción base. El periodo de la remesa y el nombre del cliente se añadirán automáticamente al concepto que sale en el XML.
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn-modal-save">
                                <i class="bi bi-plus-circle-fill me-1"></i> Añadir recibo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- TOOLBAR + TABLA --}}
    <div class="glass-card">
        <div class="recibos-header">
            <h2 class="mb-0"><span class="step-num">1</span> Recibos</h2>
            @if(!$presentada)
                <button type="button" class="btn-add-recibo"
                        data-bs-toggle="modal" data-bs-target="#modalAnadirRecibo">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Añadir recibo</span>
                </button>
            @endif
        </div>

        <div class="toolbar">
            <div class="search-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" id="recibosSearch" class="form-control" placeholder="Buscar por nombre, DNI o IBAN...">
            </div>
            <select id="recibosFilter" class="form-select filter-select">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendientes</option>
                <option value="cobrado">Cobrados</option>
                <option value="devuelto">Devueltos</option>
            </select>

            @if(!$presentada)
                {{-- Form oculto; el botón vive ahora en la cabecera para mayor visibilidad --}}
                <form id="csvForm" method="POST" action="{{ route('recibos.importarEnRemesa', $remesa->id) }}" enctype="multipart/form-data" class="d-none">
                    @csrf
                    <input type="file" name="csv_file" id="csvInput" accept=".csv,.txt" onchange="document.getElementById('csvForm').submit()">
                </form>
            @endif
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table align-middle" id="tablaRecibos">
                    <thead>
                        <tr>
                            <th><button type="button" class="table-sort align-start" data-sort-key="id"># <span class="sort-icon">↕</span></button></th>
                            <th><button type="button" class="table-sort align-start" data-sort-key="nombre">Nombre <span class="sort-icon">↕</span></button></th>
                            <th><button type="button" class="table-sort align-start" data-sort-key="apellidos">Apellidos <span class="sort-icon">↕</span></button></th>
                            <th><button type="button" class="table-sort align-start" data-sort-key="dni">DNI <span class="sort-icon">↕</span></button></th>
                            <th><button type="button" class="table-sort align-start" data-sort-key="iban">IBAN <span class="sort-icon">↕</span></button></th>
                            <th><button type="button" class="table-sort align-start" data-sort-key="concepto">Concepto <span class="sort-icon">↕</span></button></th>
                            <th class="text-center"><button type="button" class="table-sort" data-sort-key="importe">Importe <span class="sort-icon">↕</span></button></th>
                            <th class="text-center"><button type="button" class="table-sort" data-sort-key="estado">Estado <span class="sort-icon">↕</span></button></th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($remesa->recibos as $recibo)
                            <tr class="fila-recibo" data-id="{{ $recibo->id }}" data-estado="{{ $recibo->estado }}"
                                data-sort-id="{{ $recibo->id }}"
                                data-sort-nombre="{{ $recibo->cliente->nombre ?? '' }}"
                                data-sort-apellidos="{{ $recibo->cliente->apellidos ?? '' }}"
                                data-sort-dni="{{ $recibo->cliente->dni ?? '' }}"
                                data-sort-iban="{{ $recibo->cliente->iban ?? '' }}"
                                data-sort-concepto="{{ $recibo->conceptoCompleto($remesa) }}"
                                data-sort-importe="{{ $recibo->importe }}"
                                data-sort-estado="{{ $recibo->estado }}">
                                <td><span class="recibo-id">#{{ $recibo->id }}</span></td>
                                <td>
                                    <span @if(!$presentada) contenteditable="true" data-field="nombre" @endif>{{ $recibo->cliente->nombre ?? '—' }}</span>
                                </td>
                                <td>
                                    <span @if(!$presentada) contenteditable="true" data-field="apellidos" @endif>{{ $recibo->cliente->apellidos ?? '' }}</span>
                                </td>
                                <td>
                                    <span @if(!$presentada) contenteditable="true" data-field="dni" @endif>{{ $recibo->cliente->dni ?? '' }}</span>
                                </td>
                                <td>
                                    <span class="iban-code" @if(!$presentada) contenteditable="true" data-field="iban" @endif>{{ $recibo->cliente->iban ?? '' }}</span>
                                </td>
                                <td>
                                    <div class="concepto-cell">
                                        <span class="concepto-base"
                                              style="font-size:0.85rem; color:#e2e8f0; display:block;"
                                              @if(!$presentada)
                                                  contenteditable="true"
                                                  data-field="concepto"
                                                  data-full-refresh="1"
                                                  title="Edita solo la descripción base. La fecha y el nombre se añaden automáticamente en el XML."
                                              @endif>{{ $recibo->conceptoBase() }}</span>
                                        <small class="concepto-preview"
                                               style="font-size:0.72rem; color:#64748b; display:block; margin-top:2px;"
                                               title="Esto se añade automáticamente al concepto en el XML">
                                            {{ $recibo->conceptoSufijo($remesa) ?: '—' }}
                                        </small>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="val-importe" @if(!$presentada) contenteditable="true" data-field="importe" @endif>{{ number_format($recibo->importe, 2, '.', '') }}</span><span class="currency-symbol">€</span>
                                </td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('recibos.estado.update', $recibo->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="estado"
                                                class="estado-select {{ $recibo->estado }}"
                                                onchange="this.form.submit()">
                                            <option value="pendiente" @selected($recibo->estado === 'pendiente')>Pendiente</option>
                                            <option value="cobrado"   @selected($recibo->estado === 'cobrado')>Cobrado</option>
                                            <option value="devuelto"  @selected($recibo->estado === 'devuelto')>Devuelto</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end" data-search-skip>
                                    @if(!$presentada)
                                        <form method="POST" action="{{ route('recibos.destroyEnRemesa', $recibo->id) }}" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este recibo?');">
                                            @csrf @method('DELETE')
                                            <button class="btn-link-danger" title="Eliminar"><i class="bi bi-trash3"></i></button>
                                        </form>
                                    @else
                                        <span style="color:#64748b; font-size:0.8rem;">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center" style="padding: 40px; color:#64748b;">
                                Esta remesa no tiene recibos todavía.
                            </td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="py-3">
                                <span class="fw-bold ps-2" style="color: #94a3b8;">MOSTRANDO:</span>
                                <span id="recordCount" class="badge ms-1" style="background: rgba(99,102,241,0.2); color: #a5b4fc;">{{ $remesa->recibos->count() }}</span>
                                <span style="color: #64748b;">recibos</span>
                            </td>
                            <td class="text-center fw-bold py-3">
                                <span class="small me-1" style="color: #64748b;">TOTAL:</span>
                                <span id="displayTotal" style="color: #a5b4fc; font-size: 1.05rem;">0,00€</span>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div id="recibosPagination" class="pagination-bar"></div>
        </div>
    </div>
</div>

<script>
    // Auto-dismiss alerts
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.alert-auto').forEach(function(alert) {
            setTimeout(function() {
                alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(function() { alert.remove(); }, 500);
            }, 4000);
        });

        const clientes = {!! json_encode(
            $clientes->map(function ($cliente) {
                return [
                    'id' => $cliente->id,
                    'nombre' => $cliente->nombre,
                    'apellidos' => $cliente->apellidos,
                    'dni' => $cliente->dni,
                    'iban' => $cliente->iban,
                ];
            })->values(),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ) !!};

        const clientSearchInput = document.getElementById('clientSmartSearch');
        const clientResults = document.getElementById('clientSearchResults');
        const clientSelectedPill = document.getElementById('clientSelectedPill');
        const clientClearButton = document.getElementById('clientSearchClear');
        const importeInput = document.getElementById('reciboImporte');
        const formFields = {
            nombre: document.getElementById('reciboNombre'),
            apellidos: document.getElementById('reciboApellidos'),
            dni: document.getElementById('reciboDni'),
            iban: document.getElementById('reciboIban'),
        };
        let selectedClient = null;

        function normalizeText(value) {
            return (value || '')
                .toString()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim();
        }

        function clientLabel(cliente) {
            return [cliente.nombre, cliente.apellidos].filter(Boolean).join(' ').trim();
        }

        function hideClientResults() {
            if (!clientResults) return;
            clientResults.innerHTML = '';
            clientResults.classList.remove('is-open');
        }

        function renderSelectedClient() {
            if (!clientSelectedPill || !clientClearButton) return;

            if (!selectedClient) {
                clientSelectedPill.style.display = 'none';
                clientSelectedPill.innerHTML = '';
                clientClearButton.style.display = clientSearchInput?.value.trim() ? 'inline-flex' : 'none';
                return;
            }

            clientSelectedPill.innerHTML = `<strong>${clientLabel(selectedClient)}</strong> seleccionado. Solo te falta indicar el importe del recibo.`;
            clientSelectedPill.style.display = 'block';
            clientClearButton.style.display = 'inline-flex';
        }

        function clearSelectedClient(options = {}) {
            selectedClient = null;
            if (options.clearSearch && clientSearchInput) {
                clientSearchInput.value = '';
            }
            renderSelectedClient();
        }

        function applyClient(cliente) {
            selectedClient = cliente;
            formFields.nombre.value = cliente.nombre || '';
            formFields.apellidos.value = cliente.apellidos || '';
            formFields.dni.value = cliente.dni || '';
            formFields.iban.value = cliente.iban || '';
            if (clientSearchInput) {
                clientSearchInput.value = clientLabel(cliente);
            }
            hideClientResults();
            renderSelectedClient();
            importeInput?.focus();
        }

        function renderClientResults(items) {
            if (!clientResults) return;

            if (!items.length) {
                clientResults.innerHTML = '<div class="client-search-empty">No hemos encontrado clientes con esa búsqueda.</div>';
                clientResults.classList.add('is-open');
                return;
            }

            clientResults.innerHTML = items.map((cliente, index) => `
                <button type="button" class="client-result-item${index === 0 ? ' active' : ''}" data-client-id="${cliente.id}">
                    <span class="client-result-title">
                        <span>${clientLabel(cliente)}</span>
                        <span>${cliente.dni || 'Sin DNI'}</span>
                    </span>
                    <span class="client-result-meta">
                        <span>${cliente.iban || 'Sin IBAN'}</span>
                    </span>
                </button>
            `).join('');

            clientResults.classList.add('is-open');
        }

        function updateClientSearch() {
            if (!clientSearchInput || !clientResults) return;

            const query = normalizeText(clientSearchInput.value);
            if (!query) {
                hideClientResults();
                renderSelectedClient();
                return;
            }

            clientClearButton.style.display = 'inline-flex';

            const matches = clientes.filter(cliente => {
                const haystack = normalizeText([
                    cliente.nombre,
                    cliente.apellidos,
                    cliente.dni,
                    cliente.iban
                ].join(' '));

                return haystack.includes(query);
            }).slice(0, 8);

            renderClientResults(matches);
        }

        if (clientSearchInput && clientResults) {
            clientSearchInput.addEventListener('input', function () {
                if (selectedClient && normalizeText(this.value) !== normalizeText(clientLabel(selectedClient))) {
                    clearSelectedClient();
                }
                updateClientSearch();
            });

            clientSearchInput.addEventListener('focus', function () {
                if (this.value.trim()) {
                    updateClientSearch();
                }
            });

            clientResults.addEventListener('click', function (event) {
                const button = event.target.closest('.client-result-item');
                if (!button) return;

                const cliente = clientes.find(item => String(item.id) === button.dataset.clientId);
                if (cliente) {
                    applyClient(cliente);
                }
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('.client-picker')) {
                    hideClientResults();
                }
            });
        }

        if (clientClearButton) {
            clientClearButton.addEventListener('click', function () {
                clearSelectedClient({ clearSearch: true });
                hideClientResults();
                clientSearchInput?.focus();
            });
        }

        Object.values(formFields).forEach(field => {
            if (!field) return;
            field.addEventListener('input', function () {
                if (!selectedClient) return;

                const sameClientData =
                    formFields.nombre.value === (selectedClient.nombre || '') &&
                    formFields.apellidos.value === (selectedClient.apellidos || '') &&
                    formFields.dni.value === (selectedClient.dni || '') &&
                    formFields.iban.value === (selectedClient.iban || '');

                if (!sameClientData) {
                    clearSelectedClient();
                }
            });
        });

        renderSelectedClient();
    });

    // Buscador + filtro + ordenacion + paginacion
    const searchInput = document.getElementById('recibosSearch');
    const filterSelect = document.getElementById('recibosFilter');
    const totalDisplay = document.getElementById('displayTotal');
    const countDisplay = document.getElementById('recordCount');
    const summaryCards = document.querySelectorAll('[data-summary-filter]');
    const recibosBody = document.querySelector('#tablaRecibos tbody');
    const recibosRows = Array.from(document.querySelectorAll('.fila-recibo'));
    const recibosPagination = document.getElementById('recibosPagination');
    const recibosSortButtons = document.querySelectorAll('#tablaRecibos [data-sort-key]');
    const recibosState = {
        currentPage: 1,
        perPage: 10,
        sortKey: null,
        sortDirection: 'desc',
    };

    function syncSummaryCards() {
        summaryCards.forEach(card => {
            const isActive = card.dataset.summaryFilter === filterSelect.value;
            card.classList.toggle('is-active', isActive);
        });
    }

    function sortValue(row, key) {
        switch (key) {
            case 'id':
                return Number(row.dataset.sortId || 0);
            case 'nombre':
                return row.dataset.sortNombre || '';
            case 'apellidos':
                return row.dataset.sortApellidos || '';
            case 'dni':
                return row.dataset.sortDni || '';
            case 'iban':
                return row.dataset.sortIban || '';
            case 'importe':
                return Number(row.dataset.sortImporte || 0);
            case 'estado':
                return row.dataset.sortEstado || '';
            default:
                return '';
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
        recibosSortButtons.forEach(button => {
            const active = button.dataset.sortKey === recibosState.sortKey;
            button.classList.toggle('is-active', active);
            button.querySelector('.sort-icon').textContent = active
                ? (recibosState.sortDirection === 'desc' ? '↓' : '↑')
                : '↕';
        });
    }

    function renderPagination(container, totalItems, state, onChange) {
        if (!container) return;

        const totalPages = Math.max(1, Math.ceil(totalItems / state.perPage));
        state.currentPage = Math.min(state.currentPage, totalPages);

        if (totalItems === 0) {
            container.innerHTML = '<div class="pagination-info">No hay resultados para paginar.</div>';
            return;
        }

        const startRow = (state.currentPage - 1) * state.perPage + 1;
        const endRow = Math.min(startRow + state.perPage - 1, totalItems);
        const pages = [];
        const from = Math.max(1, state.currentPage - 2);
        const to = Math.min(totalPages, state.currentPage + 2);

        for (let page = from; page <= to; page++) {
            pages.push(`
                <button type="button" class="pagination-btn ${page === state.currentPage ? 'is-active' : ''}" data-page="${page}">
                    ${page}
                </button>
            `);
        }

        container.innerHTML = `
            <div class="pagination-info">Mostrando ${startRow}-${endRow} de ${totalItems} recibos</div>
            <div class="pagination-controls">
                <button type="button" class="pagination-btn" data-page="1" ${state.currentPage === 1 ? 'disabled' : ''}>«</button>
                <button type="button" class="pagination-btn" data-page="${state.currentPage - 1}" ${state.currentPage === 1 ? 'disabled' : ''}>‹</button>
                ${pages.join('')}
                <button type="button" class="pagination-btn" data-page="${state.currentPage + 1}" ${state.currentPage === totalPages ? 'disabled' : ''}>›</button>
                <button type="button" class="pagination-btn" data-page="${totalPages}" ${state.currentPage === totalPages ? 'disabled' : ''}>»</button>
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

    // Recalcula los totales de las tarjetas-resumen (Total / Cobrado / Pendiente / Devuelto)
    // a partir de los valores actuales del DOM. Se llama tras cada edición inline.
    function recalcSummary() {
        const format = (n) => n.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '€';

        const buckets = { '': { sum: 0, count: 0 }, cobrado: { sum: 0, count: 0 }, pendiente: { sum: 0, count: 0 }, devuelto: { sum: 0, count: 0 } };

        recibosRows.forEach(row => {
            const importe = parseFloat(row.dataset.sortImporte || '0') || 0;
            const estado = row.dataset.estado || '';
            buckets[''].sum += importe;
            buckets[''].count += 1;
            if (buckets[estado]) {
                buckets[estado].sum += importe;
                buckets[estado].count += 1;
            }
        });

        const totalEl = document.getElementById('summaryTotal');
        const countEl = document.getElementById('summaryCount');
        const devueltosSub = document.getElementById('summaryDevueltosSub');
        // Total al cobro = total - devueltos
        const netoAlCobro = buckets[''].sum - (buckets['devuelto']?.sum || 0);
        const countAlCobro = buckets[''].count - (buckets['devuelto']?.count || 0);
        if (totalEl) totalEl.innerText = format(netoAlCobro);
        if (countEl) countEl.innerText = countAlCobro;
        // Mostrar/ocultar línea de devueltos
        if (devueltosSub) {
            if ((buckets['devuelto']?.count || 0) > 0) {
                devueltosSub.style.display = '';
                devueltosSub.innerHTML = '<i class="bi bi-dash-circle" style="font-size: 0.75rem;"></i> ' + format(buckets['devuelto']?.sum || 0) + ' devueltos';
            } else {
                devueltosSub.style.display = 'none';
            }
        }

        summaryCards.forEach(card => {
            const key = card.dataset.summaryFilter;
            if (key === '') return;
            const valueEl = card.querySelector('.value');
            const subEl = card.querySelector('.sub');
            if (valueEl) valueEl.innerText = format(buckets[key]?.sum || 0);
            if (subEl) subEl.innerText = (buckets[key]?.count || 0) + ' recibos';
        });
    }

    function updateTable() {
        const q = searchInput.value.toLowerCase();
        const estadoFiltro = filterSelect.value;

        let filteredRows = recibosRows.filter(row => {
            const text = Array.from(row.querySelectorAll('td'))
                .filter(td => !td.hasAttribute('data-search-skip'))
                .map(td => td.innerText).join(' ').toLowerCase();
            const estado = row.dataset.estado;
            const matchText = !q || text.includes(q);
            const matchEstado = !estadoFiltro || estado === estadoFiltro;
            return matchText && matchEstado;
        });

        if (recibosState.sortKey) {
            filteredRows = filteredRows.sort((a, b) => compareRows(a, b, recibosState.sortKey, recibosState.sortDirection));
        }

        const sum = filteredRows.reduce((total, row) => {
            const importeEl = row.querySelector('.val-importe');
            const importe = parseFloat((importeEl?.innerText ?? '0').replace(',', '.')) || 0;
            return total + importe;
        }, 0);

        const totalItems = filteredRows.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / recibosState.perPage));
        if (recibosState.currentPage > totalPages) {
            recibosState.currentPage = totalPages;
        }

        const start = (recibosState.currentPage - 1) * recibosState.perPage;
        const pageRows = filteredRows.slice(start, start + recibosState.perPage);
        const hiddenRows = recibosRows.filter(row => !filteredRows.includes(row));

        [...filteredRows, ...hiddenRows].forEach(row => recibosBody.appendChild(row));
        recibosRows.forEach(row => { row.style.display = 'none'; });
        pageRows.forEach(row => { row.style.display = ''; });

        totalDisplay.innerText = sum.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '€';
        countDisplay.innerText = totalItems;
        syncSummaryCards();
        updateSortButtons();
        renderPagination(recibosPagination, totalItems, recibosState, updateTable);
    }

    searchInput.addEventListener('input', function () {
        recibosState.currentPage = 1;
        updateTable();
    });
    filterSelect.addEventListener('change', function () {
        recibosState.currentPage = 1;
        updateTable();
    });
    summaryCards.forEach(card => {
        card.addEventListener('click', function () {
            filterSelect.value = this.dataset.summaryFilter;
            recibosState.currentPage = 1;
            updateTable();
        });
    });
    recibosSortButtons.forEach(button => {
        button.addEventListener('click', function () {
            const key = this.dataset.sortKey;
            if (recibosState.sortKey === key) {
                recibosState.sortDirection = recibosState.sortDirection === 'desc' ? 'asc' : 'desc';
            } else {
                recibosState.sortKey = key;
                recibosState.sortDirection = 'desc';
            }
            recibosState.currentPage = 1;
            updateTable();
        });
    });
    window.addEventListener('load', function () {
        updateTable();
        recalcSummary();
    });

    // Periodo de la remesa para recomponer el preview del concepto en el cliente.
    const REMESA_PERIODO = {
        inicio: @json(optional($remesa->fecha_inicio)->format('d/m/Y')),
        fin:    @json(optional($remesa->fecha_fin)->format('d/m/Y')),
    };

    function escaparRegex(s) {
        return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function limpiarBaseConcepto(base, nombreCompleto, nombre, apellidos) {
        if (!base) return '';
        // Quitar rangos de fechas (dd/mm/yyyy-dd/mm/yyyy)
        base = base.replace(/\s*\(\s*\d{1,2}\/\d{1,2}\/\d{2,4}\s*-\s*\d{1,2}\/\d{1,2}\/\d{2,4}\s*\)\s*/g, ' ');
        // Quitar repeticiones del nombre del cliente (nombre completo, apellidos, nombre)
        [nombreCompleto, apellidos, nombre].forEach(c => {
            if (!c) return;
            base = base.replace(new RegExp('\\s*' + escaparRegex(c) + '\\s*', 'gi'), ' ');
        });
        return base.replace(/\s+/g, ' ').trim();
    }

    function actualizarPreviewConcepto(fila) {
        if (!fila) return;
        const preview = fila.querySelector('.concepto-preview');
        if (!preview) return;

        const nombre = (fila.querySelector('[data-field="nombre"]')?.innerText || '').trim();
        const apellidos = (fila.querySelector('[data-field="apellidos"]')?.innerText || '').trim();
        const nombreCompleto = [nombre, apellidos].filter(Boolean).join(' ').trim();

        // El preview gris muestra SOLO lo que se añade al concepto base
        // (periodo + nombre), no la base, que ya está visible encima.
        const partes = [];
        if (REMESA_PERIODO.inicio || REMESA_PERIODO.fin) {
            partes.push(`(${REMESA_PERIODO.inicio || '—'}-${REMESA_PERIODO.fin || '—'})`);
        }
        if (nombreCompleto) partes.push(nombreCompleto);

        preview.textContent = partes.join(' ') || '—';
    }

    // Edición inline AJAX (solo activo si los celdas son contenteditable)
    document.querySelectorAll('[contenteditable="true"]').forEach(element => {
        let valorOriginal = "";
        element.addEventListener('focus', function () { valorOriginal = this.innerText.trim(); });
        element.addEventListener('blur', function () {
            const fila = this.closest('tr');
            const id = fila.dataset.id;
            const campo = this.dataset.field;
            let valor = this.innerText.trim();
            if (valor === valorOriginal) return;

            // Normaliza el importe. La celda se muestra con PUNTO como decimal
            // (ej. "30.00"), pero aceptamos también coma por comodidad.
            // NO tratamos el punto como separador de miles: un "13" es 13 y un
            // "13.00" sigue siendo 13, nunca 1300.
            if (campo === 'importe') {
                const limpio = valor.replace(/[^0-9.,-]/g, '').replace(',', '.');
                const parsed = parseFloat(limpio);
                if (isNaN(parsed) || parsed <= 0) {
                    alert('Importe no válido.');
                    this.innerText = valorOriginal;
                    return;
                }
                valor = parsed.toFixed(2);
                this.innerText = valor;
            }

            this.style.opacity = "0.5";

            fetch(`/recibos/${id}/inline`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ _method: 'PATCH', [campo]: valor })
            })
            .then(async r => {
                if (r.ok) {
                    this.style.opacity = "1";
                    this.style.backgroundColor = "rgba(34,197,94,0.15)";
                    setTimeout(() => this.style.backgroundColor = "", 800);

                    // Actualiza el atributo data-sort-* de la fila para que el
                    // orden y los filtros sigan siendo coherentes sin recargar.
                    if (fila) {
                        const sortAttr = 'sort' + campo.charAt(0).toUpperCase() + campo.slice(1);
                        fila.dataset[sortAttr] = valor;
                    }

                    // Si cambió el importe, hay que recalcular totales y tarjetas.
                    if (campo === 'importe') {
                        recalcSummary();
                        updateTable();
                    }

                    // Si cambió concepto / nombre / apellidos, recomponer el
                    // preview gris del concepto final (el que sale en el XML).
                    if (['concepto', 'nombre', 'apellidos'].includes(campo)) {
                        actualizarPreviewConcepto(fila);
                    }
                } else {
                    const data = await r.json().catch(()=>({}));
                    alert(data.error || 'Error al guardar.');
                    this.innerText = valorOriginal;
                    this.style.opacity = "1";
                }
            })
            .catch(() => {
                this.innerText = valorOriginal;
                this.style.opacity = "1";
            });
        });
        element.addEventListener('keydown', e => {
            if (e.key === 'Enter') { e.preventDefault(); element.blur(); }
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

{{-- Modal: Editar datos de la remesa (nombre + periodo) --}}
@if(!$presentada)
<div class="modal fade" id="modalEditarRemesa" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background:#1e293b; color:#e2e8f0; border:1px solid rgba(255,255,255,0.08); border-radius:16px;">
      <form method="POST" action="{{ route('remesas.actualizarDatos', $remesa->id) }}">
        @csrf
        @method('PUT')
        <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.08);">
          <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Editar remesa</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label" style="color:#94a3b8; font-weight:600; font-size:0.8rem; text-transform:uppercase;">Nombre</label>
            <input type="text" class="form-control" name="nombre" maxlength="150"
                   value="{{ $remesa->nombre }}"
                   style="background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); color:#e2e8f0;">
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" style="color:#94a3b8; font-weight:600; font-size:0.8rem; text-transform:uppercase;">Periodo — inicio</label>
              <input type="date" class="form-control" name="fecha_inicio"
                     value="{{ optional($remesa->fecha_inicio)->format('Y-m-d') }}"
                     style="background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); color:#e2e8f0;">
            </div>
            <div class="col-md-6">
              <label class="form-label" style="color:#94a3b8; font-weight:600; font-size:0.8rem; text-transform:uppercase;">Periodo — fin</label>
              <input type="date" class="form-control" name="fecha_fin"
                     value="{{ optional($remesa->fecha_fin)->format('Y-m-d') }}"
                     style="background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); color:#e2e8f0;">
            </div>
          </div>
          <div class="mt-3">
            <label class="form-label" style="color:#94a3b8; font-weight:600; font-size:0.8rem; text-transform:uppercase;">Fecha de cobro</label>
            <input type="date" class="form-control" name="fecha_cobro"
                   value="{{ optional($remesa->fecha_cobro)->format('Y-m-d') }}"
                   style="background:rgba(15,23,42,0.6); border:2px solid rgba(255,255,255,0.08); color:#e2e8f0;">
            
          </div>
        </div>
        <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.08);">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn" style="background:linear-gradient(135deg,#6366f1,#8b5cf6); color:white; font-weight:700;">
            Guardar cambios
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
