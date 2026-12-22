import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import L from 'leaflet';

import 'leaflet/dist/leaflet.css';

// Alpine.js
window.Alpine = Alpine;

// Chart.js
window.Chart = Chart;

// Leaflet
window.L = L;

Alpine.start();

// Memberi tanda bahwa pustaka visualisasi sudah siap.
window.dispatchEvent(new Event('bpbd-libs-ready'));
