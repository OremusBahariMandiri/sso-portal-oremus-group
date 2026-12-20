import './bootstrap';

// Sidebar admin: di layar lebar diringkas jadi ikon (pilihannya diingat browser),
// di layar kecil dibuka dan ditutup sebagai laci.
const sidebarToggle = document.getElementById('sidebarToggle');
if (sidebarToggle) {
    const sidebar = document.getElementById('appSidebar');
    const root = document.documentElement;
    const wide = window.matchMedia('(min-width: 901px)');
    const sync = () => sidebarToggle.setAttribute('aria-expanded',
        String(wide.matches ? !root.classList.contains('sidebar-mini') : sidebar.classList.contains('is-open')));

    sidebarToggle.addEventListener('click', () => {
        if (wide.matches) {
            const mini = root.classList.toggle('sidebar-mini');
            try { localStorage.setItem('sidebar-mini', mini ? '1' : '0'); } catch (e) { /* penyimpanan diblokir */ }
        } else {
            sidebar.classList.toggle('is-open');
        }
        sync();
    });
    // Laci menutupi tombolnya, jadi harus bisa ditutup lewat area di luarnya atau Escape
    const closeDrawer = () => { sidebar.classList.remove('is-open'); sync(); };
    document.addEventListener('click', (e) => {
        if (! sidebar.contains(e.target) && ! sidebarToggle.contains(e.target)) closeDrawer();
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDrawer(); });
    wide.addEventListener('change', sync);
    sync();
}
