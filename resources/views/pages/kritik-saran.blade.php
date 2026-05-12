@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-[#C0272D] mb-2">Kritik & Saran</h1>
    <p class="text-gray-500 text-sm mb-6">Sampaikan kritik, saran, atau pertanyaan kamu untuk KOPMA UNPAS.</p>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('kritik-saran.store') }}"
          class="bg-white rounded-xl shadow p-8 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
            <input type="text" name="nama" value="{{ old('nama') }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                   placeholder="Nama kamu">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(opsional)</span></label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                   placeholder="email@contoh.com">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                <option value="kritik"      {{ old('kategori') == 'kritik'      ? 'selected' : '' }}>Kritik</option>
                <option value="saran"       {{ old('kategori') == 'saran'       ? 'selected' : '' }}>Saran</option>
                <option value="pertanyaan"  {{ old('kategori') == 'pertanyaan'  ? 'selected' : '' }}>Pertanyaan</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Pesan <span class="text-red-500">*</span></label>
            <textarea name="pesan" rows="5"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                      placeholder="Tulis pesan kamu di sini...">{{ old('pesan') }}</textarea>
        </div>

        <button type="submit"
                class="w-full bg-[#C0272D] text-white py-3 rounded-lg font-semibold hover:bg-[#9B1B20] transition">
            Kirim Pesan
        </button>
    </form>
</div>
@endsection
