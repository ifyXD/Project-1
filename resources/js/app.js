// Wait until DOM is fully loaded
document.addEventListener("DOMContentLoaded", () => {

    // ================================
    // SELECT ELEMENTS
    // ================================
    const toggleBtn = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    const header = document.querySelector('.dashboard-header');
    const content = document.querySelector('.dashboard-content');
    const profile = document.querySelector(".profile");
    const userContainer = document.querySelector(".table-usercontainer");


    // ================================
    // SIDEBAR TOGGLE (desktop + mobile)
    // - Desktop: toggle 'closed' (narrow sidebar)
    // - Mobile (<=360px): toggle 'mobile-open' (overlay sidebar with backdrop)
    // ================================
    const isTinyMobile = () => window.innerWidth <= 360;

    function removeBackdrop() {
        const existing = document.querySelector('.sidebar-backdrop');
        if (existing) { existing.remove(); }
        document.body.classList.remove('sidebar-open');
    }

    function addBackdrop() {
        removeBackdrop();
        const backdrop = document.createElement('div');
        backdrop.className = 'sidebar-backdrop';
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('mobile-open');
            removeBackdrop();
        });
        document.body.appendChild(backdrop);
        document.body.classList.add('sidebar-open');
    }

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            if (isTinyMobile()) {
                // Mobile overlay behavior
                sidebar.classList.toggle('mobile-open');
                if (sidebar.classList.contains('mobile-open')) {
                    addBackdrop();
                } else {
                    removeBackdrop();
                }
            } else {
                // Desktop collapse behavior
                sidebar.classList.toggle('closed');
                header?.classList.toggle('full');
                content?.classList.toggle('full');
                userContainer?.classList.toggle('full');
            }
        });

        // Ensure responsive cleanup on resize: remove mobile-open/backdrop when resizing to desktop
        window.addEventListener('resize', () => {
            if (!isTinyMobile()) {
                sidebar.classList.remove('mobile-open');
                removeBackdrop();
            }
        });
    }

    // ================================
    // PROFILE DROPDOWN
    // ================================
    if (profile) {
        profile.addEventListener("click", (e) => {
            e.stopPropagation();
            profile.classList.toggle("active");
        });

        // Close when clicking outside
        document.addEventListener("click", () => {
            profile.classList.remove("active");
        });
    }

});