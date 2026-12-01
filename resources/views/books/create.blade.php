@extends('layouts.app')

@section('title', 'Tambah Buku Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Tambah Buku Baru</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">Isi formulir di bawah untuk menambahkan buku ke katalog</p>
    </header>

    <form method="POST" action="{{ route('books.store') }}" class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 sm:p-8 space-y-6" novalidate>
        @csrf

        <!-- Title -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                Judul Buku <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <input type="text"
                   id="title"
                   name="title"
                   value="{{ old('title') }}"
                   required
                   maxlength="255"
                   class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow"
                   aria-describedby="title-error"
                   aria-required="true"
                   autofocus>
            @error('title')
                <p id="title-error" class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <!-- Author -->
        <div>
            <label for="author" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                Penulis <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <input type="text"
                   id="author"
                   name="author"
                   value="{{ old('author') }}"
                   required
                   maxlength="255"
                   class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow"
                   aria-describedby="author-error"
                   aria-required="true">
            @error('author')
                <p id="author-error" class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <!-- ISBN & Year Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label for="isbn" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    ISBN
                </label>
                <input type="text"
                       id="isbn"
                       name="isbn"
                       value="{{ old('isbn') }}"
                       maxlength="13"
                       placeholder="978-1234567890"
                       class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow"
                       aria-describedby="isbn-hint isbn-error">
                @error('isbn')
                    <p id="isbn-error" class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
                <p id="isbn-hint" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Opsional, 10 atau 13 digit</p>
            </div>

            <div>
                <label for="year" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    Tahun Terbit
                </label>
                <input type="number"
                       id="year"
                       name="year"
                       value="{{ old('year') }}"
                       min="1000"
                       max="{{ date('Y') + 1 }}"
                       placeholder="{{ date('Y') }}"
                       class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow"
                       aria-describedby="year-error">
                @error('year')
                    <p id="year-error" class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Genre -->
        <div>
            <label for="genre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                Genre / Kategori
            </label>
            <div class="relative">
                <input type="text"
                       id="genre"
                       name="genre"
                       value="{{ old('genre') }}"
                       maxlength="100"
                       list="genres-list"
                       placeholder="Contoh: Fiksi, Non-Fiksi, Sejarah, dll."
                       class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow"
                       aria-describedby="genre-hint">
                <datalist id="genres-list">
                    @foreach(['Fiksi', 'Non-Fiksi', 'Sejarah', 'Sains', 'Teknologi', 'Biografi', 'Pendidikan', 'Anak-anak', 'Remaja', 'Misteri', 'Fantasi', 'Romance', 'Thriller', 'Horror', 'Sastra', 'Filosofi', 'Agama', 'Self-Help', 'Bisnis', 'Lainnya'] as $g)
                        <option value="{{ $g }}">{{ $g }}</option>
                    @endforeach
                </datalist>
            </div>
            <p id="genre-hint" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Opsional, pilih atau ketik genre baru</p>
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                Deskripsi / Sinopsis
            </label>
            <textarea id="description"
                      name="description"
                      rows="4"
                      maxlength="2000"
                      placeholder="Tulis sinopsis singkat buku..."
                      class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow resize-y min-h-[100px]"
                      aria-describedby="description-hint description-count"></textarea>
            <div class="flex justify-between mt-1.5">
                <p id="description-hint" class="text-xs text-gray-500 dark:text-gray-400">Opsional, maksimal 2000 karakter</p>
                <p id="description-count" class="text-xs text-gray-400 dark:text-gray-500" aria-live="polite">0 / 2000</p>
            </div>
        </div>

        <!-- Cover Image URL -->
        <div>
            <label for="cover_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                URL Cover Buku
            </label>
            <div class="relative">
                <input type="url"
                       id="cover_image"
                       name="cover_image"
                       value="{{ old('cover_image') }}"
                       maxlength="500"
                       placeholder="https://example.com/cover.jpg"
                       class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow pr-12"
                       aria-describedby="cover-hint cover-error">
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            @error('cover_image')
                <p id="cover-error" class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
            <p id="cover-hint" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Opsional, URL gambar cover (JPG, PNG, WebP)</p>

            <!-- Preview -->
            <div id="cover-preview" class="mt-3 hidden">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Pratinjau:</p>
                <img id="cover-img" src="" alt="Pratinjau cover" class="max-h-48 rounded-lg border border-gray-200 dark:border-gray-700">
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                    :disabled="submitting"
                    x-data="{ submitting: false }">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span x-text="submitting ? 'Menyimpan...' : 'Simpan Buku'">Simpan Buku</span>
            </button>
            <a href="{{ route('books.index') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Character counter for description
        const description = document.getElementById('description');
        const countEl = document.getElementById('description-count');
        if (description && countEl) {
            description.addEventListener('input', () => {
                countEl.textContent = `${description.value.length} / 2000`;
            });
        }

        // Cover image preview
        const coverInput = document.getElementById('cover_image');
        const coverPreview = document.getElementById('cover-preview');
        const coverImg = document.getElementById('cover-img');
        if (coverInput && coverPreview && coverImg) {
            coverInput.addEventListener('input', () => {
                const url = coverInput.value.trim();
                if (url) {
                    coverImg.src = url;
                    coverImg.onload = () => coverPreview.classList.remove('hidden');
                    coverImg.onerror = () => coverPreview.classList.add('hidden');
                } else {
                    coverPreview.classList.add('hidden');
                }
            });
        }

        // Form submit handling
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', (e) => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.querySelector('span').textContent = 'Menyimpan...';
                }
            });
        }
    });
</script>
@endpush