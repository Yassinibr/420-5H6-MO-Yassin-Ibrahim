<?php

require_once 'config/connexion.php';
require_once 'models/RendezVous.php';

$rendezVous = getAllRendezVous($pdo);

echo '<pre>';
print_r($rendezVous);
echo '</pre>';