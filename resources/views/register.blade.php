<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta | Capítulo & Verso</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Merriweather', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fa] font-sans text-gray-800 min-h-screen flex flex-col justify-center items-center px-4 py-12">

<div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 p-8 sm:p-10">

    <div class="text-center mb-8">
            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            <span class="font-serif text-2xl font-bold tracking-wide">Capítulo & Verso</span>

        <h1 class="text-gray-500 text-sm font-medium">Únete a nuestra comunidad de lectores</h1>
    </div>

    <form method="POST" action="/register" class="space-y-6">
        @csrf <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('name') border-red-500 @else border-gray-300 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="dni" class="block text-sm font-medium text-gray-700 mb-1">DNI</label>
                <input type="text" id="dni" name="dni" value="{{ old('dni') }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('dni') border-red-500 @else border-gray-300 @enderror">
                @error('dni') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('email') border-red-500 @else border-gray-300 @enderror">
                @error('email') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('telefono') border-red-500 @else border-gray-300 @enderror">
                @error('phone_number') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 border-t border-gray-100">
            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Dirección Completa</label>
                <input type="text" id="address" name="address" value="{{ old('address') }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('direccion') border-red-500 @else border-gray-300 @enderror">
                @error('address') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="zip_code" class="block text-sm font-medium text-gray-700 mb-1">Código Postal</label>
                <input type="text" id="zip_code" name="zip_code" value="{{ old('zip_code') }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('codigo_postal') border-red-500 @else border-gray-300 @enderror">
                @error('zip_code') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors @error('password') border-red-500 @else border-gray-300 @enderror">
                @error('password') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Repetir Contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-colors border-gray-300">
            </div>
        </div>

        <button type="submit" class="w-full py-3 px-4 bg-amber-500 hover:bg-slate-900 text-white font-bold rounded-lg shadow-md transition-colors duration-300 mt-6">
            Crear Cuenta
        </button>
    </form>

    <div class="mt-8 text-center text-sm">
        <p class="text-gray-600">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}" class="font-bold text-amber-600 hover:text-amber-500 transition-colors">Inicia sesión</a>
        </p>
        <div class="mt-4">
            <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-slate-900 transition-colors">
                Volver al catálogo
            </a>
        </div>
    </div>

</div>

</body>
</html>
