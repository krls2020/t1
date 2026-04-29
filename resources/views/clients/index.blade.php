@extends('layout')
@section('title', 'Klienti')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Klienti</h1>
    <a href="{{ route('clients.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">+ Nový klient</a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    @if($clients->isEmpty())
        <div class="p-8 text-center text-gray-500 text-sm">Zatím žádný klient. Přidej prvního.</div>
    @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-left">
                <tr>
                    <th class="px-4 py-3 font-medium">Název</th>
                    <th class="px-4 py-3 font-medium">IČO</th>
                    <th class="px-4 py-3 font-medium">Město</th>
                    <th class="px-4 py-3 font-medium">E-mail</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($clients as $client)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $client->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $client->ico }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $client->city }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $client->email }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('clients.edit', $client) }}" class="text-blue-600 hover:underline">Upravit</a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Smazat klienta?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Smazat</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
