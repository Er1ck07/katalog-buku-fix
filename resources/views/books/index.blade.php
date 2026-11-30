@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
<div class="min-h-screen">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="{{ route('books.index') }}" class="flex items-center gap-2" aria-label="Katalog Buku Home">
                        <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center">
                            <i data-lucide="book-open" class="w-5 h-5 text-white"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Katalog Buku</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Daftar Buku</h1>
                <p class="text-gray-500 mt-1">Kelola koleksi buku Anda</p>
            </div>
            <a href="{{ route('books.create') }}" class="btn btn-primary">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Buku
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3" data-auto-dismiss role="alert">
                <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                <span class="text-green-800 font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Books Table -->
        <div class="card overflow-hidden">
            @if($books->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="w-12">No</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th class="w-32">Tahun</th>
                                <th class="w-48 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($books as $index => $book)
                                <tr>
                                    <td class="text-gray-500 font-medium">{{ $index + 1 }}</td>
                                    <td class="font-medium text-gray-900">{{ $book->title }}</td>
                                    <td class="text-gray-600">{{ $book->author }}</td>
                                    <td>
                                        @if($book->year)
                                            <span class="badge badge-blue">{{ $book->year }}</span>
                                        @else
                                            <span class="badge badge-gray">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('books.edit', $book) }}" class="btn btn-ghost btn-sm" title="Edit">
                                                <i data-lucide="edit" class="w-4 h-4"></i>
                                            </a>
                                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn btn-ghost btn-sm text-red-600 hover:text-red-700 hover:bg-red-50" title="Hapus">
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
            @else
                <div class="text-center py-16">
                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="book-open" class="w-8 h-8 text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada buku</h3>
                    <p class="text-gray-500 mb-6">Mulai tambahkan buku pertama ke katalog Anda</p>
                    <a href="{{ route('books.create') }}" class="btn btn-primary">
                        <i data-lucide="book-plus" class="w-4 h-4"></i>
                        Tambah Buku Pertama
                    </a>
                </div>
            @endif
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