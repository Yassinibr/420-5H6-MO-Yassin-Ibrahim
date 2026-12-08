@extends('layouts.app')

@section('titre', __('app.nav.recits'))

@section('contenu')
    <h1>Récits utilisateurs</h1>

    <h2>US-01 – Réserver un rendez-vous</h2>
    <p>
        <strong>En tant que</strong> client du salon,
        <strong>je veux</strong> réserver un créneau de coiffure en choisissant le coiffeur et le type de soin,
        <strong>afin de</strong> planifier mon rendez-vous rapidement sans avoir à téléphoner au salon.
    </p>
    <p><strong>Statut : Complété</strong> (chapitre 7, Laravel)</p>
    <p>Critères d'acceptation :</p>
    <ul>
        <li>Le système vérifie qu'un créneau avec une même coiffeuse n'est pas déjà réservé.</li>
        <li>L'utilisateur reçoit les informations de sa réservation, incluant la date et le tarif du service.</li>
        <li>Un formulaire permet de créer un rendez-vous.</li>
    </ul>
    <p>Critères ajoutés au chapitre 7 pour compléter le CRUD :</p>
    <ul>
        <li>La liste des rendez-vous est paginée et affiche la date, l'heure, le client, la coiffeuse, le service et le tarif.</li>
        <li>Un formulaire prérempli permet de modifier un rendez-vous, avec la même vérification du créneau.</li>
        <li>Un rendez-vous peut être supprimé après confirmation.</li>
        <li>Un rendez-vous annulé n'est pas affiché.</li>
    </ul>
    <p>Critères ajoutés au chapitre 8 :</p>
    <ul>
        <li>Le client peut joindre une photo d'inspiration facultative (JPG, PNG ou WebP, 4 Mo au maximum), visible dans le détail.</li>
        <li>La photo peut être remplacée ou supprimée seule, sans supprimer le rendez-vous.</li>
        <li>Une recherche par client, coiffeuse ou service affiche au plus 8 rendez-vous, avec un lien vers leur détail.</li>
        <li>L'interface est offerte en français et en anglais.</li>
    </ul>
    <p>Critères ajoutés au chapitre 9 :</p>
    <ul>
        <li>Il faut être connecté pour réserver; le rendez-vous appartient au compte connecté.</li>
        <li>Le client voit ses rendez-vous dans Mon compte, et seulement les siens.</li>
        <li>Seul le client propriétaire peut modifier son rendez-vous; un autre compte reçoit 403.</li>
        <li>Le gérant consulte l'agenda de tous les rendez-vous et la recherche; un client y reçoit 403.</li>
    </ul>

    <h2>US-02 – Filtrer les produits</h2>
    <p>
        <strong>En tant que</strong> acheteur en ligne,
        <strong>je veux</strong> filtrer la boutique de produits par type de cheveux,
        <strong>afin de</strong> trouver rapidement un produit adapté à mes besoins.
    </p>
    <p><strong>Statut : Complété</strong> (projet final, page Vue « <a href="{{ route('boutique') }}">Boutique</a> »)</p>
    <p>Critères d'acceptation :</p>
    <ul>
        <li>La boutique est publique et affiche le nom, la description, le type de cheveux, le prix et la disponibilité de chaque produit.</li>
        <li>Un filtre permet de choisir un type de cheveux; il affiche les produits de ce type et ceux qui conviennent à tous.</li>
        <li>Le filtre choisi reste après une actualisation de la page.</li>
        <li>La page indique clairement le chargement, l'absence de produit et une erreur de chargement.</li>
    </ul>

    <h2>US-03 – Mettre à jour le stock</h2>
    <p>
        <strong>En tant que</strong> gestionnaire du salon,
        <strong>je veux</strong> mettre à jour la quantité en stock d'un produit capillaire,
        <strong>afin de</strong> éviter de vendre des articles qui sont en rupture de stock.
    </p>
    <p><strong>Statut : Complété</strong> (projet final)</p>
    <p>Critères d'acceptation :</p>
    <ul>
        <li>Seul le gérant peut ouvrir la gestion du stock et enregistrer une quantité; un client reçoit 403.</li>
        <li>La quantité doit être un entier de 0 à 9999; une valeur invalide est refusée et le stock reste inchangé.</li>
        <li>Un produit dont le stock est à 0 s'affiche « Rupture de stock » dans la boutique.</li>
    </ul>
@endsection
