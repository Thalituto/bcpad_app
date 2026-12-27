<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Nouveau message du site BCPAD</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #222222; line-height: 1.6;">
    <h2 style="color: #021A47; margin-bottom: 4px;">BCPAD — Nouveau message de contact</h2>
    <p style="margin-top: 0; color: #666666;">Reçu le {{ $contactMessage->created_at->format('d/m/Y à H:i') }}</p>

    <table cellpadding="6" cellspacing="0" style="border-collapse: collapse; margin-bottom: 16px;">
        <tr>
            <td style="font-weight: bold; padding-right: 16px;">Nom</td>
            <td>{{ $contactMessage->name }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; padding-right: 16px;">E-mail</td>
            <td>{{ $contactMessage->email }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; padding-right: 16px;">Objet</td>
            <td>{{ $contactMessage->subject }}</td>
        </tr>
    </table>

    <div style="border-left: 4px solid #F27420; padding-left: 12px; white-space: pre-line;">{{ $contactMessage->body }}</div>

    <p style="margin-top: 24px; font-size: 12px; color: #888888;">
        Ce message a été envoyé depuis le formulaire de contact du site BCPAD.
        Vous pouvez y répondre directement : l'adresse de l'expéditeur est définie comme adresse de réponse.
    </p>
</body>
</html>
