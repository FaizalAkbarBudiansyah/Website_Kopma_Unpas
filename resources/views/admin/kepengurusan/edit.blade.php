@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-[#C0272D] mb-2">Edit Kepengurusan {{ $kepengurusan->tahun }}</h1>
    <p class="text-gray-500 mb-6 text-sm">Edit info umum di atas, lalu kelola anggota pengurus di bawah.</p>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Form Edit Info Kepengurusan --}}
    <form method="POST" action="{{ route('admin.kepengurusan.update', $kepengurusan->id) }}" enctype="multipart/form-data"
          class="bg-white rounded-xl shadow p-8 space-y-5 mb-10">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Kepengurusan</label>
            <input type="text" name="tahun" value="{{ $kepengurusan->tahun }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
        </div>
        @if($kepengurusan->foto_struktur)
        <div>
            <p class="text-sm text-gray-500 mb-2">Foto struktur saat ini:</p>
            <img src="{{ Storage::url($kepengurusan->foto_struktur) }}" class="h-40 rounded-lg object-cover">
        </div>
        @endif
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Ganti Foto Struktur Organisasi</label>
            <input type="file" name="foto_struktur" accept="image/*"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Visi Ketua Umum</label>
            <textarea name="visi_ketua" rows="3"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">{{ $kepengurusan->visi_ketua }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Misi Ketua Umum</label>
            <textarea name="misi_ketua" rows="4"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">{{ $kepengurusan->misi_ketua }}</textarea>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="aktif" id="aktif" class="w-4 h-4 accent-[#C0272D]" {{ $kepengurusan->aktif ? 'checked' : '' }}>
            <label for="aktif" class="text-sm text-gray-700">Tandai sebagai kepengurusan aktif</label>
        </div>
        <button type="submit" class="bg-[#C0272D] text-white px-6 py-2 rounded-lg hover:bg-[#9B1B20]">Update</button>
    </form>

    {{-- Daftar Pengurus --}}
    <div class="bg-white rounded-xl shadow p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Daftar Pengurus</h2>

        <div class="space-y-3 mb-8">
            @forelse($kepengurusan->pengurus as $p)
            <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg">
                @if($p->foto)
                    <img src="{{ Storage::url($p->foto) }}" class="w-12 h-12 rounded-full object-cover">
                @else
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center text-[#C0272D] font-bold">
                        {{ strtoupper(substr($p->nama, 0, 1)) }}
                    </div>
                @endif
                <div class="flex-1">
                    <p class="font-semibold text-gray-800">{{ $p->nama }}</p>
                    <p class="text-sm text-gray-500">{{ $p->jabatan }}</p>
                </div>
                <form method="POST" action="{{ route('admin.pengurus.destroy', $p->id) }}"
                      onsubmit="return confirm('Hapus pengurus ini?')">
                    @csrf @method('DELETE')
                    <button class="text-red-500 text-sm hover:underline">Hapus</button>
                </form>
            </div>
            @empty
            <p class="text-gray-400 text-sm">Belum ada pengurus ditambahkan.</p>
            @endforelse
        </div>

        {{-- Form Tambah Pengurus --}}
        <div class="border-t pt-6">
            <h3 class="font-bold text-gray-700 mb-4">Tambah Pengurus</h3>
            <form method="POST"
                  action="/admin/kepengurusan/{{ $kepengurusan->id }}/pengurus"
                  enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jabatan</label>
                        <select name="jabatan" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                            @foreach($jabatanList as $j)
                                <option value="{{ $j }}">{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" placeholder="Nama pengurus"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Foto (opsional)</label>
                        <input type="file" name="foto" accept="image/*"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="urutan" placeholder="1, 2, 3..."
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                    </div>
                </div>
                <button type="submit" class="bg-[#C0272D] text-white px-6 py-2 rounded-lg hover:bg-[#9B1B20]">
                    + Tambah Pengurus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
