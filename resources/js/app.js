import flatpickr from 'flatpickr';

// Expose flatpickr used by PowerGrid filters
window.flatpickr = flatpickr;

// Do not import Livewire/Alpine here — Flux handles that.
// Import PowerGrid eagerly so it can hook into Alpine before initialization.
import '../../vendor/power-components/livewire-powergrid/dist/powergrid';

// Alpine and Livewire are initialized by Flux components
// PowerGrid needs to be loaded beforehand to register its Alpine helpers
