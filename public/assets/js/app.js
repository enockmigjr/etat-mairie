/**
 * État Civil — Mairie de Cotonou
 * JavaScript principal
 */
document.addEventListener('DOMContentLoaded', () => {
    // ── Sidebar toggle mobile ───────────────────────
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    const sidebarClose = document.getElementById('sidebarClose');

    if (menuToggle) {
        menuToggle.addEventListener('click', () => sidebar?.classList.toggle('open'));
    }
    if (sidebarClose) {
        sidebarClose.addEventListener('click', () => sidebar?.classList.remove('open'));
    }

    // Fermer sidebar en cliquant dehors
    document.addEventListener('click', (e) => {
        if (sidebar?.classList.contains('open') && !sidebar.contains(e.target) && e.target !== menuToggle) {
            sidebar.classList.remove('open');
        }
    });

    // ── Auto-dismiss flash messages ─────────────────
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s, transform 0.3s';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // ── Confirmation sur les actions destructives ───
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });
});
