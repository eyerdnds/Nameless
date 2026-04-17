<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; background: #e9ecef; padding: 20px; }
        .card { background: #fff; padding: 30px; border-radius: 10px; max-width: 500px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn { display: inline-block; padding: 10px 20px; background: #212529; color: #fff; text-decoration: none; border-radius: 5px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="color: #333;">Aviso Importante</h2>
        <p>Hola, <strong>{{ $usuario->nombre }}</strong>.</p>
        <p>{{ $mensaje }}</p>
        
        <a href="{{ route('acceso') }}" class="btn">Regresar al Sistema</a>
    </div>
</body>
</html>