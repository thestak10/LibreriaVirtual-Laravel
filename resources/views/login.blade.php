<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Capítulo & Verso</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Merriweather', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fa] font-sans text-gray-800 h-screen flex flex-col justify-center items-center px-4">

<div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 p-8 sm:p-10">

    <div class="text-center mb-8">
            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            <span class="font-serif text-2xl font-bold tracking-wide">Capítulo & Verso</span>
        </a>
        <h1 class="text-gray-500 text-sm font-medium">Acceso para clientes y administradores</h1>
    </div>

    {{--El middleware al redirigirme al login por intentar comprar y no estar loguado,
    guarda a ruta prevista que queria acceder, por lo que para avisar con una notificacion al usuario de que se tiene que loguear para  comprar,
    compruebo que esa ruta esté en memoria y luego con str_contains compruebo que la ruta contenga la palabra checkout para saber que vengo exactamente de tramitar la compra,
    de esta forma me aseguro que ese mensaje solo aparecerá en ese caso.--}}

    @if(session()->has('url.intended') && str_contains(session()->get('url.intended'), 'checkout') && count(session('cart', [])) > 0)
        <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 mb-6 rounded shadow-sm flex items-center gap-3">
            <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-sm font-medium">Para finalizar tu compra, por favor inicia sesión o registrate si no lo estas.</p>
        </div>
    @endif

    <form method="POST" action="/login" class="space-y-5">

        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('email') border-red-500 @else border-gray-300 @enderror">

            @error('email')
            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
            <input type="password" id="password" name="password" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('password') border-red-500 @else border-gray-300 @enderror">

            @error('password')
            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full py-3 px-4 bg-slate-900 hover:bg-amber-500 text-white font-bold rounded-lg shadow-md transition-colors duration-300 mt-2">
            Iniciar Sesión
        </button>
    </form>

    <div class="mt-8 text-center border-t border-gray-100 pt-6">
        <a href="{{ route('books.index') }}" class="text-sm text-gray-400 hover:text-slate-900 transition-colors">
            Volver al catálogo
        </a>
    </div>

</div>

</body>
</html>
