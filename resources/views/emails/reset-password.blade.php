<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Réinitialisation de votre mot de passe BCPAD</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #222222; line-height: 1.6;">
    <h2 style="color: #021A47; margin-bottom: 4px;">BCPAD — Réinitialisation du mot de passe</h2>
    <p>Bonjour {{ $user->name }},</p>

    <p>Vous recevez cet e-mail car une réinitialisation du mot de passe de votre compte d’administration BCPAD a été demandée.</p>

    <p>
        <a href="{{ $url }}" style="display: inline-block; padding: 12px 22px; background-color: #F27420; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: bold;">
            Réinitialiser mon mot de passe
        </a>
    </p>

    <p style="font-size: 13px; color: #555555;">
        Ce lien est valable {{ $expireMinutes }} minutes. Si le bouton ne fonctionne pas, copiez-collez cette adresse dans votre navigateur :<br>
        <span style="word-break: break-all;">{{ $url }}</span>
    </p>

    <p style="font-size: 13px; color: #555555;">
        Si vous n’êtes pas à l’origine de cette demande, aucune action n’est nécessaire : votre mot de passe actuel reste inchangé.
    </p>
</body>
</html>
