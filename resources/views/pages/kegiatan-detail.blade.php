@extends('layouts.app')
@section('content')

{{-- HEADER --}}
<section class="bg-[#C0272D] text-white py-16">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('kegiatan') }}" class="text-red-200 text-sm hover:text-white mb-4 inline-block">← Kembali ke Kegiatan</a>
        <span class="bg-white text-[#C0272D] text-xs font-bold px-3 py-1 rounded-full">{{ $kegiatan->kategori }}</span>
        <h1 class="text-3xl font-bold mt-4 mb-3">{{ $kegiatan->judul }}</h1>
        <p class="text-red-200 text-sm">
            📅 {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }}
        </p>
    </div>
</section>

{{-- FOTO GALLERY --}}
@if($kegiatan->fotos->count() > 0)
<section class="py-10 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        {{-- Foto utama --}}
        <img src="{{ Storage::url($kegiatan->fotos->first()->foto) }}"
             alt="{{ $kegiatan->judul }}"
             class="w-full max-h-[500px] object-cover rounded-2xl shadow-lg mb-4"
             id="foto-utama">

        {{-- Thumbnail foto lainnya --}}
        @if($kegiatan->fotos->count() > 1)
        <div class="grid grid-cols-4 md:grid-cols-6 gap-2 mt-4">
            @foreach($kegiatan->fotos as $i => $foto)
            <img src="{{ Storage::url($foto->foto) }}"
                 alt="Foto {{ $i + 1 }}"
                 onclick="gantiGambar('{{ Storage::url($foto->foto) }}')"
                 class="w-full h-20 object-cover rounded-lg cursor-pointer hover:opacity-80 transition border-2 {{ $i == 0 ? 'border-[#C0272D]' : 'border-transparent' }}"
                 id="thumb-{{ $i }}">
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

{{-- DESKRIPSI --}}
@if($kegiatan->deskripsi)
<section class="py-10 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#C0272D] mb-6">Tentang Kegiatan</h2>
        <div class="bg-white rounded-2xl shadow-sm p-8 prose prose-lg max-w-none
                    prose-headings:text-[#C0272D]
                    prose-strong:text-gray-800
                    prose-li:text-gray-600
                    prose-p:text-gray-600
                    prose-p:leading-relaxed">
            {!! $kegiatan->deskripsi !!}
        </div>
    </div>
</section>
@endif

{{-- TOMBOL KEMBALI --}}
<section class="py-8 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <a href="{{ route('kegiatan') }}"
           class="inline-block bg-[#C0272D] text-white px-8 py-3 rounded-lg hover:bg-[#9B1B20] transition font-semibold">
            ← Lihat Kegiatan Lainnya
        </a>
    </div>
</section>

<script>
function gantiGambar(url) {
    document.getElementById('foto-utama').src = url;
    // Reset semua border thumbnail
    document.querySelectorAll('[id^="thumb-"]').forEach(t => {
        t.classList.remove('border-[#C0272D]');
        t.classList.add('border-transparent');
    });
    // Highlight thumbnail yang dipilih
    event.target.classList.add('border-[#C0272D]');
    event.target.classList.remove('border-transparent');
}
</script>

@endsection
