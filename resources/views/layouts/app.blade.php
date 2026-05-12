<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kopma Unpas' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">

    {{-- NAVBAR --}}
    <nav class="bg-[#C0272D] shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Kopma" class="h-10 w-auto">
                    <span class="text-white font-bold text-lg">Kopma Unpas</span>
                </a>

                {{-- Menu --}}
                <div class="flex items-center gap-1">

                    {{-- Beranda --}}
                    <a href="{{ route('beranda') }}"
                       class="text-white px-3 py-2 rounded hover:bg-[#9B1B20] transition">
                        Beranda
                    </a>

                    {{-- Tentang Dropdown --}}
                    <div class="relative group">
                        <button class="text-white px-3 py-2 rounded hover:bg-[#9B1B20] transition flex items-center gap-1">
                            Tentang
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-0 w-48 bg-white rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ route('profil') }}" class="block px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-[#C0272D]">Profil & Sejarah</a>
                            <a href="{{ route('visi-misi') }}" class="block px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-[#C0272D]">Visi & Misi</a>
                            <a href="{{ route('kepengurusan') }}" class="block px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-[#C0272D]">Kepengurusan</a>
                        </div>
                    </div>

                    {{-- Unit Usaha --}}
                    <a href="{{ route('unit-usaha') }}"
                       class="text-white px-3 py-2 rounded hover:bg-[#9B1B20] transition">
                        Unit Usaha
                    </a>

                    {{-- Kegiatan --}}
                    <a href="{{ route('kegiatan') }}"
                       class="text-white px-3 py-2 rounded hover:bg-[#9B1B20] transition">
                        Kegiatan
                    </a>

                    {{-- Keanggotaan Dropdown --}}
                    <div class="relative group">
                        <button class="text-white px-3 py-2 rounded hover:bg-[#9B1B20] transition flex items-center gap-1">
                            Keanggotaan
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-0 w-48 bg-white rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ route('form.anggota') }}" class="block px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-[#C0272D]">Form Anggota</a>
                            <a href="{{ route('kritik-saran') }}" class="block px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-[#C0272D]">Kritik & Saran</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </nav>

    {{-- KONTEN HALAMAN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#C0272D] text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-8 text-center">
            <p class="font-bold text-lg">Kopma Unpas</p>
            <p class="text-red-200 text-sm mt-1">Koperasi Mahasiswa Universitas Pasundan</p>
            <p class="text-red-200 text-sm mt-4">© {{ date('Y') }} Kopma Unpas. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
