@extends('layouts.crud')

@section('title', 'Pagamento')

@section('content')
<div class="max-w-lg mx-auto bg-white dark:bg-gray-800 rounded shadow p-6">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Selecione o Pagamento</h1>

    <p class="text-gray-600 dark:text-gray-400 mb-4">Total: <span class="font-bold text-green-600">R$ {{ number_format($order->total, 2, ',', '.') }}</span></p>

    <form action="{{ route('payment.store', $order->id) }}" method="POST" class="space-y-4">
        @csrf
        <div class="space-y-2">
            <label class="flex items-center gap-3 border rounded p-3 cursor-pointer dark:border-gray-600">
                <input type="radio" name="method" value="cartao" required>
                <span class="text-gray-800 dark:text-gray-200">💳 Cartão de Crédito</span>
            </label>
            <label class="flex items-center gap-3 border rounded p-3 cursor-pointer dark:border-gray-600">
                <input type="radio" name="method" value="boleto">
                <span class="text-gray-800 dark:text-gray-200">🧾 Boleto Bancário</span>
            </label>
            <label class="flex items-center gap-3 border rounded p-3 cursor-pointer dark:border-gray-600">
                <input type="radio" name="method" value="pix">
                <span class="text-gray-800 dark:text-gray-200">⚡ PIX</span>
            </label>
        </div>

        <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-2 px-4 rounded">
            Confirmar Pagamento
        </button>
    </form>
</div>
@endsection