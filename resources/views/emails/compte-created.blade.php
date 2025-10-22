<!DOCTYPE html>
<html>
<head>
    <title>Bienvenue sur notre plateforme bancaire</title>
</head>
<body>
    <h1>Bienvenue {{ $user->nom }}!</h1>
    
    <p>Votre compte a été créé avec succès.</p>
    
    <p>Voici vos identifiants de connexion :</p>
    <ul>
        <li>Email : {{ $user->email }}</li>
        <li>Mot de passe : {{ $password }}</li>
    </ul>

    <p>Pour des raisons de sécurité, un code d'authentification vous a été envoyé par SMS.</p>
    <p>Ce code devra être saisi après chaque connexion.</p>
    
    <p>Nous vous recommandons de changer votre mot de passe dès votre première connexion.</p>
    
    <p>Cordialement,<br>
    L'équipe de votre banque</p>
</body>
</html>