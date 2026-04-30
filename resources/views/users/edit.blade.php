<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Gestión de Cobros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f172a; color: #e2e8f0; padding: 40px 0; }

        .glass-card {
            background: rgba(30,41,59,0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 24px;
            padding: 40px;
        }

        h1 {
            font-size: 1.6rem; font-weight: 800;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 4px;
        }
        .subtitle { color:#64748b; font-size:0.9rem; margin-bottom: 0; }

        label { color:#94a3b8; font-size:0.78rem; font-weight:700; letter-spacing:0.6px; text-transform:uppercase; margin-bottom:6px; }

        .form-control {
            background: rgba(15,23,42,0.6);
            border: 1px solid rgba(255,255,255,0.08);
            color: #e2e8f0;
            border-radius: 12px;
            padding: 11px 14px;
        }
        .form-control::placeholder { color: #475569; }
        .form-control:focus {
            background: rgba(15,23,42,0.8);
            border-color: rgba(99,102,241,0.5);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
            color: #fff;
        }

        .hint { color:#475569; font-size:0.75rem; margin-top:4px; }

        .section-title {
            color: #a5b4fc;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, rgba(99,102,241,0.18), rgba(139,92,246,0.12));
            border: 1px solid rgba(99,102,241,0.35);
            color: #c7d2fe;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .btn-save {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none; color: white; font-weight: 700;
            padding: 12px 22px; border-radius: 12px;
            display: inline-flex; align-items: center; gap:8px;
            transition: all 0.3s;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(99,102,241,0.4);
            color: white;
        }

        .btn-back {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #cbd5e1; border-radius: 12px;
            padding: 10px 18px; text-decoration: none;
            font-weight: 600; display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.3s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.1); color: white; }

        .alert {
            border-radius: 14px; border: none; padding: 14px 20px;
            font-size: 0.9rem; font-weight: 500;
            animation: alertIn 0.4s ease-out;
        }
        .alert-success { background: rgba(34,197,94,0.12); color:#4ade80; border-left:4px solid #22c55e; }
        .alert-danger  { background: rgba(239,68,68,0.12); color:#f87171; border-left:4px solid #ef4444; }

        @keyframes alertIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="container" style="max-width: 860px;">
    @include('partials.header')

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1>Editar Usuario</h1>
            <div class="subtitle">Modifica los datos de <strong style="color:#cbd5e1;">{{ $user->name }}</strong>.</div>
        </div>
        <a href="{{ route('users.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Volver al listado
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-auto mb-3"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-auto mb-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="glass-card">
        <form method="POST" action="{{ route('users.update', $user) }}" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-12">
                <div class="section-title"><i class="bi bi-person-circle"></i> Datos del usuario</div>
            </div>

            <div class="col-md-6">
                <label>Nombre</label>
                <input type="text" name="name" class="form-control" maxlength="100" required
                       value="{{ old('name', $user->name) }}">
            </div>

            <div class="col-md-6">
                <label>Correo electrónico</label>
                <input type="email" name="email" class="form-control" maxlength="150" required
                       value="{{ old('email', $user->email) }}">
            </div>

            <div class="col-12">
                <label>Rol del usuario</label>
                <div>
                    <span class="role-pill"><i class="bi bi-shield-check"></i> Administrador</span>
                </div>
            </div>

            <div class="col-12">
                <div class="section-title mt-2"><i class="bi bi-shield-lock"></i> Cambiar contraseña (opcional)</div>
            </div>

            <div class="col-md-6">
                <label>Nueva contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
                <div class="hint">Deja vacío si no quieres cambiarla.</div>
            </div>

            <div class="col-md-6">
                <label>Confirmar nueva contraseña</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
            </div>

            <div class="col-12 text-end mt-3">
                <button type="submit" class="btn-save"><i class="bi bi-save2"></i> Guardar cambios</button>
            </div>
        </form>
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
