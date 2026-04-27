<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Pedido | Capítulo & Verso</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Merriweather', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fa] font-sans text-gray-800 min-h-screen flex flex-col">

<div id="loading-screen" class="fixed inset-0 z-50 bg-white/95 flex flex-col items-center justify-center hidden">
    <svg class="animate-spin h-16 w-16 text-amber-500 mb-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
    <h2 class="text-2xl font-serif font-bold text-slate-900 animate-pulse">Conectando con el banco...</h2>
    <p class="text-gray-500 mt-2">Por favor, no cierres ni actualices esta ventana.</p>
</div>

<nav class="bg-slate-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('books.index') }}" class="flex items-center gap-2 hover:text-amber-500 transition-colors">
                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="font-serif text-xl font-bold tracking-wide">Capítulo & Verso</span>
            </a>
            <div class="flex items-center gap-4 text-sm text-gray-300">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <span>Pago Seguro</span>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">

    <h1 class="text-3xl font-serif font-bold text-slate-900 mb-8">Finalizar tu pedido</h1>

    <form id="checkout-form" action="/process-order" method="POST" class="flex flex-col lg:flex-row gap-8">

        @csrf <div class="lg:w-2/3 space-y-8">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <h2 class="text-xl font-bold text-slate-900 mb-6 font-serif flex items-center gap-2">
                    <span class="bg-amber-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">1</span>
                    Dirección de Envío
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" readonly class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-600 focus:outline-none">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                        <input type="text" name="address" value="{{ Auth::user()->address }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Código Postal</label>
                        <input type="text" name="zip_code" value="{{ Auth::user()->zip_code }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                        <input type="text" name="phone_number" value="{{ Auth::user()->phone_number }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <h2 class="text-xl font-bold text-slate-900 mb-6 font-serif flex items-center gap-2">
                    <span class="bg-amber-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">2</span>
                    Método de Pago
                </h2>

                <div class="space-y-6">
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Selecciona cómo quieres pagar</label>
                        <select id="payment_method" name="payment_method" onchange="blockOrNoneCardField()" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none bg-white cursor-pointer">
                            <option value="visa">Tarjeta Visa</option>
                            <option value="mastercard">Tarjeta MasterCard</option>
                            <option value="paypal">PayPal</option>
                            <option value="transferencia">Transferencia Bancaria</option>
                        </select>
                    </div>

                    <div id="card_field_container">
                        <label for="card_number" class="block text-sm font-medium text-gray-700 mb-1">Número de Tarjeta</label>
                        <div class="relative">
                            <input type="text" id="card_number" name="card_number" placeholder="0000 0000 0000 0000" maxlength="16" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none pl-10">
                            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="lg:w-1/3">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 sticky top-6">
                <h2 class="text-xl font-bold text-slate-900 mb-6 font-serif border-b pb-4">Tu Pedido</h2>

                <ul class="space-y-4 mb-6 text-sm">
                    @foreach($cart as $item)
                        <li class="flex justify-between items-start gap-4">
                            <div>
                                <span class="font-medium text-slate-900">{{ $item['title'] }}</span>
                                <span class="text-gray-500 block">x{{ $item['quantity'] }}</span>
                            </div>
                            <span class="font-semibold text-slate-900 whitespace-nowrap">{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }} €</span>
                        </li>
                    @endforeach
                </ul>

                <div class="space-y-3 text-sm mb-6 border-t border-gray-100 pt-4">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>{{ number_format($total, 2, ',') }} €</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Envío</span>
                        <span class="text-green-600 font-medium">Gratis</span>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4 mb-8 flex justify-between items-end">
                    <span class="text-lg font-bold text-slate-900">Total</span>
                    <span class="text-3xl font-bold text-amber-500">{{ number_format($total, 2, ',') }} €</span>
                </div>

                <button type="submit" class="w-full block text-center py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg shadow-md transition-colors duration-300 flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Confirmar y Pagar
                </button>
            </div>
        </div>

    </form>
</main>
<script>
    function blockOrNoneCardField() {


        const method = document.getElementById('payment_method').value;
        const cardContainer = document.getElementById('card_field_container');

        if (method === 'visa' || method === 'mastercard') {
            cardContainer.style.display = 'block';
        } else {
            cardContainer.style.display = 'none';
        }


        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            e.preventDefault();

            document.getElementById('loading-screen').classList.remove('hidden');

            setTimeout(() => {
                this.submit();
            }, 6000);
        });
    }
</script>
</body>
</html>
