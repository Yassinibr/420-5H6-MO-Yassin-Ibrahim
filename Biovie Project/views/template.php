<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <base href="/">
    <title>Biovie Coiffure & Soins</title>
</head>
<body>

<header>
    <h1>Biovie Coiffure & Soins</h1>

    <?php if (Authentification::estConnecte()): ?>

        <p>
            Bonjour <?= htmlspecialchars(Authentification::nomUtilisateur()) ?>
        </p>

        <a href="/deconnexion">Se déconnecter</a>

    <?php else: ?>

        <a href="/connexion">Se connecter</a>

    <?php endif; ?>
</header>

<nav>
    <a href="/">Accueil</a> |
    <a href="/rendezvous">Rendez-vous</a> |
    <a href="/inscription">Créer un compte</a>
</nav>

<main>
    <?= $contenu ?>
</main>

</body>
</html>