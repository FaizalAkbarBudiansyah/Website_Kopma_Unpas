@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-[#C0272D] mb-6">Edit Unit Usaha</h1>

    <form method="POST" action="{{ route('admin.unit-usaha.update', $unitUsaha->id) }}" enctype="multipart/form-data"
          class="bg-white rounded-xl shadow p-8 space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Unit Usaha</label>
            <input type="text" name="nama" value="{{ $unitUsaha->nama }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Lokasi</label>
            <input type="text" name="lokasi" value="{{ $unitUsaha->lokasi }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">{{ $unitUsaha->deskripsi }}</textarea>
        </div>
        @if($unitUsaha->foto)
        <div>
            <p class="text-sm text-gray-500 mb-2">Foto saat ini:</p>
            <img src="{{ Storage::url($unitUsaha->foto) }}" class="h-40 rounded-lg object-cover">
        </div>
        @endif
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Ganti Foto</label>
            <input type="file" name="foto" accept="image/*"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Urutan Tampil</label>
            <input type="number" name="urutan" value="{{ $unitUsaha->urutan }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="aktif" id="aktif" class="w-4 h-4 accent-[#C0272D]" {{ $unitUsaha->aktif ? 'checked' : '' }}>
            <label for="aktif" class="text-sm text-gray-700">Aktif (tampil di halaman publik)</label>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-[#C0272D] text-white px-6 py-2 rounded-lg hover:bg-[#9B1B20]">Update</button>
            <a href="{{ route('admin.unit-usaha.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection
