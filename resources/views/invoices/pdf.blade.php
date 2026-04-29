<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <title>Faktura {{ $invoice->number }}</title>
    <style>
        @page { margin: 30px 36px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 22px; margin: 0 0 4px 0; }
        .muted { color: #666; }
        .label { font-size: 9px; text-transform: uppercase; letter-spacing: 0.06em; color: #666; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; }
        .header { width: 100%; margin-bottom: 24px; }
        .header td { vertical-align: top; }
        .parties { width: 100%; margin-bottom: 24px; }
        .parties td { vertical-align: top; padding-right: 16px; width: 50%; }
        .meta { width: 100%; border-top: 1px solid #ddd; border-bottom: 1px solid #ddd; padding: 8px 0; margin-bottom: 16px; }
        .meta td { padding: 6px 0; width: 25%; }
        .items { margin-bottom: 16px; }
        .items th { text-align: left; border-bottom: 1px solid #888; padding: 6px 4px; font-size: 10px; }
        .items td { padding: 6px 4px; border-bottom: 1px solid #eee; }
        .items .num { text-align: right; }
        .total-row td { border-top: 2px solid #333; padding-top: 8px; font-weight: bold; font-size: 13px; }
        .footer { width: 100%; margin-top: 24px; }
        .footer td { vertical-align: top; padding-right: 16px; width: 50%; font-size: 10px; }
        .paid { display: inline-block; padding: 4px 8px; background: #d1fae5; color: #065f46; border-radius: 3px; font-size: 10px; margin-top: 8px; }
        .reg { color: #888; font-size: 9px; margin-top: 16px; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <div class="label">Faktura — daňový doklad</div>
                <h1>{{ $invoice->number }}</h1>
            </td>
            <td style="text-align: right;">
                <div class="label">Variabilní symbol</div>
                <div style="font-size: 16px; font-weight: bold;">{{ $invoice->variable_symbol }}</div>
            </td>
        </tr>
    </table>

    <table class="parties">
        <tr>
            <td>
                <div class="label">Dodavatel</div>
                <strong>{{ $setting->name }}</strong><br>
                {{ $setting->address }}<br>
                {{ $setting->zip }} {{ $setting->city }}<br>
                {{ $setting->country }}<br>
                @if($setting->ico) <br>IČO: <strong>{{ $setting->ico }}</strong> @endif
                @if($setting->dic) <br>DIČ: <strong>{{ $setting->dic }}</strong> @endif
                @if($setting->email) <br>{{ $setting->email }} @endif
                @if($setting->phone) <br>{{ $setting->phone }} @endif
            </td>
            <td>
                <div class="label">Odběratel</div>
                <strong>{{ $invoice->client->name }}</strong><br>
                {{ $invoice->client->address }}<br>
                {{ $invoice->client->zip }} {{ $invoice->client->city }}<br>
                {{ $invoice->client->country }}<br>
                @if($invoice->client->ico) <br>IČO: <strong>{{ $invoice->client->ico }}</strong> @endif
                @if($invoice->client->dic) <br>DIČ: <strong>{{ $invoice->client->dic }}</strong> @endif
            </td>
        </tr>
    </table>

    <table class="meta">
        <tr>
            <td><div class="label">Datum vystavení</div>{{ $invoice->issue_date->format('d.m.Y') }}</td>
            <td><div class="label">DUZP</div>{{ $invoice->taxable_date->format('d.m.Y') }}</td>
            <td><div class="label">Splatnost</div>{{ $invoice->due_date->format('d.m.Y') }}</td>
            <td><div class="label">Způsob platby</div>{{ $invoice->payment_method }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Popis</th>
                <th class="num" style="width: 70px;">Množství</th>
                <th class="num" style="width: 90px;">Cena za MJ</th>
                <th class="num" style="width: 90px;">Celkem</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="num">{{ rtrim(rtrim(number_format((float)$item->quantity, 2, ',', ' '), '0'), ',') }} {{ $item->unit }}</td>
                    <td class="num">{{ number_format((float)$item->unit_price, 2, ',', ' ') }} Kč</td>
                    <td class="num">{{ number_format((float)$item->total, 2, ',', ' ') }} Kč</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" class="num">Celkem k úhradě:</td>
                <td class="num">{{ number_format((float)$invoice->total, 2, ',', ' ') }} Kč</td>
            </tr>
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td>
                <div class="label">Platební údaje</div>
                @if($setting->bank_account) Č. účtu: <strong>{{ $setting->bank_account }}</strong><br> @endif
                @if($setting->iban) IBAN: <strong>{{ $setting->iban }}</strong><br> @endif
                @if($setting->swift) SWIFT: <strong>{{ $setting->swift }}</strong><br> @endif
                Variabilní symbol: <strong>{{ $invoice->variable_symbol }}</strong>
                @if($invoice->isPaid())
                    <div class="paid">✓ Zaplaceno {{ $invoice->paid_at->format('d.m.Y') }}</div>
                @endif
            </td>
            <td>
                @if($invoice->note)
                    <div class="label">Poznámka</div>
                    <div>{!! nl2br(e($invoice->note)) !!}</div>
                @endif
                <div class="muted" style="margin-top: 8px; font-size: 10px;">Neplátce DPH. Částky jsou konečné.</div>
            </td>
        </tr>
    </table>

    @if($setting->register_info)
        <div class="reg">{{ $setting->register_info }}</div>
    @endif
</body>
</html>
