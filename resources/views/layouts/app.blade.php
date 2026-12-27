<!doctype html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', 'BCPAD')</title>
    <meta name="description" content="@yield('description', '')">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="/assets/img/favicon.ico">

    {{-- Bibliothèques externes (identiques à l'ancien index.php) --}}
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="/assets/js/jcounters.js"></script>
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.min.css">

    {{-- CSS tiers spécifiques à certaines pages (chargés avant les CSS du site, comme à l'origine) --}}
    @stack('vendor_styles')

    {{-- CSS du site --}}
    @include('partials.styles')

    @stack('styles')

    {{-- Design moderne du site vitrine (en-tête, héros, accueil, actualités, article) --}}
    <link rel="stylesheet" href="/assets/css/modern.css">

    @stack('head_scripts')
    <script src="/assets/js/modern.js" defer></script>
</head>

<body @hasSection('body-style') style="@yield('body-style')" @endif>
    @include('partials.topbar')

    @yield('content')

    @include('partials.footer')

    @include('partials.scripts')

    @stack('scripts')
</body>
</html>
