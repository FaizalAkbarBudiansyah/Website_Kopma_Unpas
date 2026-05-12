@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <a href="{{ route('admin.kritik-saran.index') }}" class="text-sm text-gray-500 hover:underline mb-4 inline-block">← Kembali</a>
    <h1 class="text-2xl font-bold text-[#C0272D] mb-6">Detail Pesan</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow p-8 space-y-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-400 text-xs mb-1">Nama</p>
                <p class="font-semibold">{{ $kritikSaran->nama }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Email</p>
                <p class="font-semibold">{{ $kritikSaran->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Kategori</p>
                <p class="font-semibold capitalize">{{ $kritikSaran->kategori }}</p>
            </div>
            <div>
                <p class="text-gray-400 text-xs mb-1">Tanggal</p>
                <p class="font-semibold">{{ $kritikSaran->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <div>
            <p class="text-gray-400 text-xs mb-1">Pesan</p>
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 whitespace-pre-wrap">{{ $kritikSaran->pesan }}</div>
        </div>

        <div class="flex gap-3 pt-2">
            <form method="POST" action="{{ route('admin.kritik-saran.status', $kritikSaran) }}">
                @csrf @method('PATCH')
                @if($kritikSaran->status === 'belum_dibaca')
                    <input type="hidden" name="status" value="sudah_dibaca">
                    <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700">
                        Tandai Sudah Dibaca
                    </button>
                @else
                    <input type="hidden" name="status" value="belum_dibaca">
                    <button class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300">
                        Tandai Belum Dibaca
                    </button>
                @endif
            </form>

            <form method="POST" action="{{ route('admin.kritik-saran.destroy', $kritikSaran) }}"
                  onsubmit="return confirm('Hapus pesan ini?')">
                @csrf @method('DELETE')
                <button class="bg-red-100 text-red-600 px-4 py-2 rounded-lg text-sm hover:bg-red-200">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
