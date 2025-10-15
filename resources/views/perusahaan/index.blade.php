@extends('layouts.app')

@section('title', 'Daftar Perusahaan')

@section('content')
<div class="container mx-auto py-16 px-6">
    <h1 class="text-4xl font-extrabold text-center text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 mb-14">
        🏢 Mitra Perusahaan
    </h1>

    <!-- Form Pencarian + Filter -->
    <form action="{{ route('perusahaan.index') }}" method="GET" 
          class="max-w-4xl mx-auto mb-14 bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-lg border border-gray-100">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

            <!-- Search -->
            <div class="flex items-center border rounded-xl overflow-hidden shadow-sm col-span-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="flex-1 px-4 py-3 text-gray-700 focus:outline-none"
                    placeholder="🔍 Cari nama atau alamat perusahaan...">
                <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 hover:opacity-90 transition">
                    Cari
                </button>
            </div>

            <!-- Filter Kategori -->
            <select name="kategori" onchange="this.form.submit()"
                class="border px-4 py-3 rounded-xl text-gray-700 shadow-sm focus:ring-2 focus:ring-blue-500">
                <option value="">📂 Semua Kategori</option>
                @foreach($kategori as $k)
                    <option value="{{ $k }}" {{ request('kategori') == $k ? 'selected' : '' }}>
                        {{ $k }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    <!-- Grid Perusahaan -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($perusahaans as $perusahaan)
        <div class="bg-white/90 backdrop-blur-md p-8 rounded-3xl shadow-xl border border-gray-100 hover:shadow-2xl transition transform hover:-translate-y-2">
            
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                @if($perusahaan->logo)
                    <img src="{{ asset('storage/' . $perusahaan->logo) }}" 
                         class="w-24 h-24 object-cover rounded-full ring-4 ring-blue-500/20">
                @else
                    <div class="w-24 h-24 flex items-center justify-center rounded-full bg-gradient-to-r from-blue-500 to-purple-600 text-white text-2xl font-bold">
                        {{ strtoupper(substr($perusahaan->nama,0,2)) }}
                    </div>
                @endif
            </div>

            <!-- Info -->
            <h2 class="text-xl font-bold text-gray-800 text-center">{{ $perusahaan->nama }}</h2>
            <p class="text-gray-500 text-center text-sm mt-1">📅 Gabung: {{ $perusahaan->tahun_gabung }}</p>
            <p class="mt-4 text-gray-600 text-center text-sm leading-relaxed">📍 {{ $perusahaan->alamat }}</p>

            <!-- Label -->
            <div class="mt-5 flex justify-center gap-2 flex-wrap">
                @if($perusahaan->kategori)
                    <span class="inline-block bg-gradient-to-r from-red-100 to-red-200 text-red-700 text-xs px-3 py-1 rounded-full">
                        {{ $perusahaan->kategori }}
                    </span>
                @endif
                @if($perusahaan->mou)
                    <span class="inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white text-xs px-3 py-1 rounded-full">
                        MOU
                    </span>
                @endif
            </div>

            <!-- Tombol -->
            <div class="mt-8 flex justify-center">
                <a href="{{ route('perusahaan.show', $perusahaan) }}" 
                   class="px-6 py-2 text-sm font-semibold text-white rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:opacity-90 transition">
                   📋 Detail Perusahaan
                </a>
            </div>
        </div>
        @empty
        <p class="text-center text-gray-500 col-span-3">🚫 Tidak ada perusahaan ditemukan.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-14 flex justify-center">
        {{ $perusahaans->appends(request()->query())->links() }}
    </div>
</div>
@endsection
