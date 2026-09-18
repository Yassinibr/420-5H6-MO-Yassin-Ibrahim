<h1>Détail du rendez-vous</h1>

<h2><?= htmlspecialchars($rendezVous['nom_service']) ?></h2>

<p>
    <strong>Client :</strong>
    <?= htmlspecialchars($rendezVous['prenom_client']) ?>
    <?= htmlspecialchars($rendezVous['nom__client']) ?>
</p>

<p>
    <strong>Email :</strong>
    <?= htmlspecialchars($rendezVous['email_client']) ?>
</p>

<p>
    <strong>Coiffeuse :</strong>
    <?= htmlspecialchars($rendezVous['prenom_coiffeuse']) ?>
    <?= htmlspecialchars($rendezVous['nom_coiffeuse']) ?>
</p>

<p>
    <strong>Spécialité :</strong>
    <?= htmlspecialchars($rendezVous['specialite']) ?>
</p>

<p>
    <strong>Date :</strong>
    <?= htmlspecialchars($rendezVous['date']) ?>
</p>

<p>
    <strong>Heure :</strong>
    <?= htmlspecialchars($rendezVous['heure']) ?>
</p>

<p>
    <strong>Durée :</strong>
    <?= htmlspecialchars($rendezVous['duree']) ?>
</p>

<p>
    <strong>Prix :</strong>
    <?= htmlspecialchars($rendezVous['prix_service']) ?> $
</p>

<p>
    <strong>Statut :</strong>
    <?= htmlspecialchars($rendezVous['statut']) ?>
</p>

<p>
    <strong>Description :</strong>
    <?= htmlspecialchars($rendezVous['description_service']) ?>
</p>

<a href="index.php?action=modifier-rendezvous&id=<?= htmlspecialchars($rendezVous['id_rendez_vous']) ?>">
    Modifier le rendez-vous
</a>

<br><br>

<a href="index.php?action=rendezvous">Retour à la liste</a>