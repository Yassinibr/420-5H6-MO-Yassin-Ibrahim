
<?php
    $csrfToken = genererTokenCSRF();
    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <base href="/">
        <title>Modifier un rendez-vous</title>
    </head>
    <body>

    <h1>Modifier le rendez-vous</h1>

    <form method="POST" action="/rendezvous-modifier/<?= htmlspecialchars($rendezVous['id_rendez_vous']) ?>">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken) ?>"
        >

        <label for="date">Date :</label>
        <input
            type="date"
            id="date"
            name="date"
            value="<?= htmlspecialchars($rendezVous['date']) ?>"
            required
        >

        <br><br>

        <label for="heure">Heure :</label>
        <input
            type="time"
            id="heure"
            name="heure"
            value="<?= htmlspecialchars($rendezVous['heure']) ?>"
            required
        >

        <br><br>

        <label for="id_coiffeuse">Coiffeuse :</label>
        <input
            type="number"
            id="id_coiffeuse"
            name="id_coiffeuse"
            value="<?= htmlspecialchars($rendezVous['id_coiffeuse'] ?? '') ?>"
            required
        >

        <br><br>

        <label for="id_service">Service :</label>
        <input
            type="number"
            id="id_service"
            name="id_service"
            value="<?= htmlspecialchars($rendezVous['id_service'] ?? '') ?>"
            required
        >

        <br><br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <br>

    <a href="/rendezvous/<?= htmlspecialchars($rendezVous['id_rendez_vous']) ?>">
        Annuler
    </a>

    </body>
</html>

