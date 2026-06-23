// SalingRasa App JS

// Prevent pull-to-refresh on mobile (native app feel)
document.addEventListener('touchmove', function(e) {
    if (document.scrollingElement.scrollTop === 0 && e.touches[0].clientY > 0) {
        // Allow normal scroll
    }
}, { passive: true });

// Smooth scroll to top when tapping active nav item
document.addEventListener('click', function(e) {
    const navItem = e.target.closest('.nav-item.active');
    if (navItem) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});
