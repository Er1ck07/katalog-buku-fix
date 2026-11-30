@extends('layouts.app')

@section('title', '{{ $product->name }} - Galaxy Katalog')

@section('content')
<div class="pt-24 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in-up">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <a href="{{ route('products.index') }}"
                       class="btn-galaxy btn-ghost btn-sm mb-4 inline-flex"
                       aria-label="Kembali ke daftar produk">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        Kembali
                    </a>
                    <div class="flex items-center gap-3">
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center" style="background: linear-gradient(135deg, var(--galaxy-nebula-1), var(--galaxy-nebula-2));">
                            <i data-lucide="package" class="w-8 h-8 text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl sm:text-4xl font-bold">{{ $product->name }}</h1>
                            @if($product->category)
                                <span class="badge-galaxy badge-info mt-2 inline-flex">
                                    <i data-lucide="folder" class="w-3 h-3 mr-1"></i>
                                    {{ $product->category->name }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-2 sm:ml-auto">
                    <a href="{{ route('products.edit', $product) }}"
                       class="btn-galaxy btn-primary">
                        <i data-lucide="edit" class="w-4 h-4"></i>
                        Edit
                    </a>
                </div>
            </div>
        </div>

        <!-- Product Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Info Card -->
            <div class="lg:col-span-2 space-y-6 animate-fade-in-up stagger-1">
                <!-- Price & Stock -->
                <div class="glass-card p-6">
                    <h2 class="text-lg font-semibold mb-5 flex items-center gap-2">
                        <i data-lucide="tag" class="w-5 h-5" style="color: var(--galaxy-nebula-4);"></i>
                        Harga & Stok
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 rounded-xl bg-[var(--galaxy-bg)] border border-[var(--galaxy-border)]">
                            <p class="text-[var(--galaxy-text-muted)] text-sm mb-1">Harga Jual</p>
                            <p class="text-2xl font-bold tabular-nums" style="color: var(--galaxy-nebula-5);">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-[var(--galaxy-bg)] border border-[var(--galaxy-border)]">
                            <p class="text-[var(--galaxy-text-muted)] text-sm mb-1">Stok Tersedia</p>
                            <p class="text-2xl font-bold tabular-nums {{ $product->stock <= 5 ? 'text-[var(--galaxy-nebula-4)]' : 'text-[var(--galaxy-nebula-5)]' }}">
                                {{ $product->stock }} unit
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-[var(--galaxy-bg)] border border-[var(--galaxy-border)]">
                            <p class="text-[var(--galaxy-text-muted)] text-sm mb-1">Nilai Total Stok</p>
                            <p class="text-2xl font-bold tabular-nums" style="color: var(--galaxy-nebula-1);">
                                Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <!-- Stock Status -->
                    <div class="mt-5 p-4 rounded-xl" style="background: {{ $product->stock <= 0 ? 'rgba(239,68,68,0.15)' : ($product->stock <= 5 ? 'rgba(245,158,11,0.15)' : 'rgba(16,185,129,0.15)') }}; border-color: {{ $product->stock <= 0 ? 'rgba(239,68,68,0.3)' : ($product->stock <= 5 ? 'rgba(245,158,11,0.3)' : 'rgba(16,185,129,0.3)') }};">
                        <div class="flex items-center gap-3">
                            @if($product->stock <= 0)
                                <i data-lucide="x-circle" class="w-6 h-6" style="color: var(--galaxy-nebula-3);"></i>
                                <div>
                                    <p class="font-semibold text-[var(--galaxy-nebula-3)]">Stok Habis</p>
                                    <p class="text-sm text-[var(--galaxy-text-secondary)]">Produk ini perlu direstock segera</p>
                                </div>
                            @elseif($product->stock <= 5)
                                <i data-lucide="alert-triangle" class="w-6 h-6" style="color: var(--galaxy-nebula-4);"></i>
                                <div>
                                    <p class="font-semibold text-[var(--galaxy-nebula-4)]">Stok Rendah</p>
                                    <p class="text-sm text-[var(--galaxy-text-secondary)]">Sisa {{ $product->stock }} unit. Pertimbangkan untuk restock.</p>
                                </div>
                            @else
                                <i data-lucide="check-circle" class="w-6 h-6" style="color: var(--galaxy-nebula-5);"></i>
                                <div>
                                    <p class="font-semibold text-[var(--galaxy-nebula-5)]">Stok Aman</p>
                                    <p class="text-sm text-[var(--galaxy-text-secondary)]">Tersedia {{ $product->stock }} unit di gudang</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Category Info -->
                @if($product->category)
                <div class="glass-card p-6">
                    <h2 class="text-lg font-semibold mb-5 flex items-center gap-2">
                        <i data-lucide="folder" class="w-5 h-5" style="color: var(--galaxy-nebula-2);"></i>
                        Kategori
                    </h2>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(168, 85, 247, 0.15);">
                            <i data-lucide="folder" class="w-7 h-7" style="color: var(--galaxy-nebula-2);"></i>
                        </div>
                        <div>
                            <p class="text-lg font-semibold">{{ $product->category->name }}</p>
                            <p class="text-[var(--galaxy-text-muted)] text-sm">Kategori produk ini</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Timestamps -->
                <div class="glass-card p-6">
                    <h2 class="text-lg font-semibold mb-5 flex items-center gap-2">
                        <i data-lucide="clock" class="w-5 h-5" style="color: var(--galaxy-nebula-1);"></i>
                        Informasi Waktu
                    </h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-3 rounded-xl bg-[var(--galaxy-bg)] border border-[var(--galaxy-border)]">
                            <dt class="text-[var(--galaxy-text-muted)] text-sm mb-1">Dibuat</dt>
                            <dd class="font-mono tabular-nums">{{ $product->created_at->format('d M Y, H:i:s') }}</dd>
                        </div>
                        <div class="p-3 rounded-xl bg-[var(--galaxy-bg)] border border-[var(--galaxy-border)]">
                            <dt class="text-[var(--galaxy-text-muted)] text-sm mb-1">Diperbarui</dt>
                            <dd class="font-mono tabular-nums">{{ $product->updated_at->format('d M Y, H:i:s') }}</dd>
                        </div>
                        <div class="p-3 rounded-xl bg-[var(--galaxy-bg)] border border-[var(--galaxy-border)]">
                            <dt class="text-[var(--galaxy-text-muted)] text-sm mb-1">ID Produk</dt>
                            <dd class="font-mono tabular-nums text-[var(--galaxy-text-secondary)]">#{{ $product->id }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Sidebar Actions -->
            <div class="space-y-6 animate-fade-in-up stagger-2">
                <!-- Quick Actions -->
                <div class="glass-card p-6">
                    <h3 class="text-lg font-semibold mb-5 flex items-center gap-2">
                        <i data-lucide="zap" class="w-5 h-5" style="color: var(--galaxy-nebula-4);"></i>
                        Aksi Cepat
                    </h3>
                    <div class="space-y-3">
                        <a href="{{ route('products.edit', $product) }}"
                           class="btn-galaxy btn-primary w-full justify-start">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                            Edit Produk
                        </a>
                        <a href="{{ route('products.index') }}"
                           class="btn-galaxy btn-secondary w-full justify-start">
                            <i data-lucide="list" class="w-4 h-4"></i>
                            Kembali ke Daftar
                        </a>
                        <a href="{{ route('products.create') }}"
                           class="btn-galaxy btn-accent w-full justify-start">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            Tambah Produk Baru
                        </a>
                    </div>
                </div>

                <!-- Stock Actions -->
                <div class="glass-card p-6">
                    <h3 class="text-lg font-semibold mb-5 flex items-center gap-2">
                        <i data-lucide="box" class="w-5 h-5" style="color: var(--galaxy-nebula-5);"></i>
                        Kelola Stok
                    </h3>
                    <div class="space-y-3">
                        <button class="btn-galaxy btn-success w-full justify-start" onclick="adjustStock(10)">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            Tambah 10 Stok
                        </button>
                        <button class="btn-galaxy btn-secondary w-full justify-start" onclick="adjustStock(-5)">
                            <i data-lucide="minus-circle" class="w-4 h-4"></i>
                            Kurangi 5 Stok
                        </button>
                        <button class="btn-galaxy btn-secondary w-full justify-start" onclick="setStock(0)">
                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                            Set Stok ke 0
                        </button>
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="glass-card p-6 border border-[rgba(239,68,68,0.3)]">
                    <h3 class="text-lg font-semibold mb-5 flex items-center gap-2 text-[var(--galaxy-nebula-3)]">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        Zona Berbahaya
                    </h3>
                    <p class="text-[var(--galaxy-text-muted)] text-sm mb-4">
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('PERINGATAN: Ini akan menghapus produk \"{{ $product->name }}\" secara permanen. Yakin ingin melanjutkan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn-galaxy btn-danger w-full justify-start">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                            Hapus Produk Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Stock adjustment functions (would need API endpoints to work fully)
    function adjustStock(amount) {
        alert('Fitur ini memerlukan endpoint API. Stok akan diubah sebesar ' + amount + ' unit.');
        // Implementation would call an API endpoint to adjust stock
    }

    function setStock(amount) {
        alert('Fitur ini memerlukan endpoint API. Stok akan diset ke ' + amount + ' unit.');
        // Implementation would call an API endpoint to set stock
    }
</script>
@endpush
@endsection