@php
    $field = function (string $name, string $label, string $type = 'text', bool $required = false) use ($client) {
        $value = old($name, $client->{$name});
        return view('partials.field', compact('name', 'label', 'type', 'required', 'value'))->render();
    };
@endphp

<div class="grid grid-cols-2 gap-4">
    <div class="col-span-2">{!! $field('name', 'Název / jméno', 'text', true) !!}</div>
    <div class="col-span-2">{!! $field('address', 'Adresa') !!}</div>
    <div>{!! $field('city', 'Město') !!}</div>
    <div>{!! $field('zip', 'PSČ') !!}</div>
    <div class="col-span-2">{!! $field('country', 'Země') !!}</div>
    <div>{!! $field('ico', 'IČO') !!}</div>
    <div>{!! $field('dic', 'DIČ') !!}</div>
    <div>{!! $field('email', 'E-mail', 'email') !!}</div>
    <div>{!! $field('phone', 'Telefon') !!}</div>
</div>
