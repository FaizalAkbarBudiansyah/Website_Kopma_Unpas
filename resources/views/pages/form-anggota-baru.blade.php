@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-12">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('form.anggota') }}" class="text-red-200 text-sm hover:text-white mb-3 inline-block">← Kembali</a>
        <h1 class="text-3xl font-bold">Pendaftaran Anggota Baru</h1>
        <p class="text-red-100 mt-1">Kopma Unpas Angkatan {{ $angkatan ?? '-' }}</p>
    </div>
</section>

<section class="py-12 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-50 border border-green-300 text-green-800 rounded-xl p-6 mb-6 text-center">
                <p class="text-2xl mb-2">🎉</p>
                <p class="font-bold text-lg">{{ session('success') }}</p>
                <p class="text-sm mt-2 text-green-600">Lanjutkan dengan Validasi Pendaftaran setelah melakukan pembayaran SP & SW.</p>
            </div>
        @endif

        @if(!$periodeOpen)
            <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 rounded-xl p-8 text-center">
                <p class="text-4xl mb-3">🔒</p>
                <h2 class="text-xl font-bold mb-2">Pendaftaran Belum/Sudah Dibuka</h2>
                <p class="text-sm">Pendaftaran anggota baru dibuka setiap bulan Juli – Desember. Pantau terus informasi dari Kopma Unpas!</p>
            </div>
        @else

        @if($errors->any())
            <div class="bg-red-100 text-red-700 rounded-xl p-4 mb-6">
                @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('form.anggota.baru.store') }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow p-8 space-y-5">
            @csrf

            {{-- NTA Preview --}}
            <div class="bg-red-50 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-500 mb-1">NTA kamu akan menjadi:</p>
                <p class="text-2xl font-bold text-[#C0272D]" id="nta-preview">{{ $angkatan }}.__.{{ now()->format('y') }}.___</p>
                <p class="text-xs text-gray-400 mt-1">NTA akan otomatis digenerate setelah kamu memilih fakultas</p>
            </div>

            <input type="hidden" name="kode_fakultas" id="kode_fakultas">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fakultas</label>
                    <select name="fakultas" id="select-fakultas" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                        <option value="">-- Pilih Fakultas --</option>
                        @foreach($fakultasMap as $kode => $nama)
                            <option value="{{ $nama }}" data-kode="{{ $kode }}" {{ old('fakultas') == $nama ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jurusan</label>
                    <select name="jurusan" id="select-jurusan" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                        <option value="">-- Pilih Jurusan --</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Asal</label>
                <textarea name="alamat_asal" rows="2" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">{{ old('alamat_asal') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Sekarang</label>
                <textarea name="alamat_sekarang" rows="2" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">{{ old('alamat_sekarang') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                       placeholder="contoh: 08xxxxxxxxxx">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Aktif</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                placeholder="contoh: nama@email.com">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Foto (pas foto atau foto diri)</label>
                <input type="file" name="foto" accept="image/*" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2">
                <p class="text-xs text-gray-400 mt-1">Maksimal 5MB</p>
            </div>

            <button type="submit" class="w-full bg-[#C0272D] text-white py-3 rounded-xl font-semibold hover:bg-[#9B1B20] transition">
                Kirim Pendaftaran
            </button>
        </form>
        @endif
    </div>
</section>

<script>
const jurusanData = @json($jurusanMap);
const angkatan = {{ $angkatan ?? 43 }};
const tahun = '{{ now()->format("y") }}';

document.getElementById('select-fakultas').addEventListener('change', function() {
    const fakultas = this.options[this.selectedIndex].text;
    const kode = this.options[this.selectedIndex].dataset.kode || '';
    const jurusanSelect = document.getElementById('select-jurusan');

    // Update kode fakultas hidden input
    document.getElementById('kode_fakultas').value = kode;

    // Update preview NTA
    document.getElementById('nta-preview').textContent = kode
        ? `${angkatan}.${kode}.${tahun}.___`
        : `${angkatan}.__.${tahun}.___`;

    // Update jurusan dropdown
    jurusanSelect.innerHTML = '<option value="">-- Pilih Jurusan --</option>';
    if (jurusanData[fakultas]) {
        jurusanData[fakultas].forEach(j => {
            jurusanSelect.innerHTML += `<option value="${j}">${j}</option>`;
        });
    }
});
</script>
@endsection
