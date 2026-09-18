<?php
$csrfToken = genererTokenCSRF();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <base href="/">
    <title>Connexion</title>
</head>
<body>

<h1>Connexion</h1>

<form method="POST" action="/connexion">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken) ?>"
    >

    <label for="identifiant">Identifiant :</label>
    <input
        type="text"
        id="identifiant"
        name="identifiant"
        required
    >

    <br><br>

    <label for="mot_de_passe">Mot de passe :</label>
    <input
        type="password"
        id="mot_de_passe"
        name="mot_de_passe"
        required
    >

    <br><br>

    <button type="submit">Se connecter</button>

</form>

<p>
    <a href="/inscription">Créer un compte</a>
</p>

</body>
</html>