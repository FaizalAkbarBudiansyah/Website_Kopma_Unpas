@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-[#C0272D] mb-6">Edit Kegiatan</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.kegiatan.update', $kegiatan->id) }}" enctype="multipart/form-data"
          class="bg-white rounded-xl shadow p-8 space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Kegiatan</label>
            <input type="text" name="judul" value="{{ $kegiatan->judul }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori Tim</label>
            <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
                @foreach($kategoriList as $k)
                    <option value="{{ $k }}" {{ $kegiatan->kategori == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Kegiatan</label>
            <input type="date" name="tanggal" value="{{ $kegiatan->tanggal }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#C0272D] outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
            <div id="quill-editor" style="min-height: 200px;" class="border border-gray-300 rounded-lg bg-white"></div>
            <input type="hidden" name="deskripsi" id="deskripsi-input">
        </div>

        {{-- Foto yang sudah ada --}}
        @if($kegiatan->fotos->count() > 0)
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Saat Ini</label>
            <div class="grid grid-cols-3 gap-3">
                @foreach($kegiatan->fotos as $foto)
                <div class="relative group">
                    <img src="{{ Storage::url($foto->foto) }}" class="w-full h-28 object-cover rounded-lg">
                    <form method="POST" action="/admin/kegiatan-foto/{{ $foto->id }}"
                          onsubmit="return confirm('Hapus foto ini?')" class="absolute top-1 right-1">
                        @csrf @method('DELETE')
                        <button class="bg-red-500 text-white rounded-full w-6 h-6 text-xs opacity-0 group-hover:opacity-100 transition">✕</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Tambah Foto Baru <span class="text-gray-400 font-normal">(opsional, bisa pilih lebih dari 1)</span>
            </label>
            <input type="file" name="fotos[]" accept="image/*" multiple
                   class="w-full border border-gray-300 rounded-lg px-4 py-2">
            <p class="text-xs text-gray-400 mt-1">Tahan Ctrl untuk pilih beberapa foto sekaligus</p>
        </div>
        <div class="flex gap-3">
            <button type="submit" onclick="submitForm()"
                    class="bg-[#C0272D] text-white px-6 py-2 rounded-lg hover:bg-[#9B1B20]">Update</button>
            <a href="{{ route('admin.kegiatan.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
    var quill = new Quill('#quill-editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'header': [1, 2, 3, false] }],
                ['clean']
            ]
        }
    });

    // Load existing content
    quill.root.innerHTML = `{!! addslashes($kegiatan->deskripsi) !!}`;

    function submitForm() {
        document.getElementById('deskripsi-input').value = quill.root.innerHTML;
    }
</script>
@endsection
