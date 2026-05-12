@extends('layouts.app')

@section('content')

{{-- HEADER --}}
<section class="bg-[#C0272D] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3">Visi & Misi</h1>
        <p class="text-red-100">Arah dan tujuan Kopma Unpas</p>
    </div>
</section>

{{-- VISI --}}
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-red-50 border-l-4 border-[#C0272D] rounded-2xl p-10 text-center">
            <div class="w-16 h-16 bg-[#C0272D] rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-[#C0272D] mb-6">Visi</h2>
            <p class="text-gray-700 text-xl leading-relaxed font-medium">
                "Menjadi koperasi mahasiswa yang unggul, mandiri, dan berdaya saing
                dalam mewujudkan kesejahteraan anggota dan masyarakat."
            </p>
        </div>
    </div>
</section>

{{-- MISI --}}
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-red-50 border-l-4 border-[#C0272D] rounded-2xl p-10 text-center">
            <div class="w-16 h-16 bg-[#C0272D] rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-[#C0272D] mb-6">Visi</h2>
            <p class="text-gray-700 text-xl leading-relaxed font-medium">
                "Menjadi koperasi mahasiswa yang unggul, mandiri, dan berdaya saing
                dalam mewujudkan kesejahteraan anggota dan masyarakat."
            </p>
        </div>
    </div>
</section>

{{-- NILAI --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-[#C0272D] mb-12 text-center">Nilai-Nilai Kami</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            <div class="text-center p-6 bg-red-50 rounded-2xl">
                <div class="text-4xl mb-3">🤝</div>
                <h3 class="font-bold text-gray-800">Kekeluargaan</h3>
                <p class="text-gray-500 text-sm mt-1">Membangun rasa kebersamaan antar anggota</p>
            </div>

            <div class="text-center p-6 bg-red-50 rounded-2xl">
                <div class="text-4xl mb-3">💡</div>
                <h3 class="font-bold text-gray-800">Inovasi</h3>
                <p class="text-gray-500 text-sm mt-1">Terus berinovasi dalam setiap kegiatan</p>
            </div>

            <div class="text-center p-6 bg-red-50 rounded-2xl">
                <div class="text-4xl mb-3">⚖️</div>
                <h3 class="font-bold text-gray-800">Integritas</h3>
                <p class="text-gray-500 text-sm mt-1">Menjunjung tinggi kejujuran dan transparansi</p>
            </div>

            <div class="text-center p-6 bg-red-50 rounded-2xl">
                <div class="text-4xl mb-3">🌱</div>
                <h3 class="font-bold text-gray-800">Berkelanjutan</h3>
                <p class="text-gray-500 text-sm mt-1">Berorientasi pada pertumbuhan jangka panjang</p>
            </div>

        </div>
    </div>
</section>

@endsection
