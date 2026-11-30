@extends('layouts.app')

@section('title', 'Edit Karyawan - Galaxy Katalog')

@section('content')
<div class="pt-24 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-[var(--galaxy-text-primary)] via-[var(--galaxy-nebula-1)] to-[var(--galaxy-nebula-5)] bg-clip-text text-transparent">
                        Edit Karyawan
                    </h1>
                    <p class="text-[var(--galaxy-text-secondary)] mt-1">Perbarui data <strong>{{ $karyawan->nama }}</strong></p>
                </div>
                <a href="{{ route('karyawan.index') }}"
                   class="btn-galaxy btn-secondary animate-slide-in-right">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali
                </a>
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

            <form method="POST" action="{{ route('karyawan.update', $karyawan) }}" class="space-y-6" novalidate>
                @csrf
                @method('PUT')

                <!-- Nama Karyawan -->
                <div>
                    <label for="nama" class="galaxy-label">
                        <i data-lucide="user" class="w-4 h-4 inline mr-1"></i>
                        Nama Lengkap <span class="text-[var(--galaxy-nebula-3)]" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama', $karyawan->nama) }}"
                           placeholder="Contoh: Budi Santoso"
                           class="galaxy-input @error('nama') border-[var(--galaxy-nebula-3)] focus:border-[var(--galaxy-nebula-3)] focus:shadow-[0_0_0_3px_rgba(236,72,152,0.3)] @enderror"
                           required
                           autocomplete="name"
                           aria-describedby="{{ $errors->has('nama') ? 'nama-error' : 'nama-hint' }}">
                    @error('nama')
                        <p id="nama-error" class="galaxy-error" role="alert">{{ $message }}</p>
                    @else
                        <p id="nama-hint" class="text-[var(--galaxy-text-muted)] text-sm mt-1">Masukkan nama lengkap karyawan</p>
                    @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="galaxy-label">
                        <i data-lucide="map-pin" class="w-4 h-4 inline mr-1"></i>
                        Alamat Lengkap <span class="text-[var(--galaxy-nebula-3)]" aria-hidden="true">*</span>
                    </label>
                    <textarea id="alamat"
                              name="alamat"
                              rows="3"
                              placeholder="Contoh: Jl. Merdeka No. 123, RT 01/RW 02, Kel. Merdeka, Kec. Merdeka, Kota Jakarta"
                              class="galaxy-input @error('alamat') border-[var(--galaxy-nebula-3)] focus:border-[var(--galaxy-nebula-3)] focus:shadow-[0_0_0_3px_rgba(236,72,152,0.3)] @enderror"
                              required
                              aria-describedby="{{ $errors->has('alamat') ? 'alamat-error' : 'alamat-hint' }}">{{ old('alamat', $karyawan->alamat) }}</textarea>
                    @error('alamat')
                        <p id="alamat-error" class="galaxy-error" role="alert">{{ $message }}</p>
                    @else
                        <p id="alamat-hint" class="text-[var(--galaxy-text-muted)] text-sm mt-1">Masukkan alamat lengkap termasuk RT/RW</p>
                    @enderror
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="galaxy-label">
                        <i data-lucide="user" class="w-4 h-4 inline mr-1"></i>
                        Jenis Kelamin <span class="text-[var(--galaxy-nebula-3)]" aria-hidden="true">*</span>
                    </label>
                    <div class="flex flex-wrap gap-4">
                        @foreach(['Laki-laki', 'Perempuan'] as $gender)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio"
                                       name="jenis_kelamin"
                                       value="{{ $gender }}"
                                       {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == $gender ? 'checked' : '' }}
                                       class="w-4 h-4 accent-[var(--galaxy-nebula-5)] focus:ring-2 focus:ring-[var(--galaxy-glow-primary)]"
                                       required>
                                <span class="text-[var(--galaxy-text-primary)]">{{ $gender }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('jenis_kelamin')
                        <p class="galaxy-error" role="alert">{{ $message }}</p>
                    @endif
                </div>

                <!-- No Telepon -->
                <div>
                    <label for="no_telp" class="galaxy-label">
                        <i data-lucide="phone" class="w-4 h-4 inline mr-1"></i>
                        Nomor Telepon
                    </label>
                    <input type="tel"
                           id="no_telp"
                           name="no_telp"
                           value="{{ old('no_telp', $karyawan->no_telp) }}"
                           placeholder="Contoh: 081234567890"
                           class="galaxy-input"
                           autocomplete="tel"
                           aria-describedby="telp-hint">
                    <p id="telp-hint" class="text-[var(--galaxy-text-muted)] text-sm mt-1">Opsional - format: 08xxxxxxxxxx</p>
                </div>

                <!-- Current Info -->
                <div class="p-4 rounded-xl bg-[var(--galaxy-bg-secondary)] border border-[var(--galaxy-border)]">
                    <h4 class="text-sm font-semibold text-[var(--galaxy-text-secondary)] mb-3 flex items-center gap-2">
                        <i data-lucide="info" class="w-4 h-4" style="color: var(--galaxy-nebula-1);"></i>
                        Informasi Karyawan
                    </h4>
                    <dl class="grid grid-cols-2 gap-2 text-sm">
                        <dt class="text-[var(--galaxy-text-muted)]">Dibuat pada</dt>
                        <dd class="font-mono tabular-nums">{{ $karyawan->created_at->format('d M Y H:i') }}</dd>
                        <dt class="text-[var(--galaxy-text-muted)]">Terakhir diubah</dt>
                        <dd class="font-mono tabular-nums">{{ $karyawan->updated_at->format('d M Y H:i') }}</dd>
                        <dt class="text-[var(--galaxy-text-muted)]">ID Karyawan</dt>
                        <dd class="font-mono tabular-nums">#{{ $karyawan->id }}</dd>
                    </dl>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-[var(--galaxy-border)]">
                    <a href="{{ route('karyawan.index') }}"
                       class="btn-galaxy btn-secondary flex-1 justify-center">
                        <i data-lucide="x" class="w-4 h-4"></i>
                        Batal
                    </a>
                    <button type="submit"
                            class="btn-galaxy btn-success flex-1 justify-center">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Perbarui Karyawan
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
                <form action="{{ route('karyawan.destroy', $karyawan) }}" method="POST" onsubmit="return confirm('PERINGATAN: Ini akan menghapus karyawan \"{{ $karyawan->nama }}\" secara permanen. Yakin ingin melanjutkan?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn-galaxy btn-danger">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                        Hapus Karyawan Secara Permanen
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
</script>
@endpush
@endsection