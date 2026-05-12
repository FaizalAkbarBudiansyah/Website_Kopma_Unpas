@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3">Form Pendaftaran</h1>
        <p class="text-red-100">Pilih jenis pendaftaran yang sesuai</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- Anggota Kopma --}}
            <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-lg transition">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-[#C0272D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-800 mb-3">Keanggotaan Kopma</h2>
                <p class="text-gray-500 text-sm mb-6">Pendaftaran anggota baru, validasi, dan registrasi ulang anggota Kopma Unpas</p>
                <button onclick="document.getElementById('modal-anggota').classList.remove('hidden')"
                        class="w-full bg-[#C0272D] text-white py-3 rounded-xl font-semibold hover:bg-[#9B1B20] transition">
                    Pilih
                </button>
            </div>

            {{-- Tim Komisariat --}}
            <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-lg transition">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-[#C0272D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-800 mb-3">Tim Komisariat</h2>
                <p class="text-gray-500 text-sm mb-6">Pendaftaran untuk bergabung sebagai Tim Komisariat Kopma Unpas</p>
                <a href="{{ route('form.tim.komisariat') }}"
                   class="block w-full bg-[#C0272D] text-white py-3 rounded-xl font-semibold hover:bg-[#9B1B20] transition">
                    Daftar
                </a>
            </div>

            {{-- PBC --}}
            <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-lg transition">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-[#C0272D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-800 mb-3">PBC</h2>
                <p class="text-gray-500 text-sm mb-6">Pendaftaran untuk program PBC (Pasundan Bussiness Club) Kopma Unpas</p>
                <a href="{{ route('form.pbc') }}"
                   class="block w-full bg-[#C0272D] text-white py-3 rounded-xl font-semibold hover:bg-[#9B1B20] transition">
                    Daftar
                </a>
            </div>

        </div>
    </div>
</section>

{{-- Modal Pilihan Anggota --}}
<div id="modal-anggota" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Pilih Jenis Pendaftaran</h2>
            <button onclick="document.getElementById('modal-anggota').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <div class="space-y-3">
            <a href="{{ route('form.anggota.baru') }}"
               class="flex items-center gap-4 p-4 border-2 border-gray-100 rounded-xl hover:border-[#C0272D] hover:bg-red-50 transition group">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center group-hover:bg-[#C0272D] transition">
                    <span class="text-[#C0272D] group-hover:text-white text-lg">✦</span>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Pendaftaran Anggota Baru</p>
                    <p class="text-xs text-gray-500">Daftar sebagai anggota baru Kopma Unpas</p>
                </div>
            </a>
            <a href="{{ route('form.validasi') }}"
               class="flex items-center gap-4 p-4 border-2 border-gray-100 rounded-xl hover:border-[#C0272D] hover:bg-red-50 transition group">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center group-hover:bg-[#C0272D] transition">
                    <span class="text-[#C0272D] group-hover:text-white text-lg">✓</span>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Validasi Pendaftaran Anggota Baru</p>
                    <p class="text-xs text-gray-500">Upload bukti pembayaran SP & SW</p>
                </div>
            </a>
            <a href="{{ route('form.registrasi.ulang') }}"
               class="flex items-center gap-4 p-4 border-2 border-gray-100 rounded-xl hover:border-[#C0272D] hover:bg-red-50 transition group">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center group-hover:bg-[#C0272D] transition">
                    <span class="text-[#C0272D] group-hover:text-white text-lg">↺</span>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Registrasi Ulang Anggota</p>
                    <p class="text-xs text-gray-500">Untuk anggota lama, upload bukti pembayaran</p>
                </div>
            </a>
        </div>
    </div>
</div>

@endsection
