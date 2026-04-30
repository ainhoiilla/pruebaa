<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personas - Remesas</title>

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

        /* ── Topbar ── */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .user-badge {
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.25);
            border-radius: 12px;
            padding: 8px 16px;
            color: #c7d2fe;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .user-badge i { color: #818cf8; }

        .btn-top {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            color: #cbd5e1;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-top:hover {
            background: rgba(99, 102, 241, 0.15);
            border-color: rgba(99, 102, 241, 0.4);
            color: #c7d2fe;
        }

        .btn-top.danger { border-color: rgba(239, 68, 68, 0.3); }
        .btn-top.danger:hover {
            background: rgba(239, 68, 68, 0.15);
            border-color: rgba(239, 68, 68, 0.5);
            color: #fca5a5;
        }

        /* ── Header ── */
        .header-title {
            text-align: center;
            margin-bottom: 36px;
        }

        .header-title h1 {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .header-title p {
            color: #64748b;
            font-size: 0.95rem;
        }

        /* ── Quick add bar ── */
        .quick-add {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 18px;
            padding: 20px 24px;
            margin-bottom: 20px;
        }

        .quick-add-title {
            font-size: 0.78rem;
            font-weight: 800;
            color: #a5b4fc;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quick-add .form-control {
            background: rgba(15, 23, 42, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 0.9rem;
            color: #e2e8f0;
            transition: all 0.3s;
        }

        .quick-add .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
            color: white;
        }

        .quick-add .form-control::placeholder { color: #475569; }

        .btn-save {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            padding: 11px 22px;
            font-size: 0.9rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
            color: white;
        }

        /* ── Toolbar (search + import) ── */
        .toolbar {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .toolbar .search-wrapper {
            position: relative;
            flex: 1;
            min-width: 260px;
        }

        .toolbar .search-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
        }

        .toolbar .search-wrapper input {
            width: 100%;
            padding: 12px 14px 12px 44px;
            background: rgba(15, 23, 42, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            color: #e2e8f0;
            font-size: 0.9rem;
        }

        .toolbar .search-wrapper input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }

        /* ── Table ── */
        .table-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .table {
            margin-bottom: 0;
            color: #ffffff !important;
            --bs-table-bg: transparent;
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

        .table tbody td {
            padding: 15px 20px;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            vertical-align: middle;
            color: #ffffff !important;
        }

        .table tbody tr:nth-child(odd) { background: rgba(30, 41, 59, 0.5) !important; }
        .table tbody tr:nth-child(even) { background: rgba(15, 23, 42, 0.4) !important; }
        .table tbody tr:hover {
            background: rgba(99, 102, 241, 0.15) !important;
            box-shadow: inset 3px 0 0 #6366f1;
        }

        .iban-code {
            font-family: 'JetBrains Mono', monospace;
            background: rgba(99, 102, 241, 0.12);
            color: #c7d2fe;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.82rem;
            border: 1px solid rgba(99, 102, 241, 0.2);
            display: inline-block;
        }

        [contenteditable="true"] {
            outline: none;
            padding: 5px 8px;
            border-radius: 8px;
            transition: all 0.2s;
            color: #ffffff !important;
            border: 1px dashed rgba(165, 180, 252, 0.25);
            cursor: text;
            display: inline-block;
            min-width: 40px;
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
        }

        .btn-link-danger {
            color: #f87171;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            padding: 6px 10px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-link-danger:hover {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .empty-state i {
            font-size: 3rem;
            color: #334155;
            margin-bottom: 12px;
            display: block;
        }

        /* ── Alerts ── */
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

        @media (max-width: 768px) {
            body { padding: 16px 0; }
            .topbar { flex-direction: column; align-items: flex-start; }
            .toolbar { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>

<body>
    <div class="container" style="max-width: 1200px;">

        @include('partials.header')

        <!-- Header -->
        <div class="header-title">
            <h1>Personas</h1>
            <p>Directorio de titulares — nombre, DNI e IBAN</p>
        </div>

        <!-- Alerts -->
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

        @if ($errors->any())
            <div class="alert alert-danger alert-auto mb-4">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Quick Add -->
        <div class="quick-add">
            <div class="quick-add-title">
                <i class="bi bi-person-plus-fill"></i> Añadir persona
            </div>
            <form method="POST" action="{{ route('clientes.store') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-2">
                    <input name="nombre" value="{{ old('nombre') }}" class="form-control" placeholder="Nombre" required>
                </div>
                <div class="col-md-2">
                    <input name="apellidos" value="{{ old('apellidos') }}" class="form-control" placeholder="Apellidos" required>
                </div>
                <div class="col-md-2">
                    <input name="dni" value="{{ old('dni') }}" class="form-control" placeholder="DNI / NIE" required>
                </div>
                <div class="col-md-2">
                    <input name="iban" value="{{ old('iban') }}" class="form-control" placeholder="IBAN" required>
                </div>
                <div class="col-md-2">
                    <input name="referencia_mandato" value="{{ old('referencia_mandato') }}" class="form-control" placeholder="Mandato (opcional)">
                </div>
                <div class="col-md-1">
                    <input name="fecha_firma_mandato" type="date" value="{{ old('fecha_firma_mandato') }}" class="form-control" title="Fecha firma mandato">
                </div>
                <div class="col-md-1 text-end">
                    <button type="submit" class="btn-save w-100" title="Guardar">
                        <i class="bi bi-plus-lg"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Toolbar -->
        <div class="toolbar">
            <div class="search-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" id="mainSearch" placeholder="Buscar por nombre, apellidos, DNI, IBAN o mandato...">
            </div>
            <a href="{{ route('clientes.importar.vista') }}" class="btn-top">
                <i class="bi bi-filetype-csv"></i> Importar CSV
            </a>
        </div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="tablaClientes">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Apellidos</th>
                            <th>DNI / NIE</th>
                            <th>IBAN</th>
                            <th>Mandato</th>
                            <th>Fecha firma</th>
                            <th class="text-end">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes as $cliente)
                            <tr class="fila-cliente" data-id="{{ $cliente->id }}">
                                <td>
                                    <span contenteditable="true" data-field="nombre">{{ $cliente->nombre }}</span>
                                </td>
                                <td>
                                    <span contenteditable="true" data-field="apellidos">{{ $cliente->apellidos }}</span>
                                </td>
                                <td>
                                    <span contenteditable="true" data-field="dni">{{ $cliente->dni }}</span>
                                </td>
                                <td>
                                    <span class="iban-code" contenteditable="true" data-field="iban">{{ $cliente->iban }}</span>
                                </td>
                                <td>
                                    <span contenteditable="true" data-field="referencia_mandato">{{ $cliente->referencia_mandato }}</span>
                                </td>
                                <td>
                                    <span contenteditable="true" data-field="fecha_firma_mandato" data-input-type="date">{{ optional($cliente->fecha_firma_mandato)->format('Y-m-d') }}</span>
                                </td>
                                <td class="text-end" data-search-skip>
                                    <form method="POST" action="{{ route('clientes.destroy', $cliente->id) }}"
                                          style="display:inline;" onsubmit="return confirm('¿Eliminar esta persona?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-link-danger" title="Eliminar">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr id="filaVacia">
                                <td colspan="7" class="empty-state">
                                    <i class="bi bi-people"></i>
                                    Todavía no hay personas. Añade la primera con el formulario de arriba.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-center mb-3" style="color: #64748b; font-size: 0.85rem;">
            <span id="contadorClientes">{{ $clientes->count() }}</span> personas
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
        });

        // Búsqueda instantánea
        const searchInput = document.getElementById('mainSearch');
        const contadorEl = document.getElementById('contadorClientes');
        const totalClientes = {{ $clientes->count() }};

        function filtrar() {
            const q = searchInput.value.toLowerCase().trim();
            const filas = document.querySelectorAll('.fila-cliente');
            let visibles = 0;
            filas.forEach(f => {
                const txt = Array.from(f.querySelectorAll('td'))
                    .filter(td => !td.hasAttribute('data-search-skip'))
                    .map(td => td.innerText).join(' ').toLowerCase();
                const ok = txt.includes(q);
                f.style.display = ok ? '' : 'none';
                if (ok) visibles++;
            });
            if (contadorEl) contadorEl.innerText = q ? visibles + ' / ' + totalClientes : totalClientes;
        }

        if (searchInput) searchInput.addEventListener('input', filtrar);

        // Inline edit AJAX
        function mostrarError(mensaje) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-auto mb-4';
            alertDiv.innerHTML = '<i class="bi bi-exclamation-circle-fill me-2"></i> ' + mensaje;
            document.querySelector('.header-title').insertAdjacentElement('afterend', alertDiv);
            setTimeout(() => {
                alertDiv.style.transition = 'opacity 0.5s ease';
                alertDiv.style.opacity = '0';
                setTimeout(() => alertDiv.remove(), 500);
            }, 4000);
        }

        document.querySelectorAll('.fila-cliente [contenteditable="true"]').forEach(el => {
            let original = '';
            el.addEventListener('focus', function () {
                original = this.innerText.trim();
            });
            el.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') { e.preventDefault(); el.blur(); }
                if (e.key === 'Escape') { this.innerText = original; el.blur(); }
            });
            el.addEventListener('blur', function () {
                const fila = this.closest('tr');
                const id = fila.dataset.id;
                const campo = this.dataset.field;
                const valor = this.innerText.trim();
                if (valor === original) return;

                this.style.opacity = '0.5';

                fetch(`/clientes/${id}/inline`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ _method: 'PATCH', [campo]: valor })
                })
                .then(async r => {
                    this.style.opacity = '1';
                    if (r.ok) {
                        this.style.backgroundColor = 'rgba(34, 197, 94, 0.2)';
                        setTimeout(() => this.style.backgroundColor = '', 1000);
                        original = valor;
                    } else {
                        const data = await r.json().catch(() => ({}));
                        mostrarError(data.error || data.message || 'Error al guardar');
                        this.innerText = original;
                    }
                })
                .catch(err => {
                    this.style.opacity = '1';
                    this.innerText = original;
                    mostrarError('Error de conexión');
                });
            });
        });
    </script>
</body>

</html>
