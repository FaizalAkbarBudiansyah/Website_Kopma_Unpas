@extends('layouts.app')
@section('content')

<section class="bg-[#C0272D] text-white py-8">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-2xl font-bold">Data Pendaftaran Anggota</h1>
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
                        <th class="px-4 py-3 text-left">NTA</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Fakultas</th>
                        <th class="px-4 py-3 text-left">Jurusan</th>
                        <th class="px-4 py-3 text-left">No. HP</th>
                        <th class="px-4 py-3 text-left">Foto</th>
                        <th class="px-4 py-3 text-left">Bukti Bayar</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($data as $i => $d)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-mono font-medium text-[#C0272D]">{{ $d->nta }}</td>
                        <td class="px-4 py-3 font-medium">{{ $d->nama }}</td>
                        <td class="px-4 py-3">{{ $d->email }}</td>
                        <td class="px-4 py-3">{{ $d->fakultas }}</td>
                        <td class="px-4 py-3">{{ $d->jurusan }}</td>
                        <td class="px-4 py-3">{{ $d->no_hp }}</td>
                        <td class="px-4 py-3">
                            @if($d->foto)
                                <a href="{{ asset('storage/' . $d->foto) }}" target="_blank"
                                   class="text-[#C0272D] hover:underline text-xs">Lihat Foto</a>
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($d->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $d->bukti_pembayaran) }}" target="_blank"
                                   class="text-[#C0272D] hover:underline text-xs">Lihat Bukti</a>
                            @else
                                <span class="text-gray-400 text-xs">Belum upload</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.pendaftaran.update-status', $d->id) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs border rounded px-2 py-1 {{ $d->status === 'validated' ? 'text-green-700 border-green-300' : 'text-yellow-700 border-yellow-300' }}">
                                    <option value="pending" {{ $d->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="validated" {{ $d->status === 'validated' ? 'selected' : '' }}>Validated</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-gray-400">{{ $d->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.pendaftaran.anggota.destroy', $d->id) }}"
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
