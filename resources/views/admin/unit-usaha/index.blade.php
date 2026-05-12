@extends('layouts.app')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#C0272D]">Admin - Unit Usaha</h1>
        <a href="{{ route('admin.unit-usaha.create') }}"
           class="bg-[#C0272D] text-white px-4 py-2 rounded-lg hover:bg-[#9B1B20]">
            + Tambah Unit Usaha
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($data as $unit)
        <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
            @if($unit->foto)
                <img src="{{ Storage::url($unit->foto) }}" class="w-full h-40 object-cover rounded-lg mb-4">
            @else
                <div class="w-full h-40 bg-red-50 rounded-lg mb-4 flex items-center justify-center">
                    <span class="text-[#C0272D] text-4xl">🏪</span>
                </div>
            @endif
            <h2 class="font-bold text-gray-800">{{ $unit->nama }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ $unit->lokasi }}</p>
            @if(!$unit->aktif)
                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full">Nonaktif</span>
            @endif
            <div class="mt-4 flex gap-2">
                <a href="{{ route('admin.unit-usaha.edit', $unit) }}"
                   class="flex-1 text-center bg-blue-50 text-blue-600 px-3 py-2 rounded-lg text-sm hover:bg-blue-100">
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.unit-usaha.destroy', $unit) }}"
                      onsubmit="return confirm('Hapus unit usaha ini?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-50 text-red-500 px-3 py-2 rounded-lg text-sm hover:bg-red-100">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <p class="text-gray-400 col-span-3">Belum ada unit usaha.</p>
        @endforelse
    </div>
</div>
@endsection
