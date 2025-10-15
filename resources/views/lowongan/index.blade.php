@extends('layouts.app')

@section('title', 'Info Lowongan')

@section('content')
<div class="container mx-auto py-12">
    <h1 class="text-3xl font-bold text-center text-blue-600 mb-10">💼 Info Lowongan Kerja</h1>

    <!-- Form Pencarian + Filter -->
<form action="{{ route('lowongan.index') }}" method="GET" class="max-w-3xl mx-auto mb-10">
    <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
        
        <!-- Search -->
        <div class="flex items-center border rounded-lg overflow-hidden shadow-sm flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                class="flex-1 px-4 py-2 text-gray-700 focus:outline-none"
                placeholder="Cari posisi, perusahaan, atau kompetensi...">
            <button class="bg-blue-600 text-white px-4 py-2 hover:bg-blue-700">🔍</button>
        </div>

        <div class="flex gap-3">
            <!-- Filter Kompetensi -->
            <select name="kompetensi" onchange="this.form.submit()"
                class="border px-4 py-2 rounded-lg text-gray-700 shadow-sm">
                <option value="">🎓 Semua Kompetensi</option>
                @foreach($kompetensis as $k)
                    <option value="{{ $k }}" {{ request('kompetensi') == $k ? 'selected' : '' }}>
                        {{ $k }}
                    </option>
                @endforeach
            </select>

            <!-- Filter Sort -->
            <select name="sort" onchange="this.form.submit()"
                class="border px-4 py-2 rounded-lg text-gray-700 shadow-sm">
                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>📅 Terbaru</option>
                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>📅 Terlama</option>
            </select>
        </div>
    </div>
</form>

   <!-- Grid Lowongan -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($lowongans as $lowongan)
    <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition transform hover:-translate-y-1 border border-gray-200 p-6">
        
        <!-- Header perusahaan -->
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 flex items-center justify-center bg-yellow-100 text-yellow-600 rounded-full text-xl font-bold">
                💼
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $lowongan->nama_perusahaan }}</h2>
                <p class="text-xs text-gray-500">📅 {{ \Carbon\Carbon::parse($lowongan->tanggal)->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Posisi -->
        <h3 class="text-blue-600 font-semibold text-base mb-2">{{ $lowongan->posisi }}</h3>
        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
            {{ $lowongan->deskripsi }}
        </p>

        <!-- Kompetensi -->
        <span class="inline-block bg-blue-50 text-blue-600 text-xs px-3 py-1 rounded-full font-medium">
            {{ $lowongan->kompetensi }}
        </span>

        <!-- Tombol -->
        <div class="mt-6 flex justify-between items-center">
            <a href="#" class="text-sm text-gray-600 hover:text-blue-600 transition">Detail →</a>
            <a href="#"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm shadow-md transition">
               Lamar Sekarang
            </a>
        </div>
    </div>
    @empty
        <p class="text-center text-gray-500 col-span-3">🚫 Tidak ada lowongan ditemukan.</p>
    @endforelse
</div>

    <!-- Pagination -->
    <div class="mt-10 flex justify-center">
        {{ $lowongans->appends(['search' => request('search')])->links() }}
    </div>
</div>
@endsection
