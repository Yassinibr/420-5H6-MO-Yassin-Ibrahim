<script setup>
// US-02 : boutique filtrable par type de cheveux. Les données viennent de l'API publique GET /api/produits.
// Tout le contenu est affiché avec {{ }} : Vue échappe le HTML (jamais de v-html avec des données reçues).
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    api: { type: String, required: true },     // adresse de l'API (fournie par Laravel)
    types: { type: Object, required: true },   // { secs: 'Cheveux secs', ... } déjà traduits
    textes: { type: Object, required: true },  // textes traduits de la page
});

// État de la page : 'chargement', 'erreur' ou 'pret'.
const etat = ref('chargement');
const produits = ref([]);
const meta = ref(null);
const type = ref('');
const page = ref(1);
let controleur = null;

const formatPrix = new Intl.NumberFormat(document.documentElement.lang === 'en' ? 'en-CA' : 'fr-CA', {
    style: 'currency',
    currency: 'CAD',
});

const derniere = computed(() => meta.value?.last_page ?? 1);

// Le filtre et la page sont dans l'adresse (?type=secs&page=2) : ils restent après une actualisation.
function lireAdresse() {
    const params = new URLSearchParams(window.location.search);
    const t = params.get('type') ?? '';
    type.value = Object.hasOwn(props.types, t) ? t : '';
    page.value = Math.max(1, parseInt(params.get('page') ?? '1', 10) || 1);
}

function ecrireAdresse() {
    const params = new URLSearchParams();
    if (type.value) params.set('type', type.value);
    if (page.value > 1) params.set('page', String(page.value));
    const recherche = params.toString();
    window.history.pushState({}, '', window.location.pathname + (recherche ? `?${recherche}` : ''));
}

async function charger() {
    controleur?.abort(); // annule la requête précédente si le filtre change vite
    controleur = new AbortController();
    etat.value = 'chargement';

    try {
        const reponse = await axios.get(props.api, {
            params: { type: type.value || undefined, page: page.value },
            headers: { Accept: 'application/json' },
            signal: controleur.signal,
        });
        produits.value = reponse.data.data;
        meta.value = reponse.data.meta;
        etat.value = 'pret';
    } catch (erreur) {
        if (axios.isCancel(erreur)) return;
        etat.value = 'erreur';
    }
}

function choisirType(nouveau) {
    type.value = nouveau;
    page.value = 1;
    ecrireAdresse();
    charger();
}

function allerA(nouvellePage) {
    page.value = nouvellePage;
    ecrireAdresse();
    charger();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Boutons Précédent/Suivant du navigateur.
function surRetour() {
    lireAdresse();
    charger();
}

onMounted(() => {
    lireAdresse();
    charger();
    window.addEventListener('popstate', surRetour);
});

onBeforeUnmount(() => {
    window.removeEventListener('popstate', surRetour);
    controleur?.abort();
});
</script>

<template>
    <section class="boutique">
        <div class="filtres" role="group" :aria-label="textes.filtre">
            <button type="button" class="filtre" :aria-pressed="type === ''" @click="choisirType('')">
                {{ textes.tous }}
            </button>
            <button
                v-for="(libelle, code) in types"
                :key="code"
                type="button"
                class="filtre"
                :aria-pressed="type === code"
                @click="choisirType(code)"
            >
                {{ libelle }}
            </button>
        </div>

        <p v-if="etat === 'chargement'" class="etat etat--chargement" role="status" aria-live="polite">
            {{ textes.chargement }}
        </p>

        <div v-else-if="etat === 'erreur'" class="message message--erreur" role="alert">
            <p>{{ textes.erreur }}</p>
            <button type="button" class="bouton" @click="charger">{{ textes.reessayer }}</button>
        </div>

        <p v-else-if="produits.length === 0" class="etat etat--vide" role="status">
            {{ textes.vide }}
        </p>

        <template v-else>
            <ul class="cartes produits">
                <li v-for="produit in produits" :key="produit.id" class="carte produit" :class="{ 'produit--rupture': !produit.en_stock }">
                    <h3>{{ produit.nom }}</h3>
                    <p>{{ produit.description }}</p>
                    <p class="carte__details">
                        {{ produit.type_cheveux ? produit.type_libelle : textes.pour_tous }}
                    </p>
                    <p class="produit__bas">
                        <strong>{{ formatPrix.format(produit.prix) }}</strong>
                        <span class="pastille" :class="produit.en_stock ? 'pastille--stock' : 'pastille--rupture'">
                            {{ produit.en_stock ? textes.en_stock : textes.rupture }}
                        </span>
                    </p>
                </li>
            </ul>

            <nav v-if="derniere > 1" class="pagination-vue" aria-label="Pagination">
                <button type="button" class="bouton" :disabled="page <= 1" @click="allerA(page - 1)">
                    {{ textes.precedent }}
                </button>
                <span>{{ textes.page.replace(':courante', page).replace(':derniere', derniere) }}</span>
                <button type="button" class="bouton" :disabled="page >= derniere" @click="allerA(page + 1)">
                    {{ textes.suivant }}
                </button>
            </nav>
        </template>
    </section>
</template>
