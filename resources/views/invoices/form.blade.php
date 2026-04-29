@extends('layout')
@section('title', $invoice->exists ? 'Upravit fakturu' : 'Nová faktura')

@section('content')
<h1 class="text-2xl font-bold mb-6">{{ $invoice->exists ? 'Upravit fakturu ' . $invoice->number : 'Nová faktura' }}</h1>

<form action="{{ $invoice->exists ? route('invoices.update', $invoice) : route('invoices.store') }}" method="POST" class="space-y-6">
    @csrf
    @if($invoice->exists) @method('PUT') @endif

    <div class="bg-white rounded-xl border border-gray-200 p-6 grid grid-cols-2 gap-4">
        <label class="block col-span-2">
            <span class="block text-sm font-medium text-gray-700 mb-1">Klient <span class="text-red-500">*</span></span>
            <select name="client_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach($clients as $c)
                    <option value="{{ $c->id }}" @selected(old('client_id', $invoice->client_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </label>

        @include('partials.field', ['name' => 'number', 'label' => 'Číslo faktury', 'required' => true, 'value' => old('number', $invoice->number)])
        @include('partials.field', ['name' => 'variable_symbol', 'label' => 'Variabilní symbol', 'value' => old('variable_symbol', $invoice->variable_symbol)])
        @include('partials.field', ['name' => 'issue_date', 'label' => 'Datum vystavení', 'type' => 'date', 'required' => true, 'value' => old('issue_date', optional($invoice->issue_date)->toDateString())])
        @include('partials.field', ['name' => 'taxable_date', 'label' => 'DUZP', 'type' => 'date', 'required' => true, 'value' => old('taxable_date', optional($invoice->taxable_date)->toDateString())])
        @include('partials.field', ['name' => 'due_date', 'label' => 'Splatnost', 'type' => 'date', 'required' => true, 'value' => old('due_date', optional($invoice->due_date)->toDateString())])
        @include('partials.field', ['name' => 'payment_method', 'label' => 'Způsob platby', 'required' => true, 'value' => old('payment_method', $invoice->payment_method ?? 'bankovní převod')])
        <label class="block col-span-2">
            <span class="block text-sm font-medium text-gray-700 mb-1">Poznámka</span>
            <textarea name="note" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('note', $invoice->note) }}</textarea>
        </label>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Položky</h2>
            <button type="button" id="addItem" class="text-sm bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg">+ Přidat položku</button>
        </div>

        <table class="w-full text-sm">
            <thead class="text-gray-500 text-left">
                <tr>
                    <th class="pb-2 font-medium">Popis</th>
                    <th class="pb-2 font-medium w-24">Množství</th>
                    <th class="pb-2 font-medium w-20">MJ</th>
                    <th class="pb-2 font-medium w-32">Cena za MJ</th>
                    <th class="pb-2 font-medium w-32 text-right">Celkem</th>
                    <th class="w-8"></th>
                </tr>
            </thead>
            <tbody id="items">
                @php
                    $rows = old('items', $invoice->items->map(fn($i) => [
                        'description' => $i->description,
                        'quantity' => $i->quantity,
                        'unit' => $i->unit,
                        'unit_price' => $i->unit_price,
                    ])->all());
                    if (empty($rows)) {
                        $rows = [['description' => '', 'quantity' => 1, 'unit' => 'ks', 'unit_price' => 0]];
                    }
                @endphp
                @foreach($rows as $i => $row)
                    <tr class="item-row border-t border-gray-100">
                        <td class="py-2 pr-2"><input type="text" name="items[{{ $i }}][description]" value="{{ $row['description'] ?? '' }}" class="w-full rounded border border-gray-300 px-2 py-1.5"></td>
                        <td class="py-2 pr-2"><input type="text" name="items[{{ $i }}][quantity]" value="{{ $row['quantity'] ?? 1 }}" class="qty w-full rounded border border-gray-300 px-2 py-1.5 text-right"></td>
                        <td class="py-2 pr-2"><input type="text" name="items[{{ $i }}][unit]" value="{{ $row['unit'] ?? 'ks' }}" class="w-full rounded border border-gray-300 px-2 py-1.5"></td>
                        <td class="py-2 pr-2"><input type="text" name="items[{{ $i }}][unit_price]" value="{{ $row['unit_price'] ?? 0 }}" class="price w-full rounded border border-gray-300 px-2 py-1.5 text-right"></td>
                        <td class="py-2 pr-2 text-right line-total font-medium">0,00</td>
                        <td class="py-2"><button type="button" class="remove text-red-500 hover:text-red-700">×</button></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-gray-200">
                    <td colspan="4" class="pt-3 text-right font-semibold">Celkem k úhradě:</td>
                    <td class="pt-3 text-right text-lg font-bold" id="grandTotal">0,00 Kč</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="flex items-center gap-3">
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">Uložit fakturu</button>
        <a href="{{ route('invoices.index') }}" class="text-sm text-gray-600 hover:underline">Zpět</a>
    </div>
</form>

<template id="rowTemplate">
    <tr class="item-row border-t border-gray-100">
        <td class="py-2 pr-2"><input type="text" name="items[__INDEX__][description]" class="w-full rounded border border-gray-300 px-2 py-1.5"></td>
        <td class="py-2 pr-2"><input type="text" name="items[__INDEX__][quantity]" value="1" class="qty w-full rounded border border-gray-300 px-2 py-1.5 text-right"></td>
        <td class="py-2 pr-2"><input type="text" name="items[__INDEX__][unit]" value="ks" class="w-full rounded border border-gray-300 px-2 py-1.5"></td>
        <td class="py-2 pr-2"><input type="text" name="items[__INDEX__][unit_price]" value="0" class="price w-full rounded border border-gray-300 px-2 py-1.5 text-right"></td>
        <td class="py-2 pr-2 text-right line-total font-medium">0,00</td>
        <td class="py-2"><button type="button" class="remove text-red-500 hover:text-red-700">×</button></td>
    </tr>
</template>

<script>
(function () {
    const tbody = document.getElementById('items');
    const tpl = document.getElementById('rowTemplate');
    const grandEl = document.getElementById('grandTotal');

    const fmt = n => n.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    const parse = s => parseFloat(String(s).replace(',', '.')) || 0;

    function recalc() {
        let total = 0;
        tbody.querySelectorAll('.item-row').forEach(row => {
            const q = parse(row.querySelector('.qty').value);
            const p = parse(row.querySelector('.price').value);
            const t = q * p;
            row.querySelector('.line-total').textContent = fmt(t);
            total += t;
        });
        grandEl.textContent = fmt(total) + ' Kč';
    }

    function reindex() {
        tbody.querySelectorAll('.item-row').forEach((row, i) => {
            row.querySelectorAll('input').forEach(inp => {
                inp.name = inp.name.replace(/items\[\d+\]/, 'items[' + i + ']');
            });
        });
    }

    document.getElementById('addItem').addEventListener('click', () => {
        const idx = tbody.querySelectorAll('.item-row').length;
        const html = tpl.innerHTML.replaceAll('__INDEX__', idx);
        tbody.insertAdjacentHTML('beforeend', html);
        recalc();
    });

    tbody.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove')) {
            if (tbody.querySelectorAll('.item-row').length > 1) {
                e.target.closest('tr').remove();
                reindex();
                recalc();
            }
        }
    });

    tbody.addEventListener('input', (e) => {
        if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {
            recalc();
        }
    });

    recalc();
})();
</script>
@endsection
