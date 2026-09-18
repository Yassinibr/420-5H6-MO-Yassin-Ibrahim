<h1>Créer un rendez-vous</h1>

<form method="POST" action="index.php?action=ajouter-rendez-vous">

    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(genererTokenCSRF()) ?>">

    <label for="date">Date :</label>
    <input type="date" id="date" name="date" required>

    <br><br>

    <label for="heure">Heure :</label>
    <input type="time" id="heure" name="heure" required>

    <br><br>

    <label for="id_client">Client :</label>
    <input type="number" id="id_client" name="id_client" required>

    <br><br>

    <label for="id_coiffeuse">Coiffeuse :</label>
    <input type="number" id="id_coiffeuse" name="id_coiffeuse" required>

    <br><br>

    <label for="id_service">Service :</label>
    <input type="number" id="id_service" name="id_service" required>

    <br><br>

    <button type="submit">Créer le rendez-vous</button>

</form>

<p>
    <a href="index.php?action=rendezvous">
        Retour à la liste
    </a>
</p>