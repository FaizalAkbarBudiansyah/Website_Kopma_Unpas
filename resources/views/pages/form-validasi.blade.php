@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-12">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('form.anggota') }}" class="text-red-200 text-sm hover:text-white mb-3 inline-block">← Kembali</a>
        <h1 class="text-3xl font-bold">Validasi Pendaftaran Anggota Baru</h1>
        <p class="text-red-100 mt-1">Upload bukti pembayaran SP & SW setelah mendaftar</p>
    </div>
</section>

<section class="py-12 bg-gray-50">
    <div class="max-w-xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 rounded-xl p-5 mb-6 text-center font-semibold">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 rounded-xl p-5 mb-6 text-center font-semibold">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('form.validasi.store') }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">NTA (Nomor Tanda Anggota)</label>
                <input type="text" name="nta" placeholder="contoh: 43.03.26.001" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                <p class="text-xs text-gray-400 mt-1">NTA didapat saat mendaftar sebagai anggota baru</p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Bukti Pembayaran SP (foto/screenshot)</label>
                <input type="file" name="foto_sp" accept="image/*" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Bukti Pembayaran SW (foto/screenshot)</label>
                <input type="file" name="foto_sw" accept="image/*" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2">
            </div>
            <button type="submit" class="w-full bg-[#C0272D] text-white py-3 rounded-xl font-semibold hover:bg-[#9B1B20]">
                Kirim Validasi
            </button>
        </form>
    </div>
</section>
@endsection
