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

    {{-- CARD GENERAL --}}
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">

            {{-- ZONA GLOBAL DE ALERTAS --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-xmark me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{-- FIN ZONA DE ALERTAS --}}

            @yield('content')

        </div>
    </div>

</div>

{{-- FOOTER --}}
<footer class="text-center mt-4 mb-3 text-muted">
    <small>© {{ date('Y') }} Nameless - 🧢</small>
</footer>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        setTimeout(function() {
            let alertas = document.querySelectorAll('.alert');
            
            alertas.forEach(function(alerta) {
                
                alerta.classList.remove('show');
                
                setTimeout(() => alerta.remove(), 150);
            });
        }, 3000);
    });
</script>

</body>
</html>