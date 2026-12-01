<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') — SGI-ASIBF</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-moss-100 font-sans text-ink antialiased">
        <div class="no-print sticky top-0 z-10 border-b border-moss-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex max-w-[210mm] items-center justify-between gap-3 px-4 py-3">
                <a href="@yield('back')" class="btn btn-ghost"><x-icon name="arrow-left" /><span>Retour à la fiche</span></a>
                <button type="button" onclick="window.print()" class="btn btn-primary">
                    <x-icon name="printer" />
                    <span>Imprimer</span>
                </button>
            </div>
        </div>
        <main class="px-4 py-6">
            @yield('sheet')
        </main>
    </body>
</html>
