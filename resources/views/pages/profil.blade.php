@extends('layouts.app')

@section('content')

{{-- HEADER --}}
<section class="bg-[#C0272D] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3">Profil & Sejarah</h1>
        <p class="text-red-100">Mengenal lebih dekat Kopma Unpas</p>
    </div>
</section>

{{-- PROFIL --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-[#C0272D] mb-6">Tentang Kopma Unpas</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Koperasi Mahasiswa Universitas Pasundan (Kopma Unpas) adalah organisasi
                    koperasi yang beranggotakan mahasiswa Universitas Pasundan Bandung.
                </p>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Kopma Unpas hadir sebagai wadah bagi mahasiswa untuk belajar berkoperasi,
                    mengembangkan jiwa kewirausahaan, serta melatih kemampuan manajerial dan
                    kepemimpinan dalam dunia nyata.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Dengan berbagai unit usaha yang dikelola secara profesional, Kopma Unpas
                    memberikan manfaat nyata bagi anggota dan civitas akademika Unpas.
                </p>
            </div>
            <div class="flex justify-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Kopma Unpas" class="h-64 w-auto">
            </div>
        </div>
    </div>
</section>

{{-- SEJARAH --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-[#C0272D] mb-12 text-center">Sejarah Singkat</h2>

        {{-- Timeline --}}
        <div class="relative">
            <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-0.5 bg-red-200"></div>

            <div class="space-y-12">
                {{-- Item 1 --}}
                <div class="flex items-center gap-8">
                    <div class="w-1/2 text-right pr-8">
                        <h3 class="font-bold text-gray-800 text-lg">Pendirian</h3>
                        <p class="text-gray-600 text-sm mt-1">Kopma Unpas resmi didirikan sebagai wadah koperasi mahasiswa di lingkungan Universitas Pasundan.</p>
                    </div>
                    <div class="w-8 h-8 bg-[#C0272D] rounded-full flex items-center justify-center z-10 flex-shrink-0">
                        <div class="w-3 h-3 bg-white rounded-full"></div>
                    </div>
                    <div class="w-1/2 pl-8">
                        <span class="bg-red-100 text-[#C0272D] font-bold px-3 py-1 rounded-full text-sm">Awal Berdiri</span>
                    </div>
                </div>

                {{-- Item 2 --}}
                <div class="flex items-center gap-8">
                    <div class="w-1/2 text-right pr-8">
                        <span class="bg-red-100 text-[#C0272D] font-bold px-3 py-1 rounded-full text-sm">Pengembangan</span>
                    </div>
                    <div class="w-8 h-8 bg-[#C0272D] rounded-full flex items-center justify-center z-10 flex-shrink-0">
                        <div class="w-3 h-3 bg-white rounded-full"></div>
                    </div>
                    <div class="w-1/2 pl-8">
                        <h3 class="font-bold text-gray-800 text-lg">Pembukaan Unit Usaha</h3>
                        <p class="text-gray-600 text-sm mt-1">Kopma Unpas mulai membuka dan mengembangkan berbagai unit usaha untuk melayani kebutuhan mahasiswa.</p>
                    </div>
                </div>

                {{-- Item 3 --}}
                <div class="flex items-center gap-8">
                    <div class="w-1/2 text-right pr-8">
                        <h3 class="font-bold text-gray-800 text-lg">Pertumbuhan Anggota</h3>
                        <p class="text-gray-600 text-sm mt-1">Jumlah anggota terus bertumbuh dengan program rekrutmen dan kegiatan yang semakin beragam.</p>
                    </div>
                    <div class="w-8 h-8 bg-[#C0272D] rounded-full flex items-center justify-center z-10 flex-shrink-0">
                        <div class="w-3 h-3 bg-white rounded-full"></div>
                    </div>
                    <div class="w-1/2 pl-8">
                        <span class="bg-red-100 text-[#C0272D] font-bold px-3 py-1 rounded-full text-sm">Berkembang</span>
                    </div>
                </div>

                {{-- Item 4 --}}
                <div class="flex items-center gap-8">
                    <div class="w-1/2 text-right pr-8">
                        <span class="bg-red-100 text-[#C0272D] font-bold px-3 py-1 rounded-full text-sm">Sekarang</span>
                    </div>
                    <div class="w-8 h-8 bg-[#C0272D] rounded-full flex items-center justify-center z-10 flex-shrink-0">
                        <div class="w-3 h-3 bg-white rounded-full"></div>
                    </div>
                    <div class="w-1/2 pl-8">
                        <h3 class="font-bold text-gray-800 text-lg">Kopma Unpas Hari Ini</h3>
                        <p class="text-gray-600 text-sm mt-1">Terus berinovasi dan berkontribusi nyata bagi mahasiswa dan masyarakat sekitar kampus.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
