@extends('layouts.app')

@section('title', 'Dashboard - Galaxy Katalog')

@section('content')
<div class="pt-24 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-[var(--galaxy-text-primary)] via-[var(--galaxy-nebula-1)] to-[var(--galaxy-nebula-2)] bg-clip-text text-transparent">
                        Dashboard
                    </h1>
                    <p class="text-[var(--galaxy-text-secondary)] mt-1">Selamat datang! Berikut ringkasan toko kelontong Anda hari ini.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button onclick="toggleTheme()"
                            class="btn-galaxy btn-secondary btn-sm no-print"
                            aria-label="Toggle theme">
                        <i data-lucide="sun" class="w-4 h-4 hidden" id="header-sun"></i>
                        <i data-lucide="moon" class="w-4 h-4" id="header-moon"></i>
                        <span class="hidden sm:inline">Theme</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8" role="list" aria-label="Statistik toko">
            <!-- Total Produk -->
            <article class="stat-card animate-fade-in-up stagger-1" style="--stat-color: var(--galaxy-nebula-1); --stat-bg: rgba(99, 102, 241, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-2">Total Produk</p>
                        <p class="text-3xl sm:text-4xl font-bold tabular-nums">{{ $totalProducts }}</p>
                        <p class="text-[var(--galaxy-nebula-5)] text-sm mt-1 flex items-center gap-1">
                            <i data-lucide="trending-up" class="w-3 h-3"></i>
                            +12% dari bulan lalu
                        </p>
                    </div>
                    <div class="stat-icon">
                        <i data-lucide="package" class="w-6 h-6"></i>
                    </div>
                </div>
            </article>

            <!-- Total Stok -->
            <article class="stat-card animate-fade-in-up stagger-2" style="--stat-color: var(--galaxy-nebula-2); --stat-bg: rgba(168, 85, 247, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-2">Total Stok</p>
                        <p class="text-3xl sm:text-4xl font-bold tabular-nums">{{ $totalStock }}</p>
                        <p class="text-[var(--galaxy-text-muted)] text-sm mt-1">unit tersedia</p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(168, 85, 247, 0.15); --stat-color: var(--galaxy-nebula-2);">
                        <i data-lucide="box" class="w-6 h-6"></i>
                    </div>
                </div>
            </article>

            <!-- Produk Stok Rendah -->
            <article class="stat-card animate-fade-in-up stagger-3" style="--stat-color: var(--galaxy-nebula-4); --stat-bg: rgba(245, 158, 11, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-2">Stok Rendah (≤5)</p>
                        <p class="text-3xl sm:text-4xl font-bold tabular-nums">{{ $lowStockProducts->count() }}</p>
                        <p class="text-[var(--galaxy-nebula-4)] text-sm mt-1 flex items-center gap-1">
                            <i data-lucide="alert-triangle" class="w-3 h-3"></i>
                            Perlu restock segera
                        </p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(245, 158, 11, 0.15); --stat-color: var(--galaxy-nebula-4);">
                        <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                    </div>
                </div>
            </article>

            <!-- Nilai Inventaris (estimasi) -->
            <article class="stat-card animate-fade-in-up stagger-4" style="--stat-color: var(--galaxy-nebula-5); --stat-bg: rgba(16, 185, 129, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-2">Nilai Inventaris</p>
                        <p class="text-3xl sm:text-4xl font-bold tabular-nums">
                            {{ number_format($lowStockProducts->sum(fn($p) => $p->price * $p->stock) + $totalStock * 10000, 0, ',', '.') }}
                        </p>
                        <p class="text-[var(--galaxy-text-muted)] text-sm mt-1">Estimasi Rp</p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(16, 185, 129, 0.15); --stat-color: var(--galaxy-nebula-5);">
                        <i data-lucide="dollar-sign" class="w-6 h-6"></i>
                    </div>
                </div>
            </article>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Quick Actions -->
            <section class="lg:col-span-1 animate-fade-in-up stagger-5" aria-labelledby="quick-actions-title">
                <div class="glass-card p-6 h-full">
                    <h2 id="quick-actions-title" class="text-lg font-semibold mb-5 flex items-center gap-2">
                        <i data-lucide="zap" class="w-5 h-5" style="color: var(--galaxy-nebula-4);"></i>
                        Aksi Cepat
                    </h2>
                    <div class="space-y-3">
                        <a href="{{ route('products.create') }}"
                           class="btn-galaxy btn-primary w-full justify-start group">
                            <i data-lucide="plus" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                            Tambah Produk Baru
                        </a>
                        <a href="{{ route('products.index') }}"
                           class="btn-galaxy btn-secondary w-full justify-start group">
                            <i data-lucide="list" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                            Kelola Produk
                        </a>
                        <a href="{{ route('books.index') }}"
                           class="btn-galaxy btn-secondary w-full justify-start group">
                            <i data-lucide="book-plus" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                            Tambah Buku
                        </a>
                        <a href="{{ route('karyawan.create') }}"
                           class="btn-galaxy btn-accent w-full justify-start group">
                            <i data-lucide="user-plus" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                            Tambah Karyawan
                        </a>
                    </div>
                </div>
            </section>

            <!-- Low Stock Alert -->
            <section class="lg:col-span-2 animate-fade-in-up stagger-6" aria-labelledby="low-stock-title">
                <div class="glass-card p-6 h-full">
                    <div class="flex items-center justify-between mb-5">
                        <h2 id="low-stock-title" class="text-lg font-semibold flex items-center gap-2">
                            <i data-lucide="alert-triangle" class="w-5 h-5" style="color: var(--galaxy-nebula-4);"></i>
                            Produk Stok Rendah
                        </h2>
                        @if($lowStockProducts->count() > 0)
                            <a href="{{ route('products.index') }}"
                               class="text-sm font-medium text-[var(--galaxy-nebula-1)] hover:underline flex items-center gap-1">
                                Lihat Semua
                                <i data-lucide="arrow-right" class="w-3 h-3"></i>
                            </a>
                        @endif
                    </div>

                    @if($lowStockProducts->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="galaxy-table" role="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Produk</th>
                                        <th scope="col">Kategori</th>
                                        <th scope="col" class="text-right">Stok</th>
                                        <th scope="col" class="text-right">Harga</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowStockProducts as $product)
                                    <tr>
                                        <td class="font-medium">{{ $product->name }}</td>
                                        <td class="text-[var(--galaxy-text-secondary)]">{{ $product->category->name ?? '-' }}</td>
                                        <td class="text-right font-mono tabular-nums">{{ $product->stock }}</td>
                                        <td class="text-right font-mono tabular-nums">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge-galaxy badge-danger">
                                                <i data-lucide="alert-circle" class="w-3 h-3 mr-1"></i> Critical
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(16, 185, 129, 0.15);">
                                <i data-lucide="check-circle" class="w-8 h-8" style="color: var(--galaxy-nebula-5);"></i>
                            </div>
                            <p class="text-[var(--galaxy-text-secondary)]">Semua stok aman! Tidak ada produk yang perlu direstock.</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <!-- Recent Products Section -->
        @if(isset($recentProducts) && $recentProducts->count() > 0)
        <section class="mt-8 animate-fade-in-up" aria-labelledby="recent-title">
            <div class="flex items-center justify-between mb-5">
                <h2 id="recent-title" class="text-lg font-semibold flex items-center gap-2">
                    <i data-lucide="clock" class="w-5 h-5" style="color: var(--galaxy-nebula-2);"></i>
                    Produk Terbaru
                </h2>
                <a href="{{ route('products.index') }}"
                   class="text-sm font-medium text-[var(--galaxy-nebula-1)] hover:underline flex items-center gap-1">
                    Lihat Semua
                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </a>
            </div>
            <div class="glass-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="galaxy-table">
                        <thead>
                            <tr>
                                <th scope="col">Produk</th>
                                <th scope="col">Kategori</th>
                                <th scope="col" class="text-right">Stok</th>
                                <th scope="col" class="text-right">Harga</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentProducts->take(5) as $product)
                            <tr>
                                <td class="font-medium">{{ $product->name }}</td>
                                <td class="text-[var(--galaxy-text-secondary)]">{{ $product->category->name ?? '-' }}</td>
                                <td class="text-right font-mono tabular-nums">{{ $product->stock }}</td>
                                <td class="text-right font-mono tabular-nums">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="btn-galaxy btn-ghost btn-sm"
                                       aria-label="Edit {{ $product->name }}">
                                        <i data-lucide="edit" class="w-4 h-4"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Theme icons for header
    document.addEventListener('DOMContentLoaded', () => {
        const html = document.documentElement;
        const sunIcon = document.getElementById('header-sun');
        const moonIcon = document.getElementById('header-moon');

        function updateIcons() {
            const isDark = html.getAttribute('data-theme') === 'dark';
            if (sunIcon && moonIcon) {
                sunIcon.classList.toggle('hidden', isDark);
                moonIcon.classList.toggle('hidden', !isDark);
            }
        }

        updateIcons();
        const observer = new MutationObserver(updateIcons);
        observer.observe(html, { attributes: true, attributeFilter: ['data-theme'] });
    });

    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endpush
@endsection