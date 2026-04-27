<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capítulo & Verso | Librería de Autor</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        .font-serif { font-family: 'Merriweather', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fa] font-sans text-gray-800 flex flex-col min-h-screen">

<nav class="bg-slate-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <div class="flex-shrink-0 flex items-center gap-2">
                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="font-serif text-xl font-bold tracking-wide">Capítulo & Verso</span>
            </div>

            <div class="flex items-center space-x-6">

                @auth

                    {{--Me falta añadir enlace que envia al usuario logeado a ver sus facturas y el enlace del carrito--}}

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

@if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm flex items-center gap-3" role="alert">
            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="block sm:inline font-medium">{{ session('success') }}</span>
            <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3 text-green-700 hover:text-green-900" onclick="this.parentElement.parentElement.style.display='none';">
                <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Cerrar</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
            </button>
        </div>
    </div>
@endif

<header class="bg-white border-b border-gray-200 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-slate-900 mb-4">Nuestro Catálogo</h1>
        <p class="text-gray-500 max-w-2xl mx-auto text-lg">Descubre nuestra cuidada selección de obras literarias. Desde los clásicos atemporales hasta las voces contemporáneas más destacadas.</p>
    </div>
</header>

<main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($books as $book)
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col group">

                <div class="relative overflow-hidden bg-gray-100">
                    <img src="{{ asset($book->image_cover) }}" alt="Portada de {{ $book->title }}" class="w-full h-72 object-cover object-center group-hover:scale-105 transition-transform duration-500">

                    {{--aletas para el stock--}}
                    @if($book->stock < 10 && $book->stock > 0)
                        <span class="absolute top-3 right-3 bg-amber-100 text-amber-800 text-xs font-bold px-2 py-1 rounded shadow-sm">
                                ¡Últimas {{ $book->stock }} unidades!
                            </span>
                    @elseif($book->stock == 0)
                        <span class="absolute top-3 right-3 bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded shadow-sm">
                                Agotado
                            </span>
                    @endif
                </div>

                <div class="p-5 flex flex-col flex-grow">
                    <p class="text-xs text-gray-400 mb-2 font-mono uppercase tracking-wider">ISBN: {{ $book->isbn }}</p>

                    <h2 class="font-serif text-lg font-bold text-slate-900 leading-tight mb-1 line-clamp-2" title="{{ $book->title }}">
                        {{ $book->title }}
                    </h2>

                    <p class="text-slate-600 text-sm font-medium italic mb-4">
                        Autor: {{ $book->author }}
                    </p>

                    <div class="mt-auto flex justify-between items-center pt-4 border-t border-gray-50">
                        <span class="text-2xl font-bold text-slate-900">{{ number_format($book->price, 2, ',') }} €</span>

                        <a href="{{route('book.show', $book)}}" class="px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded hover:bg-amber-600 transition-colors duration-200">
                            Detalles
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
        {{--tambien puedo utilizar @forelse (es una buena practica) y al final ponerle un mensaje debaje de @empty si la bd estuiera vacia--}}
    </div>

    <div class="mt-14 flex justify-center">
        {{ $books->links() }}
    </div>

</main>

<footer class="bg-white border-t border-gray-200 py-8 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
        <p>&copy; {{ date('Y') }} Capítulo & Verso. Todos los derechos reservados.</p>
        <p class="mt-2">Diseñado para amantes de la lectura.</p>
    </div>
</footer>

</body>
</html>
