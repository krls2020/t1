@extends('layout')
@section('title', $client->exists ? 'Upravit klienta' : 'Nový klient')

@section('content')
<h1 class="text-2xl font-bold mb-6">{{ $client->exists ? 'Upravit klienta' : 'Nový klient' }}</h1>

<form action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}" method="POST" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4 max-w-2xl">
    @csrf
    @if($client->exists) @method('PUT') @endif

    @include('clients._fields', ['client' => $client])

    <div class="flex items-center gap-3 pt-2">
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">Uložit</button>
        <a href="{{ route('clients.index') }}" class="text-sm text-gray-600 hover:underline">Zpět</a>
    </div>
</form>
@endsection
