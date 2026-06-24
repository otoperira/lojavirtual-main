@extends('layouts.crud')

@section('title', 'Favoritos')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Meus Favoritos</h1>

@if($favorites->isEmpty())
    <p class="text-gray-500">Você não tem produtos favoritos.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($favorites as $favorite)
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white mb-2">{{ $favorite->product->name }}</h2>
            <p class="text-green-600 font-bold mb-4">R$ {{ number_format($favorite->product->price, 2, ',', '.') }}</p>
            <div class="flex gap-2">
                <form action="{{ route('cart.add', $favorite->product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-1 px-4 rounded text-sm">
                        + Carrinho
                    </button>
                </form>
                <form action="{{ route('favorites.remove', $favorite->product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-red-500 hover:underline text-sm">Remover</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection