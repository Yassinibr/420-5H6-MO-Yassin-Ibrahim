<?php

// Textes de l'interface en français. Les mêmes clés existent dans lang/en/app.php.
// Les contenus saisis (noms, services, descriptions) ne sont pas traduits.

return [
    'nom_salon' => 'Biovie Coiffure & Soins',

    'nav' => [
        'rendez_vous' => 'Rendez-vous',
        'reserver' => 'Réserver',
        'recits' => 'Récits',
        'langue' => 'Langue',
        'changer' => 'Changer',
    ],

    'rdv' => [
        'liste' => 'Rendez-vous',
        'aucun' => 'Aucun rendez-vous pour le moment.',
        'premier' => 'Réserver un premier rendez-vous',
        'date' => 'date',
        'heure' => 'heure',
        'client' => 'client',
        'coiffeuse' => 'coiffeuse',
        'service' => 'service',
        'tarif' => 'Tarif',
        'statut' => 'Statut',
        'duree' => 'Durée',
        'minutes' => ':n min',
        'detail_titre' => 'Rendez-vous du :date à :heure',
        'detail' => 'Détail du rendez-vous',
        'reserver_titre' => 'Réserver un rendez-vous',
        'modifier_titre' => 'Modifier le rendez-vous',
        'bouton_reserver' => 'Réserver',
        'bouton_enregistrer' => 'Enregistrer les modifications',
        'modifier' => 'Modifier',
        'supprimer' => 'Supprimer',
        'confirmer_suppression' => 'Supprimer ce rendez-vous?',
        'retour' => 'Retour à la liste',
        'annuler' => 'Annuler',
        'choisir' => '-- Choisir --',
        'erreurs_titre' => 'Le rendez-vous n\'a pas été enregistré :',
        'cree' => 'Le rendez-vous a été réservé.',
        'modifie' => 'Le rendez-vous a été modifié.',
        'supprime' => 'Le rendez-vous a été supprimé.',
    ],

    'photo' => [
        'label' => 'photo d\'inspiration',
        'titre' => 'Photo d\'inspiration',
        'aide' => 'Facultatif. Image JPG, PNG ou WebP, 4 Mo au maximum.',
        'aide_remplacer' => 'Choisissez une nouvelle image pour remplacer la photo actuelle. Sinon, elle est conservée.',
        'aucune' => 'Aucune photo d\'inspiration.',
        'alt' => 'Photo d\'inspiration de la coiffure souhaitée',
        'supprimer' => 'Supprimer la photo',
        'confirmer_suppression' => 'Supprimer seulement la photo? Le rendez-vous sera conservé.',
        'supprimee' => 'La photo d\'inspiration a été supprimée. Le rendez-vous est conservé.',
    ],

    'recherche' => [
        'label' => 'Rechercher un rendez-vous',
        'placeholder' => 'Client, coiffeuse ou service (ex. : julie coloration)',
        'bouton' => 'Rechercher',
        'aide' => 'Entrez de 2 à 50 caractères. Chaque mot doit correspondre au client, à la coiffeuse ou au service.',
        'chargement' => 'Recherche en cours…',
        'aucun' => 'Aucun rendez-vous ne correspond à cette recherche.',
        'erreur' => 'La recherche a échoué. Réessayez.',
        'resultats' => 'Résultats (8 au maximum)',
        'terme_requis' => 'Entrez un terme de recherche.',
        'terme_longueur' => 'Le terme de recherche doit contenir de 2 à 50 caractères.',
    ],

    'validation' => [
        'required' => 'Le champ :attribute est obligatoire.',
        'integer' => 'Le champ :attribute est invalide.',
        'exists' => 'Le champ :attribute choisi n\'existe pas.',
        'date_format' => 'La date doit avoir le format AAAA-MM-JJ.',
        'date_passee' => 'La date ne peut pas être dans le passé.',
        'heure_format' => 'L\'heure doit avoir le format HH:MM.',
        'creneau_pris' => 'Cette coiffeuse a déjà un rendez-vous à cette date et cette heure.',
        'photo_type' => 'La photo d\'inspiration doit être une image JPG, PNG ou WebP.',
        'photo_taille' => 'La photo d\'inspiration ne doit pas dépasser 4 Mo.',
    ],
];
