<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura #{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background-color: white !important; }
            .print-hidden { display: none !important; }
            @page { margin: 1cm; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans p-4 sm:p-8">

<div class="max-w-4xl mx-auto mb-6 flex justify-between items-center print-hidden">
    <a href="{{ route('cart.purchases') }}" class="text-gray-600 hover:text-slate-900 font-medium flex items-center gap-2">
        &larr; Volver a Mis Compras
    </a>
    <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold shadow flex items-center gap-2 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        Imprimir Factura
    </button>
</div>

<div class="max-w-4xl mx-auto bg-white p-10 shadow-lg border border-gray-200">

    <div class="flex justify-between items-start mb-12 border-b border-gray-200 pb-8">
        <div>
            <h1 class="text-4xl font-bold text-slate-900 tracking-wide">Factura</h1>
            <div class="mt-4 text-sm text-gray-600 grid grid-cols-2 gap-x-4 gap-y-2">
                <span class="font-bold">Fecha de factura:</span>
                <span>{{ $invoice->created_at->format('d/m/Y') }}</span>
                <span class="font-bold">Número de factura:</span>
                <span>#{{ date('Y') }}-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
        <div class="text-right">
            <h2 class="text-3xl font-bold text-slate-900 font-serif">Capítulo & Verso</h2>
            <p class="text-sm text-gray-500 mt-1">Tu librería de confianza</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-12 mb-12">
        <div>
            <h3 class="text-lg font-bold text-slate-900 mb-2 border-b border-b-black pb-1">{{ $invoice->user_name }}</h3>
            <div class="text-sm text-gray-700 space-y-1">
                <p><span class="text-gray-500">Dirección:</span> {{ $invoice->user_address }}</p>
                <p><span class="text-gray-500">NIF/DNI:</span> {{ $invoice->user_dni }}</p>
                <p><span class="text-gray-500">Teléfono:</span> {{ $invoice->user_phone ?? 'No especificado' }}</p>
                <p><span class="text-gray-500">Email:</span> {{ $invoice->user_email }}</p>
            </div>
        </div>
        <div>
            <h3 class="text-lg font-bold text-slate-900 mb-2 border-b border-b-black pb-1">Capítulo & Verso, S.L.</h3>
            <div class="text-sm text-gray-700 space-y-1">
                <p><span class="text-gray-500">Dirección:</span> Calle de las Letras 12, Planta 2</p>
                <p><span class="text-gray-500">CIF:</span> B98765432</p>
                <p><span class="text-gray-500">CP y ciudad:</span> 28014, Madrid</p>
                <p><span class="text-gray-500">Email:</span> facturacion@capitulo-y-verso.test</p>
            </div>
        </div>
    </div>

    <table class="w-full mb-8 text-sm text-left">
        <thead>
        <tr class="text-slate-900 border-b-2 border-b-black">
            <th class="pb-3 font-bold">Descripción</th>
            <th class="pb-3 font-bold text-center">Unidades</th>
            <th class="pb-3 font-bold text-right">Precio Unitario (€)</th>
            <th class="pb-3 font-bold text-right">Precio (€)</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($invoice->details as $item)
            <tr class="text-gray-700">
                <td class="py-4">{{ $item->book_title }}</td>
                <td class="py-4 text-center bg-gray-50">{{ $item->quantity }}</td>
                <td class="py-4 text-right">{{ number_format($item->book_price, 2, ',', '.') }}</td>
                <td class="py-4 text-right bg-gray-50">{{ number_format($item->book_price * $item->quantity, 2, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    @php
        $total = $invoice->total_price;
        $base_imponible = $total / 1.04;
        $iva = $total - $base_imponible;
    @endphp
    <div class="flex justify-end mb-12">
        <div class="w-1/2 text-sm">
            <div class="flex justify-between py-2 text-slate-900 font-bold">
                <span>BASE IMPONIBLE:</span>
                <span class="text-gray-800">{{ number_format($base_imponible, 2, ',') }} €</span>
            </div>
            <div class="flex justify-between py-2 text-slate-900 font-bold">
                <span>IVA (4%):</span>
                <span class="text-gray-800">{{ number_format($iva, 2, ',') }} €</span>
            </div>
            <div class="flex justify-between py-4 mt-2 border-t-2 border-gray-200">
                <span class="text-slate-900 font-bold text-lg">TOTAL:</span>
                <span class="text-2xl font-bold text-slate-900">{{ number_format($total, 2, ',') }} €</span>
            </div>
        </div>
    </div>

    <div class="text-sm">
        <h4 class="text-slate-900 font-bold mb-2">Comentarios:</h4>
        <p class="text-gray-700">Pago procesado mediante: <strong class="uppercase">{{ $invoice->payment_method }}</strong></p>
        <p class="text-gray-500 text-xs mt-1">Gracias por confiar en Capítulo & Verso. La cultura nos hace libres.</p>
    </div>

</div>
</body>
</html>
