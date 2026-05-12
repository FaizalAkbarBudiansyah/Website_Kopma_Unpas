@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold mb-3">Kegiatan</h1>
        <p class="text-red-100">Dokumentasi kegiatan Kopma Unpas</p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Filter Kategori --}}
        @if($kategori->count() > 0)
        <div class="flex flex-wrap gap-2 mb-10 justify-center">
            <button onclick="filterKegiatan('semua', this)"
                    class="filter-btn px-4 py-2 rounded-full text-sm font-semibold bg-[#C0272D] text-white">
                Semua
            </button>
            @foreach($kategori as $k)
            <button onclick="filterKegiatan('{{ $k->kategori }}', this)"
                    class="filter-btn px-4 py-2 rounded-full text-sm font-semibold bg-white text-gray-600 hover:bg-red-50 hover:text-[#C0272D] border border-gray-200">
                {{ $k->kategori }}
            </button>
            @endforeach
        </div>
        @endif

        {{-- Grid Kegiatan --}}
        @if($data->isEmpty())
            <p class="text-center text-gray-400">Belum ada kegiatan.</p>
        @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8" id="grid-kegiatan">
            @foreach($data as $k)
            <a href="{{ route('kegiatan.detail', $k) }}"
               class="bg-white rounded-2xl shadow hover:shadow-md transition overflow-hidden kegiatan-card block"
               data-kategori="{{ $k->kategori }}">

                {{-- Foto pertama sebagai thumbnail --}}
                @if($k->fotos->count() > 0)
                    <div class="relative">
                        <img src="{{ Storage::url($k->fotos->first()->foto) }}" class="w-full h-48 object-cover">
                        @if($k->fotos->count() > 1)
                            <span class="absolute bottom-2 right-2 bg-black bg-opacity-60 text-white text-xs px-2 py-1 rounded-full">
                                +{{ $k->fotos->count() - 1 }} foto
                            </span>
                        @endif
                    </div>
                @else
                    <div class="w-full h-48 bg-red-50 flex items-center justify-center text-5xl">📅</div>
                @endif

                <div class="p-6">
                    <span class="bg-red-100 text-[#C0272D] text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $k->kategori }}
                    </span>
                    <h2 class="text-lg font-bold text-gray-800 mt-3 mb-2">{{ $k->judul }}</h2>
                    <p class="text-gray-400 text-xs mb-3">
                        📅 {{ \Carbon\Carbon::parse($k->tanggal)->translatedFormat('d F Y') }}
                    </p>
                    @if($k->deskripsi)
                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                            {!! strip_tags($k->deskripsi) !!}
                        </p>
                    @endif
                    <p class="text-[#C0272D] text-sm font-semibold mt-3">Baca selengkapnya →</p>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</section>

<script>
function filterKegiatan(kategori, btn) {
    const cards = document.querySelectorAll('.kegiatan-card');
    const btns = document.querySelectorAll('.filter-btn');

    btns.forEach(b => {
        b.classList.remove('bg-[#C0272D]', 'text-white');
        b.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
    });
    btn.classList.add('bg-[#C0272D]', 'text-white');
    btn.classList.remove('bg-white', 'text-gray-600', 'border', 'border-gray-200');

    cards.forEach(card => {
        if (kategori === 'semua' || card.dataset.kategori === kategori) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

@endsection
