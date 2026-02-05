<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Vendedor Mobile') }}</title>

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @livewireStyles
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <div class="bg-warning text-dark text-center py-2" style="font-weight: 600;">
        Modo Administrador ativo: você pode editar tudo
    </div>

    {{-- NAVBAR --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item">
                <span class="nav-link">
                    <i class="fas fa-user-shield"></i> {{ auth()->user()->name }}
                </span>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-link nav-link text-danger" type="submit">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    {{-- SIDEBAR --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link text-center">
            <span class="brand-text font-weight-bold">JB Engineer</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">Operacoes</li>

                    <li class="nav-item">
                        <a href="{{ route('admin.sales') }}" class="nav-link">
                            <i class="nav-icon fas fa-cash-register"></i>
                            <p>Minhas Vendas</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.sales') }}" class="nav-link">
                            <i class="nav-icon fas fa-plus-circle"></i>
                            <p>Nova Venda</p>
                        </a>
                    </li>

                    <li class="nav-header">Gestao</li>

                    <li class="nav-item">
                        <a href="{{ route('admin.products') }}" class="nav-link">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Produtos</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.accounts') }}" class="nav-link">
                            <i class="nav-icon fas fa-credit-card"></i>
                            <p>Contas</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.finance') }}" class="nav-link">
                            <i class="nav-icon fas fa-chart-pie"></i>
                            <p>Financeiro</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.audit') }}" class="nav-link">
                            <i class="nav-icon fas fa-clipboard-list"></i>
                            <p>Auditoria</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.users') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Utilizadores</p>
                        </a>
                    </li>

<li class="nav-item">
                        <a href="{{ route('admin.requests') }}" class="nav-link">
                            <i class="nav-icon fas fa-inbox"></i>
                            <p>Pedidos</p>
                        </a>
                    </li>



                </ul>
            </nav>
        </div>
    </aside>

    {{-- CONTEUDO --}}
    <div class="content-wrapper p-4">
        {{ $slot }}
    </div>

    <footer class="main-footer text-center">
        <strong>&copy; {{ date('Y') }} {{ config('app.name', 'Vendedor Mobile') }}</strong>
    </footer>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

@livewireScripts
</body>
</html>
