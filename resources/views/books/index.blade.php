@extends('layouts.app')

@section('title', 'Katalog Buku - Galaxy Katalog')

@section('content')
<div class="pt-24 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-[var(--galaxy-text-primary)] via-[var(--galaxy-nebula-3)] to-[var(--galaxy-nebula-4)] bg-clip-text text-transparent">
                        Katalog Buku
                    </h1>
                    <p class="text-[var(--galaxy-text-secondary)] mt-1">Kelola koleksi buku toko kelontong Anda</p>
                </div>
                <a href="#" class="btn-galaxy btn-accent animate-slide-in-right" onclick="alert('Form tambah buku belum diimplementasikan')">
                    <i data-lucide="book-plus" class="w-4 h-4"></i>
                    Tambah Buku
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 animate-fade-in-up stagger-1" role="list" aria-label="Ringkasan buku">
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-3); --stat-bg: rgba(236, 72, 152, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Total Buku</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">{{ $books->count() }}</p>
                    </div>
                    <div class="stat-icon"><i data-lucide="book-open" class="w-5 h-5"></i></div>
                </div>
            </article>
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-4); --stat-bg: rgba(245, 158, 11, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Penulis Unik</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">{{ $books->pluck('author')->unique()->count() }}</p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(245, 158, 11, 0.15); --stat-color: var(--galaxy-nebula-4);"><i data-lucide="user" class="w-5 h-5"></i></div>
                </div>
            </article>
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-1); --stat-bg: rgba(99, 102, 241, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Tahun Terbit</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">
                            @php
                                $years = $books->pluck('year')->filter()->unique()->sort()->values();
                                echo $years->count() ? $years->first() . ' - ' . $years->last() : '-';
                            @endphp
                        </p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(99, 102, 241, 0.15); --stat-color: var(--galaxy-nebula-1);"><i data-lucide="calendar" class="w-5 h-5"></i></div>
                </div>
            </article>
        </div>

        <!-- Books Grid -->
        <div class="glass-card overflow-hidden animate-fade-in-up stagger-2">
            @if(session('success'))
                <div class="p-4 mb-4 bg-[rgba(16,185,129,0.15)] border-b border-[rgba(16,185,129,0.3)]" data-auto-dismiss role="alert">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5" style="color: var(--galaxy-nebula-5);"></i>
                        <span class="text-[var(--galaxy-nebula-5)] font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($books->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 p-4">
                    @foreach($books as $index => $book)
                    <article class="glass-card p-4 hover:scale-[1.02] transition-transform duration-200 animate-fade-in" style="animation-delay: {{ $index * 30 }}ms;">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, var(--galaxy-nebula-3), var(--galaxy-nebula-4));">
                                <i data-lucide="book" class="w-6 h-6 text-white"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold truncate">{{ $book->title }}</h3>
                                <p class="text-[var(--galaxy-text-secondary)] text-sm">{{ $book->author }}</p>
                                @if($book->year)
                                    <p class="text-[var(--galaxy-text-muted)] text-xs mt-1">
                                        <i data-lucide="calendar" class="w-3 h-3 inline"></i>
                                        Tahun: {{ $book->year }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-[var(--galaxy-border)] flex items-center justify-end gap-2">
                            <button class="btn-galaxy btn-ghost btn-sm p-2" title="Edit">
                                <i data-lucide="edit" class="w-4 h-4"></i>
                            </button>
                            <form action="#" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                <button type="submit"
                                        class="btn-galaxy btn-ghost btn-sm p-2 text-[var(--galaxy-nebula-3)] hover:text-[var(--galaxy-nebula-4)] hover:bg-[rgba(236,72,152,0.1)]"
                                        title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </article>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(236, 72, 152, 0.15);">
                        <i data-lucide="book-open" class="w-10 h-10" style="color: var(--galaxy-nebula-3);"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Belum ada buku</h3>
                    <p class="text-[var(--galaxy-text-muted)] mb-6">Mulai tambahkan buku pertama ke katalog Anda</p>
                    <button class="btn-galaxy btn-accent" onclick="alert('Form tambah buku belum diimplementasikan')">
                        <i data-lucide="book-plus" class="w-4 h-4"></i>
                        Tambah Buku Pertama
                    </button>
                </div>
            @endif
        </div>

        <!-- Quick Links -->
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4 animate-fade-in-up stagger-3">
            <a href="{{ route('dashboard') }}" class="glass-card p-4 text-center hover:border-[var(--galaxy-border-glow)] transition-colors">
                <i data-lucide="layout-dashboard" class="w-8 h-8 mx-auto mb-2" style="color: var(--galaxy-nebula-1);"></i>
                <h3 class="font-semibold">Dashboard</h3>
                <p class="text-[var(--galaxy-text-muted)] text-sm mt-1">Lihat ringkasan toko</p>
            </a>
            <a href="{{ route('products.index') }}" class="glass-card p-4 text-center hover:border-[var(--galaxy-border-glow)] transition-colors">
                <i data-lucide="package" class="w-8 h-8 mx-auto mb-2" style="color: var(--galaxy-nebula-2);"></i>
                <h3 class="font-semibold">Produk</h3>
                <p class="text-[var(--galaxy-text-muted)] text-sm mt-1">Kelola produk toko</p>
            </a>
            <a href="{{ route('karyawan.index') }}" class="glass-card p-4 text-center hover:border-[var(--galaxy-border-glow)] transition-colors">
                <i data-lucide="users" class="w-8 h-8 mx-auto mb-2" style="color: var(--galaxy-nebula-5);"></i>
                <h3 class="font-semibold">Karyawan</h3>
                <p class="text-[var(--galaxy-text-muted)] text-sm mt-1">Kelola data karyawan</p>
            </a>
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