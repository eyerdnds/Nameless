<h2>Nuevo inicio de sesión </h2>

<p><strong>Usuario:</strong> {{ $user->nombre ?? $user->name }}</p>
<p><strong>Email:</strong> {{ $user->email }}</p>
<p><strong>IP:</strong> {{ request()->ip() }}</p>
<p><strong>Fecha:</strong> {{ now() }}</p>

<p>Se ha iniciado sesión en el sistema Nameless.</p>