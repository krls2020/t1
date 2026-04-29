@extends('layout')
@section('title', 'Faktura ' . $invoice->number)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="text-sm text-gray-500">Faktura</div>
        <h1 class="text-2xl font-bold font-mono">{{ $invoice->number }}</h1>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="bg-gray-900 hover:bg-black text-white text-sm font-medium px-4 py-2 rounded-lg">📄 PDF</a>
        <a href="{{ route('invoices.edit', $invoice) }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-sm font-medium px-4 py-2 rounded-lg">Upravit</a>
        <form action="{{ route('invoices.togglePaid', $invoice) }}" method="POST" class="inline">
            @csrf
            <button class="bg-{{ $invoice->isPaid() ? 'amber' : 'green' }}-600 hover:bg-{{ $invoice->isPaid() ? 'amber' : 'green' }}-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                {{ $invoice->isPaid() ? 'Zrušit úhradu' : 'Označit jako zaplaceno' }}
            </button>
        </form>
        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="inline" onsubmit="return confirm('Smazat fakturu?')">
            @csrf @method('DELETE')
            <button class="text-red-600 hover:underline text-sm px-2">Smazat</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 p-8 max-w-3xl">
    <div class="grid grid-cols-2 gap-8 mb-8">
        <div>
            <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">Dodavatel</div>
            <div class="font-semibold">{{ $setting->name }}</div>
            <div class="text-sm text-gray-600">{{ $setting->address }}</div>
            <div class="text-sm text-gray-600">{{ $setting->zip }} {{ $setting->city }}</div>
            <div class="text-sm text-gray-600">{{ $setting->country }}</div>
            @if($setting->ico) <div class="text-sm mt-2">IČO: <strong>{{ $setting->ico }}</strong></div> @endif
            @if($setting->dic) <div class="text-sm">DIČ: <strong>{{ $setting->dic }}</strong></div> @endif
        </div>
        <div>
            <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">Odběratel</div>
            <div class="font-semibold">{{ $invoice->client->name }}</div>
            <div class="text-sm text-gray-600">{{ $invoice->client->address }}</div>
            <div class="text-sm text-gray-600">{{ $invoice->client->zip }} {{ $invoice->client->city }}</div>
            <div class="text-sm text-gray-600">{{ $invoice->client->country }}</div>
            @if($invoice->client->ico) <div class="text-sm mt-2">IČO: <strong>{{ $invoice->client->ico }}</strong></div> @endif
            @if($invoice->client->dic) <div class="text-sm">DIČ: <strong>{{ $invoice->client->dic }}</strong></div> @endif
        </div>
    </div>

    <div class="grid grid-cols-4 gap-4 text-sm border-t border-b border-gray-100 py-4 mb-6">
        <div><div class="text-gray-500">Vystaveno</div><div class="font-medium">{{ $invoice->issue_date->format('d.m.Y') }}</div></div>
        <div><div class="text-gray-500">DUZP</div><div class="font-medium">{{ $invoice->taxable_date->format('d.m.Y') }}</div></div>
        <div><div class="text-gray-500">Splatnost</div><div class="font-medium">{{ $invoice->due_date->format('d.m.Y') }}</div></div>
        <div><div class="text-gray-500">VS</div><div class="font-medium font-mono">{{ $invoice->variable_symbol }}</div></div>
    </div>

    <table class="w-full text-sm mb-6">
        <thead class="text-gray-500 text-left border-b border-gray-200">
            <tr>
                <th class="pb-2 font-medium">Popis</th>
                <th class="pb-2 font-medium text-right">Množství</th>
                <th class="pb-2 font-medium text-right">Cena za MJ</th>
                <th class="pb-2 font-medium text-right">Celkem</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr class="border-b border-gray-50">
                    <td class="py-3">{{ $item->description }}</td>
                    <td class="py-3 text-right">{{ rtrim(rtrim(number_format((float)$item->quantity, 2, ',', ' '), '0'), ',') }} {{ $item->unit }}</td>
                    <td class="py-3 text-right">{{ number_format((float)$item->unit_price, 2, ',', ' ') }} Kč</td>
                    <td class="py-3 text-right font-medium">{{ number_format((float)$item->total, 2, ',', ' ') }} Kč</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="pt-4 text-right font-semibold">Celkem k úhradě:</td>
                <td class="pt-4 text-right text-lg font-bold">{{ number_format((float)$invoice->total, 2, ',', ' ') }} Kč</td>
            </tr>
        </tfoot>
    </table>

    <div class="grid grid-cols-2 gap-8 text-sm">
        <div>
            <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">Platební údaje</div>
            <div>Způsob: <strong>{{ $invoice->payment_method }}</strong></div>
            @if($setting->bank_account) <div>Č. účtu: <strong>{{ $setting->bank_account }}</strong></div> @endif
            @if($setting->iban) <div>IBAN: <strong>{{ $setting->iban }}</strong></div> @endif
            <div>Variabilní symbol: <strong>{{ $invoice->variable_symbol }}</strong></div>
        </div>
        <div>
            @if($invoice->note)
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">Poznámka</div>
                <div class="text-gray-700 whitespace-pre-line">{{ $invoice->note }}</div>
            @endif
            @if($setting->register_info)
                <div class="text-xs text-gray-500 mt-4 whitespace-pre-line">{{ $setting->register_info }}</div>
            @endif
        </div>
    </div>

    @if($invoice->isPaid())
        <div class="mt-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
            ✓ Zaplaceno {{ $invoice->paid_at->format('d.m.Y') }}
        </div>
    @endif
</div>
@endsection
