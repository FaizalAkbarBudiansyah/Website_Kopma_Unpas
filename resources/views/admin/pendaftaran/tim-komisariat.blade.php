@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-2xl font-bold">Data Pendaftaran Tim Komisariat</h1>
    </div>
</section>

<section class="py-8">
    <div class="max-w-7xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 rounded-xl p-4 mb-6">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-2xl shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">NTA</th>
                        <th class="px-4 py-3 text-left">Fakultas</th>
                        <th class="px-4 py-3 text-left">Jurusan</th>
                        <th class="px-4 py-3 text-left">Pilihan 1</th>
                        <th class="px-4 py-3 text-left">Pilihan 2</th>
                        <th class="px-4 py-3 text-left">Tanggung Jawab</th>
                        <th class="px-4 py-3 text-left">Sertifikat</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($data as $i => $d)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-medium">{{ $d->nama }}</td>
                        <td class="px-4 py-3">{{ $d->email }}</td>
                        <td class="px-4 py-3">{{ $d->nta }}</td>
                        <td class="px-4 py-3">{{ $d->fakultas }}</td>
                        <td class="px-4 py-3">{{ $d->jurusan }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $d->pilihan_1 }}</p>
                            <p class="text-xs text-gray-400">{{ Str::limit($d->alasan_1, 50) }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $d->pilihan_2 }}</p>
                            <p class="text-xs text-gray-400">{{ Str::limit($d->alasan_2, 50) }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $d->bertanggung_jawab ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $d->bertanggung_jawab ? 'Ya' : 'Tidak' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ asset('storage/' . $d->sertifikat) }}" target="_blank"
                               class="text-[#C0272D] hover:underline text-xs">Lihat PDF</a>
                        </td>
                        <td class="px-4 py-3 text-gray-400">{{ $d->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.pendaftaran.komisariat.destroy', $d->id) }}"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="px-4 py-8 text-center text-gray-400">Belum ada pendaftaran</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
