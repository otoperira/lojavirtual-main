@extends('layouts.crud')

@section('title', 'Carrinho')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Meu Carrinho</h1>

@if($cart->items->isEmpty())
    <p class="text-gray-500">Seu carrinho está vazio.</p>
@else
    <div class="bg-white dark:bg-gray-800 rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="p-4 text-left text-gray-700 dark:text-gray-300">Produto</th>
                    <th class="p-4 text-left text-gray-700 dark:text-gray-300">Preço</th>
                    <th class="p-4 text-left text-gray-700 dark:text-gray-300">Quantidade</th>
                    <th class="p-4 text-left text-gray-700 dark:text-gray-300">Subtotal</th>
                    <th class="p-4"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart->items as $item)
                <tr class="border-t dark:border-gray-700">
                    <td class="p-4 text-gray-800 dark:text-gray-200">{{ $item->product->name }}</td>
                    <td class="p-4 text-gray-800 dark:text-gray-200">R$ {{ number_format($item->product->price, 2, ',', '.') }}</td>
                    <td class="p-4">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-16 border rounded px-2 py-1 dark:bg-gray-700 dark:text-white">
                            <button type="submit" class="text-sm text-blue-500 hover:underline">Atualizar</button>
                        </form>
                    </td>
                    <td class="p-4 text-gray-800 dark:text-gray-200">R$ {{ number_format($item->product->price * $item->quantity, 2, ',', '.') }}</td>
                    <td class="p-4">
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-red-500 hover:underline">Remover</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 text-right">
        <p class="text-xl font-bold text-gray-800 dark:text-white mb-4">
            Total: R$ {{ number_format($cart->items->sum(fn($i) => $i->product->price * $i->quantity), 2, ',', '.') }}
        </p>
        <a href="{{ route('orders.checkout') }}" class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-2 px-6 rounded">
            Finalizar Compra
        </a>
    </div>
@endif
@endsection