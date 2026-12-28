@php
    $errorCode = $code ?? '500';
    $errorTitle = $title ?? 'Une erreur est survenue';
    $errorMessage = $message ?? "Le site rencontre un problème technique. Merci de réessayer dans quelques instants.";
    $retry = $showRetry ?? true;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $errorCode }} — {{ $errorTitle }} | BCPAD</title>
    <link rel="shortcut icon" type="image/x-icon" href="/assets/img/favicon.ico">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
            font-family: "Roboto", -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            color: #1B2436;
            background-color: #021A47;
            background-image:
                radial-gradient(720px 320px at 12% 0%, rgba(242, 116, 32, .32), transparent 65%),
                radial-gradient(520px 260px at 92% 100%, rgba(44, 110, 220, .28), transparent 70%),
                linear-gradient(135deg, #021A47 0%, #06265E 55%, #021A47 100%);
            -webkit-font-smoothing: antialiased;
        }
        .card {
            position: relative;
            width: 100%;
            max-width: 560px;
            padding: 44px 40px 38px;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 30px 80px -30px rgba(0, 0, 0, .65);
            text-align: center;
            overflow: hidden;
        }
        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: #F27420;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 22px;
            text-decoration: none;
        }
        .logo img {
            display: block;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: cover;
        }
        .logo span {
            color: #021A47;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: .02em;
            line-height: 1.1;
            text-align: left;
        }
        .logo small {
            display: block;
            margin-top: 2px;
            color: #5B6579;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        .code {
            display: inline-flex;
            align-items: center;
            height: 30px;
            margin-bottom: 14px;
            padding: 0 14px;
            border-radius: 999px;
            background: #FFF3EA;
            color: #D95F12;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
        }
        h1 {
            margin: 0 0 12px;
            color: #021A47;
            font-size: clamp(24px, 4vw, 30px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.01em;
        }
        p {
            margin: 0 auto 26px;
            max-width: 420px;
            color: #5B6579;
            font-size: 15.5px;
            line-height: 1.7;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 46px;
            padding: 0 24px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 15px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease;
        }
        .btn-primary {
            background: #F27420;
            color: #ffffff;
            box-shadow: 0 16px 30px -16px rgba(242, 116, 32, .95);
        }
        .btn-primary:hover { background: #D95F12; }
        .btn-outline {
            background: transparent;
            border-color: #E5E9F2;
            color: #021A47;
        }
        .btn-outline:hover {
            border-color: #F27420;
            color: #D95F12;
            background: #FFF3EA;
        }
        .footer {
            margin: 26px 0 0;
            padding-top: 18px;
            border-top: 1px solid #E5E9F2;
            color: #8A93A6;
            font-size: 12.5px;
        }
        @media (max-width: 480px) {
            .card { padding: 34px 22px 28px; border-radius: 18px; }
            .actions .btn { width: 100%; }
        }
    </style>
</head>
<body>
    <main class="card" role="main">
        <a class="logo" href="/" aria-label="BCPAD — Accueil">
            <img src="/assets/img/logo/CEC.jpg" alt="Logo BCPAD - CEC">
            <span>BCPAD<small>CEC · 23<sup>e</sup> communauté</small></span>
        </a>

        <span class="code">Erreur {{ $errorCode }}</span>
        <h1>{{ $errorTitle }}</h1>
        <p>{{ $errorMessage }}</p>

        <div class="actions">
            @if ($retry)
                <button type="button" class="btn btn-primary" onclick="window.location.reload()">Réessayer</button>
            @endif
            <a class="btn btn-outline" href="/">Retour à l’accueil</a>
        </div>

        <p class="footer">Bureau de Coordination des Projets et d’Appui aux Actions de Développement</p>
    </main>
</body>
</html>
