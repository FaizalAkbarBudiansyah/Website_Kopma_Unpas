@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <a href="{{ route('kepengurusan') }}" class="text-red-200 text-sm hover:text-white mb-4 inline-block">← Kembali</a>
        <h1 class="text-4xl font-bold mb-3">Kepengurusan {{ $kepengurusan->tahun }}</h1>
        @if($kepengurusan->aktif)
            <span class="bg-white text-[#C0272D] text-sm font-bold px-4 py-1 rounded-full">Kepengurusan Aktif</span>
        @endif
    </div>
</section>

{{-- Foto Struktur Organisasi --}}
@if($kepengurusan->foto_struktur)
<section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold text-[#C0272D] mb-6">Struktur Organisasi</h2>
        <img src="{{ Storage::url($kepengurusan->foto_struktur) }}"
             alt="Struktur Organisasi {{ $kepengurusan->tahun }}"
             class="w-full rounded-2xl shadow-lg">
    </div>
</section>
@endif

{{-- Visi Misi Ketua Umum --}}
@if($kepengurusan->visi_ketua || $kepengurusan->misi_ketua)
<section class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#C0272D] mb-8 text-center">Visi & Misi Ketua Umum</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @if($kepengurusan->visi_ketua)
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-gray-800 mb-3">Visi</h3>
                <p class="text-gray-600 leading-relaxed">{{ $kepengurusan->visi_ketua }}</p>
            </div>
            @endif
            @if($kepengurusan->misi_ketua)
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-gray-800 mb-3">Misi</h3>
                <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $kepengurusan->misi_ketua }}</p>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- Daftar Pengurus --}}
<section class="py-12 bg-white">
    <div class="max-w-5xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#C0272D] mb-8 text-center">Susunan Pengurus</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($kepengurusan->pengurus as $p)
            <div class="text-center">
                @if($p->foto)
                    <img src="{{ Storage::url($p->foto) }}"
                         class="w-24 h-24 rounded-full object-cover mx-auto mb-3 shadow">
                @else
                    <div class="w-24 h-24 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-3 shadow">
                        <span class="text-[#C0272D] text-2xl font-bold">{{ strtoupper(substr($p->nama, 0, 1)) }}</span>
                    </div>
                @endif
                <p class="font-semibold text-gray-800 text-sm">{{ $p->nama }}</p>
                <p class="text-xs text-[#C0272D] mt-1">{{ $p->jabatan }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
