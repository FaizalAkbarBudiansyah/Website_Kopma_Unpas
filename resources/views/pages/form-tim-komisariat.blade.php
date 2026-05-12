@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-12">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('form.anggota') }}" class="text-red-200 text-sm hover:text-white mb-3 inline-block">← Kembali</a>
        <h1 class="text-3xl font-bold">Pendaftaran Tim Komisariat</h1>
    </div>
</section>

<section class="py-12 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 rounded-xl p-5 mb-6 text-center font-semibold">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 text-red-700 rounded-xl p-4 mb-6">
                @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('form.tim.komisariat.store') }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">NTA</label>
                <input type="text" name="nta" value="{{ old('nta') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Aktif</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none"
                placeholder="contoh: nama@email.com">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fakultas</label>
                    <select name="fakultas" id="fak-komisariat" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                        <option value="">-- Pilih Fakultas --</option>
                        @foreach($fakultasMap as $kode => $nama)
                            <option value="{{ $nama }}" {{ old('fakultas') == $nama ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jurusan</label>
                    <select name="jurusan" id="jur-komisariat" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                        <option value="">-- Pilih Jurusan --</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pilihan 1</label>
                <input type="text" name="pilihan_1" value="{{ old('pilihan_1') }}" required
                       placeholder="Tulis pilihan pertama kamu"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alasan Pilihan 1</label>
                <textarea name="alasan_1" rows="3" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">{{ old('alasan_1') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pilihan 2</label>
                <input type="text" name="pilihan_2" value="{{ old('pilihan_2') }}" required
                       placeholder="Tulis pilihan kedua kamu"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alasan Pilihan 2</label>
                <textarea name="alasan_2" rows="3" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">{{ old('alasan_2') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Sertifikat Diksar/Diklat/Diklatsarkop (PDF)</label>
                <input type="file" name="sertifikat" accept=".pdf" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2">
                <p class="text-xs text-gray-400 mt-1">Format PDF, maksimal 10MB</p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Apakah kamu orang yang bertanggung jawab?</label>
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="bertanggung_jawab" value="ya" required class="accent-[#C0272D]">
                        <span>Ya</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="bertanggung_jawab" value="tidak" required class="accent-[#C0272D]">
                        <span>Tidak</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="w-full bg-[#C0272D] text-white py-3 rounded-xl font-semibold hover:bg-[#9B1B20]">
                Kirim Pendaftaran
            </button>
        </form>
    </div>
</section>

<script>
const jurusanData = @json($jurusanMap);
document.getElementById('fak-komisariat').addEventListener('change', function() {
    const fakultas = this.options[this.selectedIndex].text;
    const sel = document.getElementById('jur-komisariat');
    sel.innerHTML = '<option value="">-- Pilih Jurusan --</option>';
    if (jurusanData[fakultas]) {
        jurusanData[fakultas].forEach(j => sel.innerHTML += `<option value="${j}">${j}</option>`);
    }
});
</script>
@endsection
