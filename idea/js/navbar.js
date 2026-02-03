/**
 * Modern Navbar Functionality
 * Handles mobile menu toggle and submenu interactions
 */

(function() {
    function initNavbar() {
        const navbarToggler = document.getElementById('navbar-toggler');
        const navbarCollapse = document.getElementById('navbar-collapse');
        const navbarMenu = document.getElementById('primary-menu');

        if (!navbarToggler) {
            console.warn('Navbar toggler not found');
            return;
        }

        // Mobile Menu Toggle
        navbarToggler.addEventListener('click', function (e) {
            e.preventDefault();
            this.classList.toggle('active');
            navbarCollapse.classList.toggle('show');
        });

        // Close menu when clicking on a link
        if (navbarMenu) {
            const menuLinks = navbarMenu.querySelectorAll('a');
            menuLinks.forEach(link => {
                link.addEventListener('click', function () {
                    // Only close on mobile
                    if (window.innerWidth <= 768) {
                        navbarToggler.classList.remove('active');
                        navbarCollapse.classList.remove('show');
                    }
                });
            });
        }

        // Handle menu items with children (submenus)
        const menuItemsWithChildren = document.querySelectorAll('.navbar-menu .menu-item-has-children');
        
        menuItemsWithChildren.forEach(item => {
            const link = item.querySelector('> a');
            const submenu = item.querySelector('> ul');

            if (link && submenu) {
                // Mobile: toggle submenu on click
                if (window.innerWidth <= 768) {
                    link.addEventListener('click', function (e) {
                        if (submenu.classList.contains('show')) {
                            e.preventDefault();
                            submenu.classList.remove('show');
                            item.classList.remove('active');
                        } else {
                            e.preventDefault();
                            submenu.classList.add('show');
                            item.classList.add('active');
                        }
                    });
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', debounce(function () {
            if (window.innerWidth > 768) {
                navbarToggler.classList.remove('active');
                navbarCollapse.classList.remove('show');
            }
        }, 250));
    }

    // Debounce function for resize event
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNavbar);
    } else {
        initNavbar();
    }
})();
