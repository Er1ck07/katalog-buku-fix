@extends('layouts.app')

@section('title', 'Tambah Karyawan - Galaxy Katalog')

@section('content')
<div class="pt-24 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-[var(--galaxy-text-primary)] via-[var(--galaxy-nebula-5)] to-[var(--galaxy-nebula-1)] bg-clip-text text-transparent">
                        Tambah Karyawan Baru
                    </h1>
                    <p class="text-[var(--galaxy-text-secondary)] mt-1">Isi formulir di bawah untuk menambahkan karyawan baru</p>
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

            <form method="POST" action="{{ route('karyawan.store') }}" class="space-y-6" novalidate>
                @csrf

                <!-- Nama Karyawan -->
                <div>
                    <label for="nama" class="galaxy-label">
                        <i data-lucide="user" class="w-4 h-4 inline mr-1"></i>
                        Nama Lengkap <span class="text-[var(--galaxy-nebula-3)]" aria-hidden="true">*</span>
                    </label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama') }}"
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
                              aria-describedby="{{ $errors->has('alamat') ? 'alamat-error' : 'alamat-hint' }}">{{ old('alamat') }}</textarea>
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
                                       {{ old('jenis_kelamin') == $gender ? 'checked' : '' }}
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
                           value="{{ old('no_telp') }}"
                           placeholder="Contoh: 081234567890"
                           class="galaxy-input"
                           autocomplete="tel"
                           aria-describedby="telp-hint">
                    <p id="telp-hint" class="text-[var(--galaxy-text-muted)] text-sm mt-1">Opsional - format: 08xxxxxxxxxx</p>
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
                        Simpan Karyawan
                    </button>
                </div>
            </form>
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