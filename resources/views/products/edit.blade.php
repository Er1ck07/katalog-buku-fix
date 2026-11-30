@extends('layouts.app')

@section('title', 'Edit Produk - Galaxy Katalog')

@section('content')
<div class="pt-24 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-[var(--galaxy-text-primary)] via-[var(--galaxy-nebula-2)] to-[var(--galaxy-nebula-1)] bg-clip-text text-transparent">
                        Edit Produk
                    </h1>
                    <p class="text-[var(--galaxy-text-secondary)] mt-1">Perbarui data produk <strong>{{ $product->name }}</strong></p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('products.show', $product) }}"
                       class="btn-galaxy btn-secondary btn-sm">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        Lihat
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="btn-galaxy btn-secondary btn-sm">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="glass-card p-6 sm:p-8 animate-fade-in-up stagger-1">
            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-[rgba(239,68,68,0.15)] border border-[rgba(239,68,68,0.3)]" role="alert">
                    <div class="flex items-start gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 mt-0.5" style="color: var(--galaxy-nebula-3);"></i>
                        <div>
                            <p class="font-semibold text-[var(--galaxy-nebula-3)] mb-2">Terdapat kesalahan validasi</p>
                            <ul class="list-disc list-inside space-y-1 text-sm text-[var(--galaxy-text-secondary)]">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-6" novalidate>
                @csrf
                @method('PUT')

                <!-- Nama Produk -->
                <div>
                    <label for="name" class="galaxy-label">
                        <i data-lucide="tag" class="w-4 h-4 inline mr-1"></i>
                        Nama Produk <span class="text-[var(--galaxy-nebula-3)]" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $product->name) }}"
                           placeholder="Contoh: Beras Premium 5kg"
                           class="galaxy-input @error('name') border-[var(--galaxy-nebula-3)] focus:border-[var(--galaxy-nebula-3)] focus:shadow-[0_0_0_3px_rgba(236,72,152,0.3)] @enderror"
                           required
                           autocomplete="off"
                           aria-describedby="{{ $errors->has('name') ? 'name-error' : 'name-hint' }}">
                    @error('name')
                        <p id="name-error" class="galaxy-error" role="alert">{{ $message }}</p>
                    @else
                        <p id="name-hint" class="text-[var(--galaxy-text-muted)] text-sm mt-1">Masukkan nama produk yang deskriptif</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="category_id" class="galaxy-label">
                        <i data-lucide="folder" class="w-4 h-4 inline mr-1"></i>
                        Kategori <span class="text-[var(--galaxy-nebula-3)]" aria-hidden="true">*</span>
                    </label>
                    <select id="category_id"
                            name="category_id"
                            class="galaxy-input @error('category_id') border-[var(--galaxy-nebula-3)] focus:border-[var(--galaxy-nebula-3)] focus:shadow-[0_0_0_3px_rgba(236,72,152,0.3)] @enderror"
                            required
                            aria-describedby="{{ $errors->has('category_id') ? 'category-error' : 'category-hint' }}">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p id="category-error" class="galaxy-error" role="alert">{{ $message }}</p>
                    @else
                        <p id="category-hint" class="text-[var(--galaxy-text-muted)] text-sm mt-1">Pilih kategori yang sesuai untuk produk ini</p>
                    @enderror
                </div>

                <!-- Row: Harga & Stok -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Harga -->
                    <div>
                        <label for="price" class="galaxy-label">
                            <i data-lucide="dollar-sign" class="w-4 h-4 inline mr-1"></i>
                            Harga (Rp) <span class="text-[var(--galaxy-nebula-3)]" aria-hidden="true">*</span>
                        </label>
                        <input type="number"
                               id="price"
                               name="price"
                               value="{{ old('price', $product->price) }}"
                               placeholder="Contoh: 50000"
                               min="0"
                               step="1"
                               class="galaxy-input @error('price') border-[var(--galaxy-nebula-3)] focus:border-[var(--galaxy-nebula-3)] focus:shadow-[0_0_0_3px_rgba(236,72,152,0.3)] @enderror"
                               required
                               aria-describedby="{{ $errors->has('price') ? 'price-error' : 'price-hint' }}">
                        @error('price')
                            <p id="price-error" class="galaxy-error" role="alert">{{ $message }}</p>
                        @else
                            <p id="price-hint" class="text-[var(--galaxy-text-muted)] text-sm mt-1">Harga jual per unit (tanpa titik/koma)</p>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="stock" class="galaxy-label">
                            <i data-lucide="box" class="w-4 h-4 inline mr-1"></i>
                            Stok <span class="text-[var(--galaxy-nebula-3)]" aria-hidden="true">*</span>
                        </label>
                        <input type="number"
                               id="stock"
                               name="stock"
                               value="{{ old('stock', $product->stock) }}"
                               placeholder="Contoh: 100"
                               min="0"
                               step="1"
                               class="galaxy-input @error('stock') border-[var(--galaxy-nebula-3)] focus:border-[var(--galaxy-nebula-3)] focus:shadow-[0_0_0_3px_rgba(236,72,152,0.3)] @enderror"
                               required
                               aria-describedby="{{ $errors->has('stock') ? 'stock-error' : 'stock-hint' }}">
                        @error('stock')
                            <p id="stock-error" class="galaxy-error" role="alert">{{ $message }}</p>
                        @else
                            <p id="stock-hint" class="text-[var(--galaxy-text-muted)] text-sm mt-1">Jumlah unit yang tersedia di gudang</p>
                        @enderror
                    </div>
                </div>

                <!-- Preview Nilai Stok -->
                <div class="p-4 rounded-xl bg-[var(--galaxy-bg)] border border-[var(--galaxy-border)]" id="stock-value-preview">
                    <div class="flex items-center justify-between">
                        <span class="text-[var(--galaxy-text-secondary)]">Estimasi Nilai Stok:</span>
                        <span id="stock-value" class="font-bold text-lg tabular-nums" style="color: var(--galaxy-nebula-5);">
                            Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Current Info -->
                <div class="p-4 rounded-xl bg-[var(--galaxy-bg-secondary)] border border-[var(--galaxy-border)]">
                    <h4 class="text-sm font-semibold text-[var(--galaxy-text-secondary)] mb-3 flex items-center gap-2">
                        <i data-lucide="info" class="w-4 h-4" style="color: var(--galaxy-nebula-1);"></i>
                        Informasi Produk
                    </h4>
                    <dl class="grid grid-cols-2 gap-2 text-sm">
                        <dt class="text-[var(--galaxy-text-muted)]">Dibuat pada</dt>
                        <dd class="font-mono tabular-nums">{{ $product->created_at->format('d M Y H:i') }}</dd>
                        <dt class="text-[var(--galaxy-text-muted)]">Terakhir diubah</dt>
                        <dd class="font-mono tabular-nums">{{ $product->updated_at->format('d M Y H:i') }}</dd>
                        <dt class="text-[var(--galaxy-text-muted)]">ID Produk</dt>
                        <dd class="font-mono tabular-nums">#{{ $product->id }}</dd>
                    </dl>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-[var(--galaxy-border)]">
                    <a href="{{ route('products.index') }}"
                       class="btn-galaxy btn-secondary flex-1 justify-center">
                        <i data-lucide="x" class="w-4 h-4"></i>
                        Batal
                    </a>
                    <button type="submit"
                            class="btn-galaxy btn-primary flex-1 justify-center">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Perbarui Produk
                    </button>
                </div>
            </form>

            <!-- Danger Zone -->
            <div class="mt-8 pt-6 border-t border-[var(--galaxy-border)]">
                <h4 class="text-sm font-semibold text-[var(--galaxy-text-secondary)] mb-4 flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4" style="color: var(--galaxy-nebula-3);"></i>
                    Zona Berbahaya
                </h4>
                <p class="text-[var(--galaxy-text-muted)] text-sm mb-4">
                    Tindakan di bawah ini tidak dapat dibatalkan. Harap berhati-hati.
                </p>
                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('PERINGATAN: Ini akan menghapus produk secara permanen. Yakin ingin melanjutkan?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn-galaxy btn-danger">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                        Hapus Produk Secara Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Real-time stock value preview
    document.addEventListener('DOMContentLoaded', () => {
        const priceInput = document.getElementById('price');
        const stockInput = document.getElementById('stock');
        const valueSpan = document.getElementById('stock-value');

        function updatePreview() {
            const price = parseInt(priceInput.value) || 0;
            const stock = parseInt(stockInput.value) || 0;
            valueSpan.textContent = 'Rp ' + (price * stock).toLocaleString('id-ID');
        }

        priceInput.addEventListener('input', updatePreview);
        stockInput.addEventListener('input', updatePreview);
    });
</script>
@endpush
@endsection