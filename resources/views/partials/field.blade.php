@php
    $type = $type ?? 'text';
    $required = $required ?? false;
    $value = $value ?? '';
    $placeholder = $placeholder ?? null;
@endphp
<label class="block">
    <span class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}@if($required) <span class="text-red-500">*</span>@endif</span>
    <input type="{{ $type }}" name="{{ $name }}" value="{{ $value }}"
           @if($placeholder) placeholder="{{ $placeholder }}" @endif
           @if($required) required @endif
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
</label>
