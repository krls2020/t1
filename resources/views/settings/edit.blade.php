@extends('layout')
@section('title', 'Nastavení vystavovatele')

@section('content')
<h1 class="text-2xl font-bold mb-6">Nastavení vystavovatele</h1>
<p class="text-sm text-gray-600 mb-6">Tyto údaje se objeví na každé vystavené faktuře.</p>

<form action="{{ route('settings.update') }}" method="POST" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6 max-w-2xl">
    @csrf @method('PUT')

    <div>
        <h2 class="text-sm font-semibold text-gray-900 mb-3">Identifikační údaje</h2>
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">@include('partials.field', ['name' => 'name', 'label' => 'Jméno / firma', 'required' => true, 'value' => old('name', $setting->name)])</div>
            <div class="col-span-2">@include('partials.field', ['name' => 'address', 'label' => 'Adresa', 'value' => old('address', $setting->address)])</div>
            <div>@include('partials.field', ['name' => 'city', 'label' => 'Město', 'value' => old('city', $setting->city)])</div>
            <div>@include('partials.field', ['name' => 'zip', 'label' => 'PSČ', 'value' => old('zip', $setting->zip)])</div>
            <div class="col-span-2">@include('partials.field', ['name' => 'country', 'label' => 'Země', 'value' => old('country', $setting->country)])</div>
            <div>@include('partials.field', ['name' => 'ico', 'label' => 'IČO', 'value' => old('ico', $setting->ico)])</div>
            <div>@include('partials.field', ['name' => 'dic', 'label' => 'DIČ (volitelné)', 'value' => old('dic', $setting->dic)])</div>
            <div>@include('partials.field', ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'value' => old('email', $setting->email)])</div>
            <div>@include('partials.field', ['name' => 'phone', 'label' => 'Telefon', 'value' => old('phone', $setting->phone)])</div>
        </div>
    </div>

    <div>
        <h2 class="text-sm font-semibold text-gray-900 mb-3">Bankovní spojení</h2>
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">@include('partials.field', ['name' => 'bank_account', 'label' => 'Číslo účtu', 'value' => old('bank_account', $setting->bank_account)])</div>
            <div>@include('partials.field', ['name' => 'iban', 'label' => 'IBAN', 'value' => old('iban', $setting->iban)])</div>
            <div>@include('partials.field', ['name' => 'swift', 'label' => 'SWIFT/BIC', 'value' => old('swift', $setting->swift)])</div>
        </div>
    </div>

    <div>
        <h2 class="text-sm font-semibold text-gray-900 mb-3">Další</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>@include('partials.field', ['name' => 'invoice_number_prefix', 'label' => 'Prefix čísla faktury', 'placeholder' => date('Y'), 'value' => old('invoice_number_prefix', $setting->invoice_number_prefix)])</div>
            <div class="col-span-2">
                <label class="block">
                    <span class="block text-sm font-medium text-gray-700 mb-1">Údaj o registraci (např. "Fyzická osoba zapsaná v živnostenském rejstříku")</span>
                    <textarea name="register_info" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('register_info', $setting->register_info) }}</textarea>
                </label>
            </div>
        </div>
    </div>

    <div class="pt-2">
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">Uložit</button>
    </div>
</form>
@endsection
