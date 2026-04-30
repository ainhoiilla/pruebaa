{{--
    Cabecera compartida de la aplicación.
    Se incluye con @include('partials.header').
    Muestra: nombre del usuario, Remesas, Clientes, Acreedor, Usuarios
    (solo superadmin), Mi perfil y Salir.

    Estilos con scope propio (clase .app-header) para no chocar con el CSS
    específico de cada página.
--}}
@php
    $__role = session('user_role');
    $__isAdmin = in_array($__role, ['admin', 'superadmin'], true);
    $__isSuper = $__role === 'superadmin';
    $__current = request()->route() ? request()->route()->getName() : null;
@endphp

<style>
    .app-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 14px 18px;
        margin-bottom: 24px;
        background: rgba(15, 23, 42, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        backdrop-filter: blur(10px);
    }
    .app-header .ah-user {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(99, 102, 241, 0.15);
        color: #c7d2fe;
        font-weight: 600;
        font-size: 0.85rem;
        border: 1px solid rgba(99, 102, 241, 0.25);
        white-space: nowrap;
    }
    .app-header nav {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .app-header .ah-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #e2e8f0;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .app-header .ah-link:hover {
        background: rgba(99, 102, 241, 0.18);
        border-color: rgba(99, 102, 241, 0.35);
        color: #ffffff;
        transform: translateY(-1px);
    }
    .app-header .ah-link.is-active {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.35), rgba(139, 92, 246, 0.25));
        border-color: rgba(139, 92, 246, 0.5);
        color: #ffffff;
    }
    .app-header .ah-link.danger {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.3);
        color: #fca5a5;
    }
    .app-header .ah-link.danger:hover {
        background: rgba(239, 68, 68, 0.2);
        border-color: rgba(239, 68, 68, 0.5);
        color: #fecaca;
    }
    .app-header form { margin: 0; }
    @media (max-width: 640px) {
        .app-header { padding: 12px; }
        .app-header .ah-link { padding: 7px 10px; font-size: 0.78rem; }
    }
</style>

<header class="app-header">
    <span class="ah-user">
        <i class="bi bi-person-circle"></i>
        {{ session('user_name') ?? 'Usuario' }}
    </span>

    <nav>
        <a href="{{ route('remesas.index') }}"
           class="ah-link {{ str_starts_with($__current ?? '', 'remesas.') ? 'is-active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Remesas
        </a>

        @if($__isAdmin)
            <a href="{{ route('clientes.index') }}"
               class="ah-link {{ str_starts_with($__current ?? '', 'clientes.') ? 'is-active' : '' }}">
                <i class="bi bi-people"></i> Clientes
            </a>

            <a href="{{ route('acreedor.edit') }}"
               class="ah-link {{ str_starts_with($__current ?? '', 'acreedor.') ? 'is-active' : '' }}">
                <i class="bi bi-bank2"></i> Acreedor
            </a>

        @endif

        @if($__isSuper)
            <a href="{{ route('users.index') }}"
               class="ah-link {{ str_starts_with($__current ?? '', 'users.') ? 'is-active' : '' }}">
                <i class="bi bi-shield-lock"></i> Usuarios
            </a>
        @endif

        @if(!$__isSuper)
            <a href="{{ route('account.edit.form') }}"
               class="ah-link {{ str_starts_with($__current ?? '', 'account.') ? 'is-active' : '' }}">
                <i class="bi bi-person-gear"></i> Mi perfil
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="ah-link danger">
                <i class="bi bi-box-arrow-right"></i> Salir
            </button>
        </form>
    </nav>
</header>
