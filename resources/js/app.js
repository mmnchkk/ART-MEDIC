

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import '../css/lightbox.css';
import { initLightbox } from './lightbox';

window.Alpine = Alpine;

Alpine.plugin(collapse);
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLightbox);
} else {
    initLightbox();
}
