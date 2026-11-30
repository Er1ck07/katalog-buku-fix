@extends('layouts.app')

@section('title', 'Data Karyawan - Galaxy Katalog')

@section('content')
<div class="pt-24 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-[var(--galaxy-text-primary)] via-[var(--galaxy-nebula-5)] to-[var(--galaxy-nebula-1)] bg-clip-text text-transparent">
                        Data Karyawan
                    </h1>
                    <p class="text-[var(--galaxy-text-secondary)] mt-1">Kelola data karyawan toko kelontong Anda</p>
                </div>
                <a href="{{ route('karyawan.create') }}"
                   class="btn-galaxy btn-success animate-slide-in-right">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    Tambah Karyawan
                </a>
            </div>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 animate-fade-in-up stagger-1" role="list" aria-label="Ringkasan karyawan">
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-5); --stat-bg: rgba(16, 185, 129, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Total Karyawan</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">{{ $karyawans->count() }}</p>
                    </div>
                    <div class="stat-icon"><i data-lucide="users" class="w-5 h-5"></i></div>
                </div>
            </article>
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-1); --stat-bg: rgba(99, 102, 241, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Laki-laki</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">{{ $karyawans->where('jenis_kelamin', 'Laki-laki')->count() }}</p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(99, 102, 241, 0.15); --stat-color: var(--galaxy-nebula-1);"><i data-lucide="user" class="w-5 h-5"></i></div>
                </div>
            </article>
            <article class="stat-card" style="--stat-color: var(--galaxy-nebula-3); --stat-bg: rgba(236, 72, 152, 0.15);" role="listitem">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[var(--galaxy-text-muted)] text-sm font-medium mb-1">Perempuan</p>
                        <p class="text-2xl sm:text-3xl font-bold tabular-nums">{{ $karyawans->where('jenis_kelamin', 'Perempuan')->count() }}</p>
                    </div>
                    <div class="stat-icon" style="--stat-bg: rgba(236, 72, 152, 0.15); --stat-color: var(--galaxy-nebula-3);"><i data-lucide="user" class="w-5 h-5"></i></div>
                </div>
            </article>
        </div>

        <!-- Karyawan Table -->
        <div class="glass-card overflow-hidden animate-fade-in-up stagger-2">
            @if(session('success'))
                <div class="p-4 mb-4 bg-[rgba(16,185,129,0.15)] border-b border-[rgba(16,185,129,0.3)]" data-auto-dismiss role="alert">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5" style="color: var(--galaxy-nebula-5);"></i>
                        <span class="text-[var(--galaxy-nebula-5)] font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($karyawans->count() > 0)
                <div class="overflow-x-auto">
                    <table class="galaxy-table" role="table">
                        <thead>
                            <tr>
                                <th scope="col" class="w-12">#</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Alamat</th>
                                <th scope="col">Jenis Kelamin</th>
                                <th scope="col">No. Telepon</th>
                                <th scope="col" class="w-36 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($karyawans as $index => $karyawan)
                            <tr class="animate-fade-in" style="animation-delay: {{ $index * 30 }}ms;">
                                <td class="font-mono text-[var(--galaxy-text-muted)]">{{ $index + 1 }}</td>
                                <td class="font-medium">{{ $karyawan->nama }}</td>
                                <td class="text-[var(--galaxy-text-secondary)] max-w-xs truncate" title="{{ $karyawan->alamat }}">{{ $karyawan->alamat }}</td>
                                <td>
                                    <span class="badge-galaxy {{ $karyawan->jenis_kelamin === 'Laki-laki' ? 'badge-info' : 'badge-accent' }}">
                                        <i data-lucide="{{ $karyawan->jenis_kelamin === 'Laki-laki' ? 'user' : 'user' }}" class="w-3 h-3 mr-1"></i>
                                        {{ $karyawan->jenis_kelamin }}
                                    </span>
                                </td>
                                <td class="font-mono tabular-nums text-[var(--galaxy-text-secondary)]">{{ $karyawan->no_telp ?? '-' }}</td>
                                <td>
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('karyawan.edit', $karyawan) }}"
                                           class="btn-galaxy btn-ghost btn-sm p-2"
                                           aria-label="Edit {{ $karyawan->nama }}"
                                           title="Edit">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </a>
                                        <form action="{{ route('karyawan.destroy', $karyawan) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn-galaxy btn-ghost btn-sm p-2 text-[var(--galaxy-nebula-3)] hover:text-[var(--galaxy-nebula-4)] hover:bg-[rgba(236,72,152,0.1)]"
                                                    onclick="return confirm('Yakin ingin menghapus karyawan ini?')"
                                                    aria-label="Hapus {{ $karyawan->nama }}"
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
                @if($karyawans->hasPages())
                <div class="px-6 py-4 border-t border-[var(--galaxy-border)]">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <p class="text-sm text-[var(--galaxy-text-secondary)]">
                            Menampilkan {{ $karyawans->firstItem() }} sampai {{ $karyawans->lastItem() }} dari {{ $karyawans->total() }} karyawan
                        </p>
                        <nav aria-label="Pagination" class="pagination-galaxy">
                            {{ $karyawans->links()->toHtml() }}
                        </nav>
                    </div>
                </div>
                @endif
            @else
                <div class="text-center py-16">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(16, 185, 129, 0.15);">
                        <i data-lucide="users" class="w-10 h-10" style="color: var(--galaxy-nebula-5);"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Belum ada karyawan</h3>
                    <p class="text-[var(--galaxy-text-muted)] mb-6">Mulai tambahkan karyawan pertama Anda</p>
                    <a href="{{ route('karyawan.create') }}" class="btn-galaxy btn-success">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        Tambah Karyawan Pertama
                    </a>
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