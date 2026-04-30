<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Gestión de Cobros</title>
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

        .page-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .page-header .icon-circle {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.6rem;
            color: white;
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.35);
        }

        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .page-header p { color: #64748b; font-size: 0.95rem; }

        .btn-back {
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: #cbd5e1;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .btn-new {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 0.85rem;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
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

        .table th {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.1)) !important;
            font-weight: 800;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #a5b4fc !important;
            border: none;
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
            padding: 16px 20px;
        }

        .table td {
            vertical-align: middle;
            padding: 16px 20px;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            color: #ffffff !important;
        }

        .table tbody tr {
            transition: all 0.2s;
        }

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

        .badge-admin {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .badge-usuario {
            background: rgba(255, 255, 255, 0.08);
            color: #94a3b8;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .badge-super {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-locked {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            border-radius: 10px;
            background: rgba(255,255,255,0.04);
            color: #475569;
            border: 1px dashed rgba(255,255,255,0.12);
            cursor: not-allowed;
        }

        .self-tag {
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .btn-edit-row {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
            border: 1px solid rgba(99, 102, 241, 0.25);
            background: rgba(99, 102, 241, 0.08);
            color: #a5b4fc;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-edit-row:hover {
            background: rgba(99, 102, 241, 0.2);
            color: white;
        }

        .btn-del-row {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
            border: 1px solid rgba(239, 68, 68, 0.25);
            background: rgba(239, 68, 68, 0.08);
            color: #f87171;
            transition: all 0.2s;
        }

        .btn-del-row:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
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

        @media (max-width: 768px) {
            .glass-card { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 900px;">
        @include('partials.header')
        <div class="glass-card">
            <div class="page-header">
                <div class="icon-circle">
                    <i class="bi bi-people"></i>
                </div>
                <h1>Gestión de Usuarios</h1>
                <p>Administra las cuentas del sistema</p>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('home') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <a href="{{ route('users.create') }}" class="btn-new">
                    <i class="bi bi-person-plus"></i> Nuevo Usuario
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-auto mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-auto mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                </div>
            @endif

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>
                                        <strong>{{ $user->name }}</strong>
                                        @if($user->id == session('user_id'))
                                            <span class="self-tag ms-1">(tú)</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->role === 'superadmin')
                                            <span class="badge-super" title="Cuenta protegida">
                                                <i class="bi bi-shield-lock-fill"></i> Superadmin
                                            </span>
                                        @else
                                            <span class="badge-admin">Administrador</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($user->role === 'superadmin')
                                            <span class="btn-locked" title="El superadmin no se puede editar">
                                                <i class="bi bi-lock-fill"></i>
                                            </span>
                                        @else
                                            <a href="{{ route('users.edit', $user) }}" class="btn-edit-row" title="Editar usuario">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if($user->id != session('user_id'))
                                                <form method="POST" action="{{ route('users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('¿Seguro que quieres eliminar este usuario?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-del-row ms-1" title="Eliminar usuario">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5" style="color: #475569;">
                                        <i class="bi bi-people" style="font-size: 2rem;"></i>
                                        <p class="mt-2 mb-0">No hay usuarios registrados.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
        });
    </script>
</body>
</html>
