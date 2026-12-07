// Recherche asynchrone des rendez-vous : appelle la route JSON avec fetch
// et affiche les états chargement, aucun résultat, erreur et résultats.
(function () {
    const section = document.getElementById('recherche');
    if (!section) return;

    // La section est cachée dans le HTML : elle n'apparaît que si JavaScript fonctionne.
    section.hidden = false;

    const formulaire = section.querySelector('form');
    const champ = document.getElementById('terme');
    const etat = document.getElementById('recherche-etat');
    const liste = document.getElementById('recherche-resultats');
    const textes = section.dataset;

    let minuterie = null;
    let controleur = null;

    function afficherEtat(message, type) {
        etat.textContent = message;
        etat.className = 'recherche__etat' + (type ? ' recherche__etat--' + type : '');
    }

    function vider() {
        liste.replaceChildren();
    }

    async function rechercher() {
        const terme = champ.value.trim();
        vider();

        if (terme.length === 0) {
            afficherEtat('', null);
            return;
        }
        if (terme.length < 2 || terme.length > 50) {
            afficherEtat(textes.longueur, 'erreur');
            return;
        }

        // Annule la recherche précédente si l'utilisateur tape encore.
        if (controleur) controleur.abort();
        controleur = new AbortController();

        afficherEtat(textes.chargement, 'chargement');

        try {
            const reponse = await fetch(textes.url + '?q=' + encodeURIComponent(terme), {
                headers: { Accept: 'application/json' },
                signal: controleur.signal,
            });

            if (!reponse.ok) {
                // 422 : le serveur a refusé le terme; on affiche son message.
                const donnees = await reponse.json().catch(() => null);
                const message = donnees && donnees.errors && donnees.errors.q ? donnees.errors.q[0] : textes.erreur;
                afficherEtat(message, 'erreur');
                return;
            }

            const { resultats } = await reponse.json();

            if (resultats.length === 0) {
                afficherEtat(textes.aucun, 'vide');
                return;
            }

            afficherEtat('', null);
            for (const rdv of resultats) {
                const element = document.createElement('li');
                const lien = document.createElement('a');
                lien.href = rdv.url;
                // textContent : les données sont affichées comme du texte, jamais comme du HTML.
                lien.textContent = rdv.date + ' ' + rdv.heure + ' – ' + rdv.service;
                const details = document.createElement('span');
                details.textContent = rdv.client + ' · ' + rdv.coiffeuse;
                element.append(lien, details);
                liste.append(element);
            }
        } catch (erreur) {
            if (erreur.name === 'AbortError') return;
            afficherEtat(textes.erreur, 'erreur');
        }
    }

    // Recherche pendant la saisie, avec un court délai pour ne pas appeler le serveur à chaque touche.
    champ.addEventListener('input', function () {
        clearTimeout(minuterie);
        minuterie = setTimeout(rechercher, 300);
    });

    formulaire.addEventListener('submit', function (evenement) {
        evenement.preventDefault();
        clearTimeout(minuterie);
        rechercher();
    });
})();
