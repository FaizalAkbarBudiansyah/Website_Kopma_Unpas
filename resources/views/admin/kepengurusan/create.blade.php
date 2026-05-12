@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-[#C0272D] mb-6">Tambah Kepengurusan Baru</h1>

    <form method="POST" action="{{ route('admin.kepengurusan.store') }}" enctype="multipart/form-data"
          class="bg-white rounded-xl shadow p-8 space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Kepengurusan</label>
            <input type="text" name="tahun" placeholder="contoh: 2024/2025"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                   value="{{ old('tahun') }}">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Foto Struktur Organisasi</label>
            <input type="file" name="foto_struktur" accept="image/*"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Visi Ketua Umum</label>
            <textarea name="visi_ketua" rows="3"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                      placeholder="Tulis visi ketua umum...">{{ old('visi_ketua') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Misi Ketua Umum</label>
            <textarea name="misi_ketua" rows="4"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                      placeholder="Tulis misi ketua umum...">{{ old('misi_ketua') }}</textarea>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="aktif" id="aktif" class="w-4 h-4 accent-[#C0272D]">
            <label for="aktif" class="text-sm text-gray-700">Tandai sebagai kepengurusan aktif</label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-[#C0272D] text-white px-6 py-2 rounded-lg hover:bg-[#9B1B20]">Simpan</button>
            <a href="{{ route('admin.kepengurusan.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection
