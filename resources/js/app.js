import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Force dark mode always
document.documentElement.classList.add('dark');

Alpine.start();
