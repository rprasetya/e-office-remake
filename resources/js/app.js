import './bootstrap';
import Alpine from 'alpinejs';
import '@tabler/icons-webfont/dist/tabler-icons.min.css';

if ('paintWorklet' in CSS) {
    CSS.paintWorklet.addModule('/js/squircle.js');
}

window.Alpine = Alpine;
Alpine.start();