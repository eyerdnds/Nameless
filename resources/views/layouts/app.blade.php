<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nameless</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/a060cc0376.js" crossorigin="anonymous"></script>
</head>

<body style="background: linear-gradient(135deg, #f5f7fa, #c3cfe2); min-height:100vh;">

{{-- NAVBAR --}}
@if(!request()->routeIs('acceso') && !request()->routeIs('registro'))

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            🧢 Nameless
        </a>

        <div>

            @auth

                <span class="text-white me-3">
                    <i class="fa-solid fa-user"></i>
                    {{ auth()->user()->nombre ?? 'Usuario' }}
                </span>

                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm me-2">
                    <i class="fa-solid fa-house"></i> Home
                </a>

                <form action="{{ route('cerrar') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger btn-sm">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>

            @endauth

        </div>
    </div>
</nav>

@endif

{{-- CONTENIDO --}}
<div class="container mt-4">

    {{-- ALERTAS BONITAS --}}
    @if(session('error'))
        <div class="alert alert-danger shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning shadow-sm">
            {{ session('warning') }}
        </div>
    @endif

    {{-- CARD GENERAL --}}
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">

            @yield('content')

        </div>
    </div>

</div>

{{-- FOOTER --}}
<footer class="text-center mt-4 mb-3 text-muted">
    <small>© {{ date('Y') }} Nameless - 🧢</small>
</footer>

</body>
</html>