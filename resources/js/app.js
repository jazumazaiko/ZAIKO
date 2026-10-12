import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Global Welcome store.
 *
 * - `sidebarOpen`  → driven by <x-ui.navbar> (hamburger) and <x-ui.sidebar>
 * - `theme`        → 'light' | 'dark', persisted to localStorage
 *
 * Read/write from any Alpine expression: $store.welcome.toggleSidebar()
 */
Alpine.store('welcome', {
    sidebarOpen: false,

    theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',

    /* ------------------------------ sidebar ------------------------------ */
    toggleSidebar() {
        this.sidebarOpen = !this.sidebarOpen;
    },
    openSidebar() {
        this.sidebarOpen = true;
    },
    closeSidebar() {
        this.sidebarOpen = false;
    },

    /* ------------------------------- theme ------------------------------- */
    setTheme(value) {
        this.theme = value;
        document.documentElement.classList.toggle('dark', value === 'dark');
        localStorage.setItem('theme', value);
    },
    toggleTheme() {
        this.setTheme(this.theme === 'dark' ? 'light' : 'dark');
    },
});

Alpine.start();