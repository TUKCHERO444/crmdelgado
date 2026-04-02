/**
 * Main CRM Scripts - Modern Interactivity
 */
document.addEventListener('DOMContentLoaded', () => {
    // Subtle entry animation
    const container = document.querySelector('.auth-container');
    if (container) {
        container.style.opacity = '0';
        container.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            container.style.transition = 'all 0.6s cubic-bezier(0.22, 1, 0.36, 1)';
            container.style.opacity = '1';
            container.style.transform = 'translateY(0)';
        }, 100);
    }

    // Ripple effect on interaction (just as a placeholder)
    console.log('CRM Delgado loaded successfully.');
});
