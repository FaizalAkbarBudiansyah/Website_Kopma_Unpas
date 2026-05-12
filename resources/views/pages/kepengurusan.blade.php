@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3">Kepengurusan</h1>
        <p class="text-red-100">Pilih tahun kepengurusan untuk melihat detail</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4">
        @if($data->isEmpty())
            <p class="text-center text-gray-400">Belum ada data kepengurusan.</p>
        @else
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($data as $kep)
            <a href="{{ route('kepengurusan.detail', $kep) }}"
               class="bg-white rounded-2xl shadow hover:shadow-md transition p-8 text-center group">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-[#C0272D] transition">
                    <svg class="w-8 h-8 text-[#C0272D] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $kep->tahun }}</h2>
                @if($kep->aktif)
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full mt-2 inline-block">Aktif</span>
                @endif
                <p class="text-gray-400 text-sm mt-2">{{ $kep->pengurus->count() }} pengurus</p>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection
