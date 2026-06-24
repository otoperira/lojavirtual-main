@extends('layouts.crud')

@section('title', 'Finalizar Compra')

@section('content')
<div class="max-w-lg mx-auto bg-white dark:bg-gray-800 rounded shadow p-6">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Finalizar Compra</h1>

    <form action="{{ route('orders.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-gray-700 dark:text-gray-300 mb-2 font-bold">Selecione o Endereço</label>
            @forelse($addresses as $address)
            <label class="flex items-center gap-3 border rounded p-3 mb-2 cursor-pointer dark:border-gray-600">
                <input type="radio" name="address_id" value="{{ $address->id }}" required>
                <span class="text-gray-800 dark:text-gray-200">
                    {{ $address->street }}, {{ $address->number }} — {{ $address->city }}/{{ $address->state }}
                </span>
            </label>
            @empty
            <p class="text-gray-500">Nenhum endereço cadastrado.
                <a href="{{ route('addresses.create') }}" class="text-blue-500 hover:underline">Cadastrar agora</a>
            </p>
            @endforelse
        </div>

        <div class="border-t dark:border-gray-700 pt-4">
            <h2 class="font-bold text-gray-800 dark:text-white mb-2">Resumo do Pedido</h2>
            @foreach($cart->items as $item)
            <div class="flex justify-between text-gray-700 dark:text-gray-300 text-sm mb-1">
                <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                <span>R$ {{ number_format($item->product->price * $item->quantity, 2, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="flex justify-between font-bold text-gray-800 dark:text-white mt-2">
                <span>Total</span>
                <span>R$ {{ number_format($cart->items->sum(fn($i) => $i->product->price * $i->quantity), 2, ',', '.') }}</span>
            </div>
        </div>

        <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-2 px-4 rounded">
            Confirmar Pedido
        </button>
    </form>
</div>
@endsection