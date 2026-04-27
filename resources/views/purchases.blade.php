<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Compras | Capítulo & Verso</title>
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

                    <a href="{{route('books.index')}}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Volver a la tienda</a>
                    <a href="{{route('cart.index')}}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors mr-4">Carrito</a>

                    <span class="text-gray-300 text-sm hidden sm:inline">Hola, <strong class="text-amber-500">{{ Auth::user()->name }}</strong></span>

                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-gray-300 hover:text-red-400 transition-colors">
                            Cerrar Sesión
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
    <h1 class="text-3xl font-serif font-bold text-slate-900 mb-8">Mi historial de compras</h1>

    @if($invoices->count() > 0)
        <div class="space-y-8">
            @foreach($invoices as $invoice)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                    <div class="bg-slate-50 border-b border-gray-200 p-4 sm:p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Pedido realizado</p>
                            <p class="text-slate-900 font-bold">{{ $invoice->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Método de pago</p>
                            <p class="text-slate-900 font-bold capitalize">{{ $invoice->payment_method }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Nº de Factura</p>
                            <p class="text-slate-900 font-bold">#{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500 font-medium">Total</p>
                            <p class="text-xl font-bold text-amber-600">{{ number_format($invoice->total_price, 2, ',') }} €</p>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6">
                        <h3 class="text-sm font-bold text-slate-900 mb-4 uppercase tracking-wider">Artículos en este pedido:</h3>
                        <ul class="divide-y divide-gray-100">
                            @foreach($invoice->details as $item)
                                <li class="py-3 flex justify-between items-center">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-14 bg-gray-100 rounded flex items-center justify-center text-gray-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $item->book_title }}</p>
                                            <p class="text-sm text-gray-500">Cantidad: {{ $item->quantity }} x {{ number_format($item->book_price, 2, ',') }} €</p>
                                        </div>
                                    </div>
                                    <p class="font-bold text-slate-900">{{ number_format($item->book_price * $item->quantity, 2, ',') }} €</p>
                                </li>
                            @endforeach
                        </ul>

                        <div class="bg-gray-50 border-t border-gray-200 p-4 text-right">
                            <a href="{{ route('cart.invoice', $invoice->id) }}" class="inline-flex items-center gap-2 text-sm font-bold text-amber-600 hover:text-amber-700 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Ver Factura Completa
                            </a>
                        </div>

                    </div>

                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center mt-10">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <h2 class="text-2xl font-bold text-slate-900 mb-2 font-serif">Aún no tienes pedidos</h2>
            <p class="text-gray-500 mb-8">Parece que todavía no has realizado ninguna compra en nuestra librería.</p>
            <a href="{{ route('books.index') }}" class="inline-block px-8 py-3 bg-amber-500 hover:bg-slate-900 text-white font-bold rounded-lg shadow transition-colors duration-300">
                Ir al catálogo
            </a>
        </div>
    @endif
</main>
</body>
</html>
