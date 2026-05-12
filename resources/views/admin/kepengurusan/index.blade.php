@extends('layouts.app')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#C0272D]">Admin - Kepengurusan</h1>
        <a href="{{ route('admin.kepengurusan.create') }}"
           class="bg-[#C0272D] text-white px-4 py-2 rounded-lg hover:bg-[#9B1B20]">
            + Tambah Kepengurusan
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($data as $kep)
        <div class="bg-white rounded-xl shadow p-6 border border-gray-100">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $kep->tahun }}</h2>
                    @if($kep->aktif)
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Aktif</span>
                    @endif
                </div>
            </div>
            <p class="text-gray-500 text-sm mt-2">{{ $kep->pengurus->count() }} pengurus terdaftar</p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('admin.kepengurusan.edit', $kep) }}"
                   class="flex-1 text-center bg-blue-50 text-blue-600 px-3 py-2 rounded-lg text-sm hover:bg-blue-100">
                    Edit & Kelola
                </a>
                <form method="POST" action="{{ route('admin.kepengurusan.destroy', $kep) }}"
                      onsubmit="return confirm('Hapus kepengurusan ini?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-50 text-red-500 px-3 py-2 rounded-lg text-sm hover:bg-red-100">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
