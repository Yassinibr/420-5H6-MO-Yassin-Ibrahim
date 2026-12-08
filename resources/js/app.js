import './bootstrap';
import { createApp } from 'vue';
import Boutique from './components/Boutique.vue';

// Monte le composant Boutique seulement sur la page qui contient #boutique.
const element = document.getElementById('boutique');

if (element) {
    createApp(Boutique, {
        api: element.dataset.api,
        types: JSON.parse(element.dataset.types),
        textes: JSON.parse(element.dataset.textes),
    }).mount(element);
}
