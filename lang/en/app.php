<?php

// Interface text in English. The same keys exist in lang/fr/app.php.
// User-entered content (names, services, descriptions) is not translated.

return [
    'nom_salon' => 'Biovie Hair & Care',

    'nav' => [
        'rendez_vous' => 'Appointments',
        'reserver' => 'Book',
        'recits' => 'User stories',
        'langue' => 'Language',
        'changer' => 'Change',
    ],

    'rdv' => [
        'liste' => 'Appointments',
        'aucun' => 'No appointments yet.',
        'premier' => 'Book a first appointment',
        'date' => 'date',
        'heure' => 'time',
        'client' => 'client',
        'coiffeuse' => 'hairdresser',
        'service' => 'service',
        'tarif' => 'Price',
        'statut' => 'Status',
        'duree' => 'Duration',
        'minutes' => ':n min',
        'detail_titre' => 'Appointment on :date at :heure',
        'detail' => 'Appointment details',
        'reserver_titre' => 'Book an appointment',
        'modifier_titre' => 'Edit the appointment',
        'bouton_reserver' => 'Book',
        'bouton_enregistrer' => 'Save changes',
        'modifier' => 'Edit',
        'supprimer' => 'Delete',
        'confirmer_suppression' => 'Delete this appointment?',
        'retour' => 'Back to the list',
        'annuler' => 'Cancel',
        'choisir' => '-- Choose --',
        'erreurs_titre' => 'The appointment was not saved:',
        'cree' => 'The appointment has been booked.',
        'modifie' => 'The appointment has been updated.',
        'supprime' => 'The appointment has been deleted.',
    ],

    'photo' => [
        'label' => 'inspiration photo',
        'titre' => 'Inspiration photo',
        'aide' => 'Optional. JPG, PNG or WebP image, 4 MB maximum.',
        'aide_remplacer' => 'Choose a new image to replace the current photo. Otherwise, it is kept.',
        'aucune' => 'No inspiration photo.',
        'alt' => 'Inspiration photo of the desired hairstyle',
        'supprimer' => 'Delete the photo',
        'confirmer_suppression' => 'Delete only the photo? The appointment will be kept.',
        'supprimee' => 'The inspiration photo has been deleted. The appointment is kept.',
    ],

    'recherche' => [
        'label' => 'Search appointments',
        'placeholder' => 'Client, hairdresser or service (e.g. julie coloration)',
        'bouton' => 'Search',
        'aide' => 'Enter 2 to 50 characters. Each word must match the client, the hairdresser or the service.',
        'chargement' => 'Searching…',
        'aucun' => 'No appointment matches this search.',
        'erreur' => 'The search failed. Please try again.',
        'resultats' => 'Results (8 maximum)',
        'terme_requis' => 'Enter a search term.',
        'terme_longueur' => 'The search term must contain 2 to 50 characters.',
    ],

    'validation' => [
        'required' => 'The :attribute field is required.',
        'integer' => 'The :attribute field is invalid.',
        'exists' => 'The selected :attribute does not exist.',
        'date_format' => 'The date must use the YYYY-MM-DD format.',
        'date_passee' => 'The date cannot be in the past.',
        'heure_format' => 'The time must use the HH:MM format.',
        'creneau_pris' => 'This hairdresser already has an appointment at this date and time.',
        'photo_type' => 'The inspiration photo must be a JPG, PNG or WebP image.',
        'photo_taille' => 'The inspiration photo must not be larger than 4 MB.',
    ],
];
