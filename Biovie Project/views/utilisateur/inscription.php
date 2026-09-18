<?php
$csrfToken = genererTokenCSRF();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <base href="/">
    <title>Créer un compte</title>
</head>
<body>

<h1>Créer un compte</h1>

<form method="POST" action="/inscription">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken) ?>"
    >

    <label for="nom">Nom :</label>
    <input
        type="text"
        id="nom"
        name="nom"
        required
    >

    <br><br>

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

    <label for="confirmation">Confirmer le mot de passe :</label>
    <input
        type="password"
        id="confirmation"
        name="confirmation"
        required
    >

    <br><br>

    <button type="submit">Créer mon compte</button>

</form>

<p>
    <a href="/connexion">J'ai déjà un compte</a>
</p>

</body>
</html>