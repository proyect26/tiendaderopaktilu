<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Crear cuenta | Katylu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background: linear-gradient(135deg, #f5efe6 0%, #f9f4ee 100%); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">
    <main class="w-full max-w-md bg-white/95 backdrop-blur rounded-3xl shadow-2xl border border-amber-100 p-8">
        <p class="text-sm font-semibold tracking-[0.3em] text-amber-700 uppercase">Katylu</p>
        <h1 class="text-3xl font-extrabold text-slate-900 mt-2">Crear cuenta</h1>
        <p class="text-slate-600 mt-2">Regístrate para que tus compras queden ligadas a tu perfil.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-6 space-y-4" method="POST" action="{{ route('register.store') }}">
            @csrf
            <input type="hidden" name="redirect" value="{{ $redirectTo }}">
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Nombre</span>
                <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
            </label>
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Correo</span>
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
            </label>
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Contraseña</span>
                <input type="password" name="password" required class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
            </label>
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Confirmar contraseña</span>
                <input type="password" name="password_confirmation" required class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
            </label>
            <button type="submit" class="w-full rounded-2xl bg-slate-900 px-5 py-3 font-semibold text-white hover:bg-slate-800">Crear cuenta</button>
        </form>

        <div class="mt-6 flex items-center justify-between text-sm">
            <a href="{{ route('login') }}" class="text-amber-800 font-semibold">Ya tengo cuenta</a>
            <a href="{{ route('home') }}" class="text-slate-500">Volver a la tienda</a>
        </div>
    </main>
</body>
</html>
