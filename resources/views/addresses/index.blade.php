@extends('layouts.crud')

@section('title', 'Meus Endereços')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Meus Endereços</h1>
    <a href="{{ route('addresses.create') }}" class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-2 px-4 rounded">
        + Novo Endereço
    </a>
</div>

@if($addresses->isEmpty())
    <p class="text-gray-500">Nenhum endereço cadastrado.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($addresses as $address)
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
            <p class="text-gray-800 dark:text-gray-200 font-bold">{{ $address->street }}, {{ $address->number }}</p>
            @if($address->complement)
                <p class="text-gray-500 text-sm">{{ $address->complement }}</p>
            @endif
            <p class="text-gray-600 dark:text-gray-400">{{ $address->city }} - {{ $address->state }}</p>
            <p class="text-gray-600 dark:text-gray-400">CEP: {{ $address->zip_code }}</p>
        </div>
        @endforeach
    </div>
@endif
@endsection