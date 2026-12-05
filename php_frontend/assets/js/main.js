
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const menuToggle = document.getElementById("menuToggle");
    const sidebarClose = document.getElementById("sidebarClose");
    const overlay = document.getElementById("sidebarOverlay");

    function openSidebar() {
        if (!sidebar || !overlay) return;

        sidebar.classList.add("sidebar-open");
        overlay.classList.add("overlay-visible");
        document.body.classList.add("menu-open");
    }

    function closeSidebar() {
        if (!sidebar || !overlay) return;

        sidebar.classList.remove("sidebar-open");
        overlay.classList.remove("overlay-visible");
        document.body.classList.remove("menu-open");
    }

    if (menuToggle) {
        menuToggle.addEventListener("click", openSidebar);
    }

    if (sidebarClose) {
        sidebarClose.addEventListener("click", closeSidebar);
    }

    if (overlay) {
        overlay.addEventListener("click", closeSidebar);
    }

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeSidebar();
        }
    });

    window.addEventListener("resize", function () {
        if (window.innerWidth > 900) {
            closeSidebar();
        }
    });

    // Close mobile navigation after selecting a page
    if (sidebar) {
        sidebar.querySelectorAll(".nav-link").forEach(function (link) {
            link.addEventListener("click", closeSidebar);
        });
    }
});
