<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fakturace') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen text-gray-900">
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-lg font-semibold">📄 Fakturace</a>
            <nav class="flex items-center gap-6 text-sm">
                <a href="{{ route('invoices.index') }}" class="hover:text-blue-600 {{ request()->routeIs('invoices.*') || request()->routeIs('home') ? 'text-blue-600 font-medium' : '' }}">Faktury</a>
                <a href="{{ route('clients.index') }}" class="hover:text-blue-600 {{ request()->routeIs('clients.*') ? 'text-blue-600 font-medium' : '' }}">Klienti</a>
                <a href="{{ route('settings.edit') }}" class="hover:text-blue-600 {{ request()->routeIs('settings.*') ? 'text-blue-600 font-medium' : '' }}">Nastavení</a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-8">
        @if(session('status'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
