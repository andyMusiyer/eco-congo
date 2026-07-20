/**
 * Logique JavaScript Vanilla pour le Dashboard Premium
 * Ne dépend d'aucune librairie externe, performances maximales.
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // Sélecteurs d'éléments de structure
    const sidebar = document.getElementById('appSidebar');
    const desktopToggle = document.getElementById('desktopMenuBtn');
    const mobileToggle = document.getElementById('mobileMenuBtn');
    const overlay = document.getElementById('sidebarOverlay');
    
    /**
     * 1. Gestion de la Sidebar sur Desktop (Collapse / Expand)
     */
    if (desktopToggle && sidebar) {
        desktopToggle.addEventListener('click', () => {
            // Bascule la classe "collapsed"
            sidebar.classList.toggle('collapsed');
            
            // Mise à jour de l'accessibilité
            const isCollapsed = sidebar.classList.contains('collapsed');
            desktopToggle.setAttribute('aria-expanded', !isCollapsed);
        });
    }

    /**
     * 2. Gestion de la Sidebar sur Mobile (Offcanvas)
     */
    const openMobileMenu = () => {
        sidebar.classList.remove('collapsed'); // Reset éventuel état desktop
        sidebar.classList.add('offcanvas-active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden'; // Empêche le scroll en arrière-plan
        mobileToggle.setAttribute('aria-expanded', 'true');
    };

    const closeMobileMenu = () => {
        sidebar.classList.remove('offcanvas-active');
        overlay.classList.add('removing'); // Permet l'animation de sortie
        
        setTimeout(() => {
            overlay.classList.remove('active', 'removing');
            document.body.style.overflow = '';
        }, 250); // Correspond à la durée de la transition CSS
        
        mobileToggle.setAttribute('aria-expanded', 'false');
    };

    if (mobileToggle && sidebar && overlay) {
        mobileToggle.addEventListener('click', openMobileMenu);
        overlay.addEventListener('click', closeMobileMenu);
    }

    /**
     * 3. Gestion du redimensionnement d'écran
     * Assure un comportement propre lors du passage de Mobile à Desktop
     */
    window.addEventListener('resize', () => {
        const isDesktop = window.innerWidth > 767.98;
        
        if (isDesktop && sidebar.classList.contains('offcanvas-active')) {
            // Si on repasse sur Desktop, on nettoie l'état offcanvas
            closeMobileMenu();
        }
    });

    /**
     * 4. Accessibilité : Navigation au clavier (Échap pour fermer le menu mobile)
     */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('offcanvas-active')) {
            closeMobileMenu();
        }
    });
});