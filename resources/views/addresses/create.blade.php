@extends('layouts.crud')

@section('title', 'Novo Endereço')

@section('content')
<div class="max-w-lg mx-auto bg-white dark:bg-gray-800 rounded shadow p-6">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Novo Endereço</h1>

    <form action="{{ route('addresses.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-gray-700 dark:text-gray-300 mb-1">Rua</label>
            <input type="text" name="street" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" required>
        </div>
        <div class="flex gap-4">
            <div class="flex-1">
                <label class="block text-gray-700 dark:text-gray-300 mb-1">Número</label>
                <input type="text" name="number" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" required>
            </div>
            <div class="flex-1">
                <label class="block text-gray-700 dark:text-gray-300 mb-1">Complemento</label>
                <input type="text" name="complement" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
            </div>
        </div>
        <div class="flex gap-4">
            <div class="flex-1">
                <label class="block text-gray-700 dark:text-gray-300 mb-1">Cidade</label>
                <input type="text" name="city" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" required>
            </div>
            <div class="flex-1">
                <label class="block text-gray-700 dark:text-gray-300 mb-1">Estado</label>
                <input type="text" name="state" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" required>
            </div>
        </div>
        <div>
            <label class="block text-gray-700 dark:text-gray-300 mb-1">CEP</label>
            <input type="text" name="zip_code" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" required>
        </div>
        <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-2 px-4 rounded">
            Salvar Endereço
        </button>
    </form>
</div>
@endsection