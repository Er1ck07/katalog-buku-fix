<nav class="fixed top-0 left-0 right-0 z-50 glass-card border-b border-[var(--galaxy-border)] mx-4 mt-4 rounded-xl" role="navigation" aria-label="Main navigation">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Brand -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2" aria-label="Galaxy Katalog Home">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, var(--galaxy-nebula-1), var(--galaxy-nebula-2));">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-[var(--galaxy-nebula-1)] to-[var(--galaxy-nebula-2)] bg-clip-text text-transparent">
                        Galaxy Katalog
                    </span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[var(--galaxy-nebula-1)] text-white shadow-[0_4px_14px_-2px_var(--galaxy-glow-primary)]' : 'text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)]' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 inline mr-1"></i> Dashboard
                </a>

                <a href="{{ route('products.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('products.*') ? 'bg-[var(--galaxy-nebula-2)] text-white shadow-[0_4px_14px_-2px_var(--galaxy-glow-secondary)]' : 'text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)]' }}">
                    <i data-lucide="package" class="w-4 h-4 inline mr-1"></i> Produk
                </a>

                <a href="{{ route('books.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('books.*') ? 'bg-[var(--galaxy-nebula-3)] text-white shadow-[0_4px_14px_-2px_var(--galaxy-glow-accent)]' : 'text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)]' }}">
                    <i data-lucide="book-open" class="w-4 h-4 inline mr-1"></i> Buku
                </a>

                <a href="{{ route('karyawan.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('karyawan.*') ? 'bg-[var(--galaxy-nebula-5)] text-white shadow-[0_4px_14px_-2px_rgba(16,185,129,0.4)]' : 'text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)]' }}">
                    <i data-lucide="users" class="w-4 h-4 inline mr-1"></i> Karyawan
                </a>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center gap-3">
                <!-- Theme Toggle -->
                <button onclick="toggleTheme()"
                        class="p-2 rounded-lg text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)] transition-colors"
                        aria-label="Toggle theme"
                        title="Toggle theme">
                    <i data-lucide="sun" class="w-5 h-5 hidden" id="sun-icon"></i>
                    <i data-lucide="moon" class="w-5 h-5" id="moon-icon"></i>
                </button>

                <!-- Mobile Menu Button -->
                <button @click="open = !open"
                        class="md:hidden p-2 rounded-lg text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)] transition-colors"
                        aria-label="Toggle menu"
                        aria-expanded="false"
                        aria-controls="mobile-menu">
                    <i data-lucide="menu" class="w-5 h-5" id="menu-open"></i>
                    <i data-lucide="x" class="w-5 h-5 hidden" id="menu-close"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" class="md:hidden overflow-hidden pb-4" id="mobile-menu" role="navigation" aria-label="Mobile navigation">
            <div class="flex flex-col gap-1 px-4">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[var(--galaxy-nebula-1)] text-white' : 'text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)]' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 inline mr-2"></i> Dashboard
                </a>
                <a href="{{ route('products.index') }}"
                   class="px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('products.*') ? 'bg-[var(--galaxy-nebula-2)] text-white' : 'text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)]' }}">
                    <i data-lucide="package" class="w-4 h-4 inline mr-2"></i> Produk
                </a>
                <a href="{{ route('books.index') }}"
                   class="px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('books.*') ? 'bg-[var(--galaxy-nebula-3)] text-white' : 'text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)]' }}">
                    <i data-lucide="book-open" class="w-4 h-4 inline mr-2"></i> Buku
                </a>
                <a href="{{ route('karyawan.index') }}"
                   class="px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('karyawan.*') ? 'bg-[var(--galaxy-nebula-5)] text-white' : 'text-[var(--galaxy-text-secondary)] hover:text-[var(--galaxy-text-primary)] hover:bg-[var(--galaxy-bg-tertiary)]' }}">
                    <i data-lucide="users" class="w-4 h-4 inline mr-2"></i> Karyawan
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
    // Theme icons toggle
    document.addEventListener('DOMContentLoaded', () => {
        const html = document.documentElement;
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');

        function updateIcons() {
            const isDark = html.getAttribute('data-theme') === 'dark';
            if (sunIcon && moonIcon) {
                sunIcon.classList.toggle('hidden', isDark);
                moonIcon.classList.toggle('hidden', !isDark);
            }
        }

        updateIcons();

        // Watch for theme changes
        const observer = new MutationObserver(updateIcons);
        observer.observe(html, { attributes: true, attributeFilter: ['data-theme'] });
    });

    // Mobile menu icons toggle
    document.addEventListener('alpine:init', () => {
        Alpine.data('navbar', () => ({
            open: false,
            init() {
                this.$watch('open', (value) => {
                    const openIcon = document.getElementById('menu-open');
                    const closeIcon = document.getElementById('menu-close');
                    if (openIcon && closeIcon) {
                        openIcon.classList.toggle('hidden', value);
                        closeIcon.classList.toggle('hidden', !value);
                    }
                });
            }
        }));
    });
</script>