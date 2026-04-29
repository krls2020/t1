@extends('layout')
@section('title', 'Faktury')

@section('content')
@php
    $totalAll = $invoices->sum('total');
    $totalUnpaid = $invoices->whereNull('paid_at')->sum('total');
@endphp

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Faktury</h1>
    <a href="{{ route('invoices.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">+ Nová faktura</a>
</div>

<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-xs uppercase tracking-wide text-gray-500">Celkem fakturováno</div>
        <div class="mt-1 text-2xl font-semibold">{{ number_format($totalAll, 2, ',', ' ') }} Kč</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-xs uppercase tracking-wide text-gray-500">Nezaplaceno</div>
        <div class="mt-1 text-2xl font-semibold text-amber-600">{{ number_format($totalUnpaid, 2, ',', ' ') }} Kč</div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    @if($invoices->isEmpty())
        <div class="p-8 text-center text-gray-500 text-sm">Zatím žádná faktura.</div>
    @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-left">
                <tr>
                    <th class="px-4 py-3 font-medium">Číslo</th>
                    <th class="px-4 py-3 font-medium">Klient</th>
                    <th class="px-4 py-3 font-medium">Vystaveno</th>
                    <th class="px-4 py-3 font-medium">Splatnost</th>
                    <th class="px-4 py-3 font-medium text-right">Částka</th>
                    <th class="px-4 py-3 font-medium">Stav</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($invoices as $invoice)
                    <tr>
                        <td class="px-4 py-3 font-mono">{{ $invoice->number }}</td>
                        <td class="px-4 py-3">{{ $invoice->client->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $invoice->issue_date->format('d.m.Y') }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $invoice->due_date->format('d.m.Y') }}</td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format((float)$invoice->total, 2, ',', ' ') }} Kč</td>
                        <td class="px-4 py-3">
                            @if($invoice->isPaid())
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded-full bg-green-100 text-green-700">Zaplaceno</span>
                            @elseif($invoice->isOverdue())
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded-full bg-red-100 text-red-700">Po splatnosti</span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-700">Nezaplaceno</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline">Zobrazit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
