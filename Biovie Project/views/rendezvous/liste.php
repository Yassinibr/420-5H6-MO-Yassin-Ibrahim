<h1>Liste des rendez-vous</h1>

<?php if (empty($rendezVous)): ?>

    <p>Aucun rendez-vous.</p>

<?php else: ?>

    <?php foreach ($rendezVous as $rv): ?>

        <div>
            <h2><?= htmlspecialchars($rv['nom_service']) ?></h2>

            <p>
                Client :
                <?= htmlspecialchars($rv['prenom_client']) ?>
                <?= htmlspecialchars($rv['nom__client']) ?>
            </p>

            <p>
                Coiffeuse :
                <?= htmlspecialchars($rv['prenom_coiffeuse']) ?>
                <?= htmlspecialchars($rv['nom_coiffeuse']) ?>
            </p>

            <p>
                Date : <?= htmlspecialchars($rv['date']) ?>
            </p>

            <p>
                Heure : <?= htmlspecialchars($rv['heure']) ?>
            </p>

            <p>
                Prix : <?= htmlspecialchars($rv['prix_service']) ?> $
            </p>

            <p>
                Statut : <?= htmlspecialchars($rv['statut']) ?>
            </p>

            <a href="index.php?action=rendezvous&id=<?= (int) $rv['id_rendez_vous'] ?>">
                Voir le détail
            </a>
            
            <hr>

        </div>

    <?php endforeach; ?>

<?php endif; ?>