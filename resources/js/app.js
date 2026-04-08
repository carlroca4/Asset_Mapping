import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Modal handler for request modal
(function() {
    function showModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        
        // Optional: trap focus or prevent body scroll (can be enhanced later)
    }

    function hideModal(id = 'request-modal') {
        const modal = document.getElementById(id);
        if (!modal) return;
        
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
    }

    // Click events
    document.addEventListener('click', function(e) {
        // Open modal
        const openTrigger = e.target.closest('[data-modal-open]');
        if (openTrigger) {
            const modalId = openTrigger.getAttribute('data-modal-open') || 'request-modal';
            showModal(modalId);
            return;
        }

        // Close modal
        if (e.target.closest('[data-modal-close]') || e.target.matches('[data-modal-backdrop]')) {
            hideModal('request-modal');
        }
    });

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideModal('request-modal');
        }
    });
})();