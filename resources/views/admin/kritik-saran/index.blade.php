@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#C0272D]">Admin - Kritik & Saran</h1>
            @if($belumDibaca > 0)
                <span class="text-sm text-white bg-red-500 px-2 py-0.5 rounded-full">{{ $belumDibaca }} belum dibaca</span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Nama</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-left">Pesan</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($data as $d)
                <tr class="hover:bg-gray-50 {{ $d->status === 'belum_dibaca' ? 'bg-red-50' : '' }}">
                    <td class="px-4 py-3 font-medium">
                        {{ $d->nama }}
                        @if($d->status === 'belum_dibaca')
                            <span class="ml-1 w-2 h-2 bg-red-500 rounded-full inline-block"></span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $d->email ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @php
                            $badge = ['kritik' => 'bg-red-100 text-red-700', 'saran' => 'bg-blue-100 text-blue-700', 'pertanyaan' => 'bg-yellow-100 text-yellow-700'];
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge[$d->kategori] }}">
                            {{ ucfirst($d->kategori) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs max-w-xs truncate">{{ Str::limit($d->pesan, 60) }}</td>
                    <td class="px-4 py-3 text-xs">
                        @if($d->status === 'belum_dibaca')
                            <span class="text-red-500 font-semibold">Belum Dibaca</span>
                        @else
                            <span class="text-green-600">Sudah Dibaca</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $d->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.kritik-saran.show', $d) }}"
                               class="text-blue-600 hover:underline text-xs">Lihat</a>
                            <form method="POST" action="{{ route('admin.kritik-saran.destroy', $d) }}"
                                  onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
