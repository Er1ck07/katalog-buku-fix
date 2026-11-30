@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="min-h-screen">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="{{ route('books.index') }}" class="flex items-center gap-2" aria-label="Katalog Buku Home">
                        <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center">
                            <i data-lucide="book-open" class="w-5 h-5 text-white"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Katalog Buku</span>
                    </a>
                </div>
                <a href="{{ route('books.index') }}" class="btn btn-ghost">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Edit Buku</h1>
            <p class="text-gray-500 mt-1">Perbarui informasi buku di bawah ini</p>
        </div>

        <div class="card p-6">
            <form action="{{ route('books.update', $book) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="mb-5">
                    <label for="title" class="label">Judul Buku <span class="text-red-500">*</span></label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title', $book->title) }}"
                           class="input @error('title') border-red-300 @enderror"
                           placeholder="Masukkan judul buku"
                           required
                           autofocus>
                    @error('title')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Author -->
                <div class="mb-5">
                    <label for="author" class="label">Penulis <span class="text-red-500">*</span></label>
                    <input type="text"
                           id="author"
                           name="author"
                           value="{{ old('author', $book->author) }}"
                           class="input @error('author') border-red-300 @enderror"
                           placeholder="Masukkan nama penulis"
                           required>
                    @error('author')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year -->
                <div class="mb-6">
                    <label for="year" class="label">Tahun Terbit</label>
                    <input type="number"
                           id="year"
                           name="year"
                           value="{{ old('year', $book->year) }}"
                           class="input @error('year') border-red-300 @enderror"
                           placeholder="Contoh: 2024"
                           min="1000"
                           max="{{ date('Y') + 1 }}">
                    @error('year')
                        <p class="error">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-sm mt-1">Kosongkan jika tidak diketahui</p>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>

@push('scripts')
<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endpush
@endsection