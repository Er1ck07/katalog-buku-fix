@extends('layouts.app')

@section('title', 'Kelola Produk - Galaxy Katalog')

@section('content')
<div class="pt-24 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-[var(--galaxy-text-primary)] via-[var(--galaxy-nebula-2)] to-[var(--galaxy-nebula-1)] bg-clip-text text-transparent">
                        Kelola Produk
                    </h1>
                    <p class="text-[var(--galaxy-text-secondary)] mt-1">Kelola data produk toko kelontong Anda</p>
                </div>
                <a href="{{ route('products.create') }}"
                   class="btn-galaxy btn-primary animate-slide-in-right">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Produk
                </a>
            </div>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 animate-fade-in-up stagger-1" role="list" aria-label="Ringkasan produk">
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-1); --stat-bg: rgba(99, 102, 241, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Total Produk</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">{{ $totalProducts }}</p>
                    </div>
                    <div class="stat-icon"><i data-lucide="package" class="w-5 h-5"></i></div>
                </div>
            </article>
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-2); --stat-bg: rgba(168, 85, 247, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Total Stok</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">{{ $totalStock }}</p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(168, 85, 247, 0.15); --stat-color: var(--galaxy-nebula-2);"><i data-lucide="box" class="w-5 h-5"></i></div>
                </div>
            </article>
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-4); --stat-bg: rgba(245, 158, 11, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Rata-rata Harga</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">
                            {{ $totalProducts > 0 ? 'Rp ' . number_format(Product::avg('price'), 0, ',', '.') : 'Rp 0' }}
                        </p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(245, 158, 11, 0.15); --stat-color: var(--galaxy-nebula-4);"><i data-lucide="tag" class="w-5 h-5"></i></div>
                </div>
            </article>
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-5); --stat-bg: rgba(16, 185, 129, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Kategori Aktif</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">{{ \App\Models\Category::count() }}</p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(16, 185, 129, 0.15); --stat-color: var(--galaxy-nebula-5);"><i data-lucide="folder" class="w-5 h-5"></i></div>
                </div>
            </article>
        </div>

        <!-- Search & Filter Bar -->
        <div class="glass-card p-4 mb-6 animate-fade-in-up stagger-2">
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1 relative">
                    <label for="search" class="sr-only">Cari produk</label>
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-[var(--galaxy-text-muted)]" aria-hidden="true"></i>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $search ?? '' }}"
                           placeholder="Cari nama produk..."
                           class="galaxy-input pl-10"
                           aria-label="Cari produk">
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('products.index') }}"
                       class="btn-galaxy btn-secondary btn-sm whitespace-nowrap"
                       aria-label="Reset filter">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Products Table -->
        <div class="glass-card overflow-hidden animate-fade-in-up stagger-3">
            @if(session('success'))
                <div class="p-4 mb-4 bg-[rgba(16,185,129,0.15)] border-b border-[rgba(16,185,129,0.3)]" data-auto-dismiss role="alert">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5" style="color: var(--galaxy-nebula-5);"></i>
                        <span class="text-[var(--galaxy-nebula-5)] font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($products->count() > 0)
                <div class="overflow-x-auto">
                    <table class="galaxy-table" role="table">
                        <thead>
                            <tr>
                                <th scope="col" class="w-12">#</th>
                                <th scope="col">Produk</th>
                                <th scope="col">Kategori</th>
                                <th scope="col" class="text-right">Harga</th>
                                <th scope="col" class="text-right">Stok</th>
                                <th scope="col" class="text-right">Nilai Stok</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="w-36 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $index => $product)
                            <tr class="animate-fade-in" style="animation-delay: {{ $index * 30 }}ms;">
                                <td class="font-mono text-[var(--galaxy-text-muted)]">{{ $index + 1 }}</td>
                                <td>
                                    <div class="font-medium">{{ $product->name }}</td>
                                </td>
                                <td>
                                    @if($product->category)
                                        <span class="badge-galaxy badge-info">{{ $product->category->name }}</span>
                                    @else
                                        <span class="text-[var(--galaxy-text-muted)]">-</span>
                                    @endif
                                </td>
                                <td class="text-right font-mono tabular-nums">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="text-right font-mono tabular-nums">
                                    @if($product->stock <= 5)
                                        <span class="font-semibold text-[var(--galaxy-nebula-4)]">{{ $product->stock }}</span>
                                    @else
                                        {{ $product->stock }}
                                    @endif
                                </td>
                                <td class="text-right font-mono tabular-nums font-medium" style="color: var(--galaxy-nebula-5);">
                                    Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($product->stock <= 0)
                                        <span class="badge-galaxy badge-danger">
                                            <i data-lucide="x-circle" class="w-3 h-3 mr-1"></i> Habis
                                        </span>
                                    @elseif($product->stock <= 5)
                                        <span class="badge-galaxy badge-warning">
                                            <i data-lucide="alert-triangle" class="w-3 h-3 mr-1"></i> Rendah
                                        </span>
                                    @else
                                        <span class="badge-galaxy badge-success">
                                            <i data-lucide="check-circle" class="w-3 h-3 mr-1"></i> Aman
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('products.show', $product) }}"
                                           class="btn-galaxy btn-ghost btn-sm p-2"
                                           aria-label="Lihat detail {{ $product->name }}"
                                           title="Lihat Detail">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="btn-galaxy btn-ghost btn-sm p-2"
                                           aria-label="Edit {{ $product->name }}"
                                           title="Edit">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn-galaxy btn-ghost btn-sm p-2 text-[var(--galaxy-nebula-4)] hover:text-[var(--galaxy-nebula-3)] hover:bg-[rgba(236,72,152,0.1)]"
                                                    onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                                    aria-label="Hapus {{ $product->name }}"
                                                    title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                <div class="px-6 py-4 border-t border-[var(--galaxy-border)]">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <p class="text-sm text-[var(--galaxy-text-secondary)]">
                            Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} dari {{ $products->total() }} produk
                        </p>
                        <nav aria-label="Pagination" class="pagination-galaxy">
                            {{ $products->links()->toHtml() }}
                        </nav>
                    </div>
                </div>
                @endif
            @else
                <div class="text-center py-16">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(99, 102, 241, 0.15);">
                        <i data-lucide="package" class="w-10 h-10" style="color: var(--galaxy-nebula-1);"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">{{ $search ? 'Tidak ada produk ditemukan' : 'Belum ada produk' }}</h3>
                    <p class="text-[var(--galaxy-text-muted)] mb-6">
                        {{ $search ? 'Coba kata kunci pencarian yang lain' : 'Mulai tambahkan produk pertama Anda' }}
                    </p>
                    @if(!$search)
                        <a href="{{ route('products.create') }}" class="btn-galaxy btn-primary">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            Tambah Produk Pertama
                        </a>
                    @else
                        <a href="{{ route('products.index') }}" class="btn-galaxy btn-secondary">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            Reset Pencarian
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endpush
@endsection