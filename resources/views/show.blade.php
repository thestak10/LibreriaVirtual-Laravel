<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} | Capítulo & Verso</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Merriweather', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fa] font-sans text-gray-800 min-h-screen flex flex-col">

<nav class="bg-slate-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <div class="flex items-center gap-6">
                <a href="{{ route('books.index') }}" class="flex items-center gap-2 hover:text-amber-500 transition-colors">
                    <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span class="font-serif text-xl font-bold tracking-wide hidden sm:block">Capítulo & Verso</span>
                </a>

                <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-white flex items-center gap-1 text-sm font-medium border-l border-gray-700 pl-6">
                    Volver al catálogo
                </a>
            </div>

            <div class="flex items-center space-x-6">
                @auth

                    <a href="{{route('cart.index')}}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors mr-4">Carrito</a>
                    <a href="{{route('cart.purchases')}}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors mr-4">Mis compras</a>

                    <span class="text-gray-300 text-sm hidden sm:inline">Hola, <strong class="text-amber-500">{{ Auth::user()->name }}</strong></span>

                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-gray-300 hover:text-red-400 transition-colors">
                            Cerrar Sesión
                        </button>
                    </form>
                @endauth

                @guest

                    <a href="{{route('cart.index')}}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors mr-4">Carrito</a>

                    <a href="{{ route('login') }}" class="text-sm font-medium text-amber-500 hover:text-white transition-colors border border-amber-500 px-4 py-1.5 rounded-full hover:bg-amber-500">
                        Iniciar Sesión
                    </a>

                    <a href="{{ route('register.index') }}" class="text-sm font-medium text-amber-500 hover:text-white transition-colors border border-amber-500 px-4 py-1.5 rounded-full hover:bg-amber-500">
                        ¡Registrate!
                    </a>
                @endguest
            </div>

        </div>
    </div>
</nav>

<main class="flex-grow max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r shadow-sm flex items-center gap-3" role="alert">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-gray-100">

        <div class="w-full md:w-2/5 bg-gray-50 p-8 flex justify-center items-center relative">
            <img src="{{ asset($book->image_cover) }}" alt="Portada de {{ $book->title }}" class="rounded shadow-2xl max-h-[500px] object-cover transition-transform hover:scale-105 duration-500">
        </div>

        <div class="w-full md:w-3/5 p-8 md:p-12 flex flex-col justify-center">

            <div class="mb-2">
                <span class="text-xs font-mono uppercase tracking-wider text-gray-400 bg-gray-100 px-3 py-1 rounded-full">ISBN: {{ $book->isbn }}</span>
            </div>

            <h1 class="font-serif text-3xl md:text-5xl font-bold text-slate-900 leading-tight mb-2">{{ $book->title }}</h1>
            <p class="text-xl text-amber-600 font-serif italic mb-6">por {{ $book->author }}</p>

            <div class="border-t border-b border-gray-100 py-6 mb-6">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">Sinopsis</h3>
                <p class="text-slate-600 leading-relaxed">
                    Sumérgete en esta fascinante obra de {{ $book->author }}. Una lectura imprescindible que cautivará tu imaginación de principio a fin. Descubre por qué "{{ $book->title }}" se ha convertido en una de las obras más comentadas de nuestro catálogo.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 mt-auto">
                <div>
                    @if ($book->stock > 10)
                        <p class="text-sm mt-1 text-green-600 font-medium">
                            En stock {{$book->stock}} unidades.
                        </p>
                    @elseif ($book->stock > 0 && $book->stock <= 10)
                        <p class="text-sm mt-1 text-amber-500 font-bold">
                            ¡Date prisa! Solo quedan {{$book->stock}} unidades.
                        </p>
                    @else
                        <p class="text-sm mt-1 text-red-500 font-bold">
                            ✗ Agotado temporalmente
                        </p>
                    @endif
                </div>

                <form action="{{ route('cart.add', $book->id) }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full px-8 py-4 bg-amber-500 hover:bg-slate-900 text-white font-bold rounded shadow-lg transition-colors duration-300 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" {{ $book->stock == 0 ? 'disabled' : '' }}>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Añadir al carrito
                    </button>
                </form>
            </div>

        </div>
    </div>
</main>

</body>
</html>
