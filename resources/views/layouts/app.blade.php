<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referentiel" content="/referentiel">
    <title>@yield('title', 'Accueil') — SGI-ASIBF</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-moss-50 font-sans text-ink antialiased">
    <div data-sidebar-backdrop class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

    @include('partials.sidebar')

    <div class="lg:pl-72">
        @include('partials.topbar')

        <div class="px-4 py-5 sm:px-6 lg:px-8 lg:py-7">
            <div
                class="mx-auto min-h-[calc(100vh-8.5rem)] max-w-6xl rounded-3xl border border-black/5 bg-white shadow-[0_1px_2px_rgba(6,20,14,0.04),0_18px_40px_rgba(6,20,14,0.06)]">
                @if (session('status'))
                    <div class="border-b border-moss-200 bg-moss-50 px-6 py-3 text-sm font-medium text-moss-900">
                        {{ session('status') }}</div>
                @endif
                @if (session('erreur'))
                    <div class="border-b border-black/10 bg-neutral-100 px-6 py-3 text-sm font-medium text-ink">
                        {{ session('erreur') }}</div>
                @endif
                @yield('container')
            </div>
        </div>
    </div>
</body>

</html>
