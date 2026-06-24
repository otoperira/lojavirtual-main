@extends('layouts.crud')

@section('title', 'Pedido #' . $order->id)

@section('content')
<div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 rounded shadow p-6">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Pedido #{{ $order->id }}</h1>
    <p class="text-gray-600 dark:text-gray-400 mb-1">Status: <span class="font-bold">{{ $order->status }}</span></p>
    <p class="text-gray-600 dark:text-gray-400 mb-4">Data: {{ $order->created_at->format('d/m/Y') }}</p>

    <h2 class="font-bold text-gray-800 dark:text-white mb-2">Itens</h2>
    <div class="space-y-2 mb-4">
        @foreach($order->items as $item)
        <div class="flex justify-between text-gray-700 dark:text-gray-300">
            <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
            <span>R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}</span>
        </div>
        @endforeach
    </div>

    <div class="border-t dark:border-gray-700 pt-4 flex justify-between font-bold text-gray-800 dark:text-white">
        <span>Total</span>
        <span>R$ {{ number_format($order->total, 2, ',', '.') }}</span>
    </div>

    @if($order->address)
    <div class="mt-4 border-t dark:border-gray-700 pt-4">
        <h2 class="font-bold text-gray-800 dark:text-white mb-2">Endereço de Entrega</h2>
        <p class="text-gray-600 dark:text-gray-400">{{ $order->address->street }}, {{ $order->address->number }}</p>
        <p class="text-gray-600 dark:text-gray-400">{{ $order->address->city }} - {{ $order->address->state }}</p>
    </div>
    @endif

    @if($order->payment)
    <div class="mt-4 border-t dark:border-gray-700 pt-4">
        <h2 class="font-bold text-gray-800 dark:text-white mb-2">Pagamento</h2>
        <p class="text-gray-600 dark:text-gray-400">Método: {{ $order->payment->method }}</p>
        <p class="text-gray-600 dark:text-gray-400">Status: {{ $order->payment->status }}</p>
    </div>
    @endif
</div>
@endsection