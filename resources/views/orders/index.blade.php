@extends('layouts.crud')

@section('title', 'Meus Pedidos')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Meus Pedidos</h1>

@if($orders->isEmpty())
    <p class="text-gray-500">Você ainda não fez nenhum pedido.</p>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-800 dark:text-white">Pedido #{{ $order->id }}</p>
                <p class="text-gray-500 text-sm">{{ $order->created_at->format('d/m/Y') }}</p>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Status: {{ $order->status }}</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">R$ {{ number_format($order->total, 2, ',', '.') }}</p>
                <a href="{{ route('orders.show', $order->id) }}" class="text-blue-500 hover:underline text-sm">Ver detalhes</a>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection