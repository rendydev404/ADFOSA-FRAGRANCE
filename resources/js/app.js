import './bootstrap';

// Modal handling
const modalHandlers = {
    showModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            // Remove any existing modals
            document.querySelectorAll('.modal-wrapper:not(.hidden)').forEach(m => {
                m.classList.add('hidden');
                m.setAttribute('aria-hidden', 'true');
            });
            
            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
    },
    
    hideModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    },
    
    init() {
        // Close modal when clicking outside
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-backdrop')) {
                const modal = e.target.closest('.modal-wrapper');
                if (modal) {
                    this.hideModal(modal.id);
                }
            }
        });

        // Close modal with escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.querySelector('.modal-wrapper:not(.hidden)');
                if (modal) {
                    this.hideModal(modal.id);
                }
            }
        });
    }
};

// Make modal handlers globally available
window.modalHandlers = modalHandlers;

// Initialize modal handlers
document.addEventListener('DOMContentLoaded', () => {
    modalHandlers.init();
});

// Simple flash message handling
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide flash messages after 3 seconds
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');
    
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 3000);
    }
    
    if (errorMessage) {
        setTimeout(() => {
            errorMessage.style.display = 'none';
        }, 3000);
    }
});

// Simple modal handling for custom modals
document.addEventListener('livewire:init', () => {
    Livewire.on('success', (message) => {
        console.log('Success:', message);
        // Show success message
        showFlashMessage(message, 'success');
    });
    
    Livewire.on('error', (message) => {
        console.error('Error:', message);
        // Show error message
        showFlashMessage(message, 'error');
    });
});

// Function to show flash messages
function showFlashMessage(message, type) {
    const existingMessage = document.querySelector(`.flash-${type}`);
    if (existingMessage) {
        existingMessage.remove();
    }
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-md flash-${type}`;
    messageDiv.style.backgroundColor = type === 'success' ? '#10b981' : '#ef4444';
    messageDiv.style.color = 'white';
    messageDiv.textContent = message;
    
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.style.display = 'none';
    }, 3000);
}

// Prevent modal backdrop clicks from closing modal unexpectedly
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-backdrop')) {
        e.stopPropagation();
    }
});

// Error handling
window.addEventListener('error', function(e) {
    // Handle general errors
    console.error('Application error:', e.message);
    showFlashMessage('Terjadi kesalahan. Silakan coba lagi.', 'error');
});

// Handle Livewire connection errors
document.addEventListener('livewire:init', () => {
    Livewire.on('error', (error) => {
        console.error('Livewire error:', error);
        showFlashMessage('Terjadi kesalahan. Silakan coba lagi.', 'error');
    });
    
    // Tangani error koneksi
    Livewire.on('request', (data) => {
        if (data.status === 500) {
            showFlashMessage('Terjadi kesalahan server. Silakan coba lagi.', 'error');
        }
    });
});

// Handle network errors
window.addEventListener('unhandledrejection', function(event) {
    console.error('Unhandled promise rejection:', event.reason);
    if (event.reason && event.reason.message && event.reason.message.includes('500')) {
        showFlashMessage('Server error. Please try again.', 'error');
    }
});
