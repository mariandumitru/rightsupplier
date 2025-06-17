import './bootstrap';
import 'flowbite';

Livewire.hook('element.updated', (el, component) => {
    // We are adding a console.log to prove the hook is firing.
    console.log('Livewire element updated. Re-initializing Flowbite.');

    initFlowbite();
});
