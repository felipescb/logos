import flatpickr from 'flatpickr';
import TomSelect from 'tom-select';

// Expose flatpickr used by PowerGrid filters
window.flatpickr = flatpickr;
window.TomSelect = TomSelect;

// Do not import Livewire/Alpine here — Flux handles that.
// Import PowerGrid eagerly so it can hook into Alpine before initialization.
import '../../vendor/power-components/livewire-powergrid/resources/js/powergrid.js';

// Alpine and Livewire are initialized by Flux components
// PowerGrid needs to be loaded beforehand to register its Alpine helpers
