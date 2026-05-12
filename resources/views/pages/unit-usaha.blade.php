@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3">Unit Usaha</h1>
        <p class="text-red-100">Unit usaha yang dikelola Kopma Unpas</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        @if($data->isEmpty())
            <p class="text-center text-gray-400">Belum ada unit usaha.</p>
        @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($data as $unit)
            <div class="bg-white rounded-2xl shadow hover:shadow-md transition overflow-hidden">
                @if($unit->foto)
                    <img src="{{ Storage::url($unit->foto) }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-red-50 flex items-center justify-center">
                        <span class="text-6xl">🏪</span>
                    </div>
                @endif
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $unit->nama }}</h2>
                    @if($unit->lokasi)
                        <p class="text-[#C0272D] text-sm mb-3">📍 {{ $unit->lokasi }}</p>
                    @endif
                    @if($unit->deskripsi)
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $unit->deskripsi }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection
