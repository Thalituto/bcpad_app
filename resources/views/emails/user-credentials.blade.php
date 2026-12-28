<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Votre compte BCPAD a été créé</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #222222; line-height: 1.6;">
    <h2 style="color: #021A47; margin-bottom: 4px;">BCPAD — Votre compte a été créé</h2>
    <p>Bonjour {{ $user->name }},</p>

    <p>Un compte vous a été créé sur l’espace d’administration du site BCPAD.</p>

    <table cellpadding="6" cellspacing="0" style="border-collapse: collapse; margin-bottom: 16px;">
        <tr>
            <td style="font-weight: bold; padding-right: 16px;">Adresse e-mail</td>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; padding-right: 16px;">Mot de passe</td>
            <td><strong>{{ $plainPassword }}</strong></td>
        </tr>
    </table>

    <p>
        <a href="{{ $loginUrl }}" style="display: inline-block; padding: 12px 22px; background-color: #F27420; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: bold;">
            Se connecter à l’espace d’administration
        </a>
    </p>

    <p style="font-size: 13px; color: #555555;">
        Conservez ce mot de passe précieusement : il ne sera plus affiché. Lors de votre première connexion,
        vous serez invité à configurer la double authentification (application d’authentification) et vous
        pourrez modifier votre mot de passe depuis votre profil.
    </p>

    <p style="margin-top: 24px; font-size: 12px; color: #888888;">
        Si vous n’êtes pas à l’origine de cette demande, contactez l’administrateur du site BCPAD.
    </p>
</body>
</html>
