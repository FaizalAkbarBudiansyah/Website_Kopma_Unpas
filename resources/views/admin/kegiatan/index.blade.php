@extends('layouts.app')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#C0272D]">Admin - Kegiatan</h1>
        <a href="{{ route('admin.kegiatan.create') }}"
           class="bg-[#C0272D] text-white px-4 py-2 rounded-lg hover:bg-[#9B1B20]">
            + Tambah Kegiatan
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Foto</th>
                    <th class="px-4 py-3 text-left">Judul</th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($data as $k)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        @if($k->foto)
                            <img src="{{ Storage::url($k->foto) }}" class="w-16 h-12 object-cover rounded">
                        @else
                            <div class="w-16 h-12 bg-red-50 rounded flex items-center justify-center text-xl">📅</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $k->judul }}</td>
                    <td class="px-4 py-3">
                        <span class="bg-red-100 text-[#C0272D] px-2 py-1 rounded-full text-xs">{{ $k->kategori }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.kegiatan.edit', $k) }}"
                               class="text-blue-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.kegiatan.destroy', $k) }}"
                                  onsubmit="return confirm('Hapus kegiatan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
