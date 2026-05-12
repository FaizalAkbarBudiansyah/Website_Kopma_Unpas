@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
<section class="bg-[#C0272D] text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Kopma" class="h-24 w-auto mx-auto mb-6">
        <h1 class="text-4xl font-bold mb-4">Koperasi Mahasiswa Universitas Pasundan</h1>
        <p class="text-red-100 text-lg max-w-2xl mx-auto">
            Membangun jiwa kewirausahaan dan kemandirian mahasiswa melalui koperasi.
        </p>
        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('profil') }}"
               class="bg-white text-[#C0272D] font-bold px-6 py-3 rounded-lg hover:bg-red-50 transition">
                Tentang Kami
            </a>
            <a href="{{ route('form-anggota') }}"
               class="border-2 border-white text-white font-bold px-6 py-3 rounded-lg hover:bg-[#9B1B20] transition">
                Daftar Anggota
            </a>
        </div>
    </div>
</section>

{{-- SEJARAH SINGKAT --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-[#C0272D] mb-4">Sejarah Kopma Unpas</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Koperasi Mahasiswa Universitas Pasundan (Kopma Unpas) didirikan sebagai wadah
                    bagi mahasiswa untuk belajar berkoperasi dan mengembangkan jiwa kewirausahaan.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Sejak berdiri, Kopma Unpas terus berkembang dan aktif dalam berbagai kegiatan
                    ekonomi, sosial, dan pendidikan di lingkungan kampus Universitas Pasundan.
                </p>
                <a href="{{ route('profil') }}" class="inline-block mt-6 text-[#C0272D] font-semibold hover:underline">
                    Baca selengkapnya →
                </a>
            </div>
            <div class="bg-red-50 rounded-2xl p-8 text-center">
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-white rounded-xl p-6 shadow-sm">
                        <p class="text-4xl font-bold text-[#C0272D]">10+</p>
                        <p class="text-gray-500 text-sm mt-1">Tahun Berdiri</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm">
                        <p class="text-4xl font-bold text-[#C0272D]">500+</p>
                        <p class="text-gray-500 text-sm mt-1">Anggota Aktif</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm">
                        <p class="text-4xl font-bold text-[#C0272D]">5+</p>
                        <p class="text-gray-500 text-sm mt-1">Unit Usaha</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm">
                        <p class="text-4xl font-bold text-[#C0272D]">20+</p>
                        <p class="text-gray-500 text-sm mt-1">Kegiatan/Tahun</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- VISI MISI SINGKAT --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-[#C0272D] mb-12">Visi & Misi</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-2xl p-8 shadow-sm text-left">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[#C0272D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Visi</h3>
                <p class="text-gray-600 leading-relaxed">
                    Menjadi koperasi mahasiswa yang unggul, mandiri, dan berdaya saing
                    dalam mewujudkan kesejahteraan anggota dan masyarakat.
                </p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm text-left">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[#C0272D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Misi</h3>
                <ul class="text-gray-600 space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-[#C0272D] mt-1">•</span>
                        Mengembangkan jiwa kewirausahaan mahasiswa
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-[#C0272D] mt-1">•</span>
                        Mengelola unit usaha secara profesional
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-[#C0272D] mt-1">•</span>
                        Meningkatkan kesejahteraan anggota koperasi
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection
