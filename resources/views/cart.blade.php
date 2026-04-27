<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito | Capítulo & Verso</title>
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
            <a href="{{ route('books.index') }}" class="flex items-center gap-2 hover:text-amber-500 transition-colors">
                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="font-serif text-xl font-bold tracking-wide">Capítulo & Verso</span>
            </a>
            <div class="flex items-center space-x-6">
                @auth
                    <a href="{{route('cart.purchases')}}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors mr-4">
                        Mis compras
                    </a>

                    <span class="text-gray-300 text-sm hidden sm:inline">Hola, <strong class="text-amber-500">{{ Auth::user()->name }}</strong></span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-gray-300 hover:text-red-400 transition-colors">
                            Cerrar Sesión
                        </button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="text-sm font-medium text-amber-500 hover:text-white transition-colors border border-amber-500 px-4 py-1.5 rounded-full hover:bg-amber-500">
                        Iniciar Sesión
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-serif font-bold text-slate-900">Tu Cesta de la Compra</h1>
        <a href="{{ route('books.index') }}" class="text-amber-600 hover:text-amber-700 font-medium text-sm flex items-center gap-1">
            Seguir comprando
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded shadow-sm">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-red-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if(count($cart) > 0)
        <div class="flex flex-col lg:flex-row gap-8">

            <div class="lg:w-2/3 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <ul class="divide-y divide-gray-100">
                    @foreach($cart as $id => $item)
                        <li class="p-6 flex flex-col sm:flex-row items-center gap-6 hover:bg-gray-50 transition-colors">
                            <div class="flex-grow text-center sm:text-left">
                                <h3 class="text-lg font-bold text-slate-900 mb-1">{{ $item['title'] }}</h3>
                                <p class="text-amber-600 font-semibold">{{ number_format($item['price'], 2, ',') }} €</p>
                            </div>

                            <div class="flex items-center gap-6">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('cart.decrease', $id) }}" class="w-8 h-8 rounded-full bg-gray-100 border border-gray-300 text-gray-600 flex items-center justify-center hover:bg-gray-200 hover:text-amber-600 font-bold transition-colors shadow-sm">
                                        -
                                    </a>

                                    <span class="font-bold text-slate-900 w-4 text-center">
                                        {{ $item['quantity'] }}
                                    </span>

                                    <a href="{{ route('cart.increase', $id) }}" class="w-8 h-8 rounded-full bg-gray-100 border border-gray-300 text-gray-600 flex items-center justify-center hover:bg-gray-200 hover:text-green-600 font-bold transition-colors shadow-sm">
                                        +
                                    </a>
                                </div>
                                <p class="font-bold text-lg text-slate-900 w-20 text-right">{{ number_format($item['price'] * $item['quantity'], 2, ',') }} €</p>

                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors p-2" title="Eliminar del carrito">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
                    <div class="flex justify-end mb-4">
                        <a href="{{ route('cart.clear') }}" class="text-red-500 hover:text-red-700 font-medium flex items-center gap-2 transition-colors px-4 py-2 rounded-lg hover:bg-red-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Vaciar Carrito
                        </a>
                    </div>
            </div>

            <div class="lg:w-1/3">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
                    <h2 class="text-xl font-bold text-slate-900 mb-6 font-serif border-b pb-4">Resumen del pedido</h2>

                    <div class="space-y-3 text-sm mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>{{ number_format($total, 2, ',') }} €</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Envío</span>
                            <span class="text-green-600 font-medium">Gratis</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mb-6 flex justify-between items-end">
                        <span class="text-base font-bold text-slate-900">Total a pagar</span>
                        <span class="text-3xl font-bold text-amber-500">{{ number_format($total, 2, ',') }} €</span>
                    </div>

                    <a href="{{route('cart.checkout')}}" class="w-full block text-center py-4 bg-slate-900 hover:bg-amber-500 text-white font-bold rounded-lg shadow-md transition-colors duration-300">
                        Tramitar Pedido
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center max-w-2xl mx-auto mt-10">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <h2 class="text-2xl font-bold text-slate-900 mb-2 font-serif">Tu carrito está vacío</h2>
            <p class="text-gray-500 mb-8">Parece que aún no has encontrado el libro perfecto. ¡Echa un vistazo a nuestro catálogo!</p>
            <a href="{{ route('books.index') }}" class="inline-block px-8 py-3 bg-amber-500 hover:bg-slate-900 text-white font-bold rounded-lg shadow transition-colors duration-300">
                Ir a la tienda
            </a>
        </div>
    @endif

</main>
</body>
</html>
