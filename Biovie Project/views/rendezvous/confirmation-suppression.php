<h1>Supprimer le rendez-vous</h1>

<p>
    Voulez-vous vraiment supprimer ce rendez-vous ?
</p>

<form method="POST" action="index.php?action=supprimer-rendezvous&id=<?= (int) $rendezVous['id_rendez_vous'] ?>">

    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(genererTokenCSRF()) ?>">

    <button type="submit">Oui, supprimer</button>

</form>

<p>
    <a href="index.php?action=rendezvous&id=<?= (int) $rendezVous['id_rendez_vous'] ?>">
        Annuler
    </a>
</p>