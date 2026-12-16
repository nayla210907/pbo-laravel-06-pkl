@extends('layouts.app')

@section('title', 'Logbook Harian')
@section('header', 'Logbook Kegiatan PKL Harian')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-[#4B5563]">Catat aktivitas harian Anda selama PKL agar dapat diverifikasi oleh pembimbing.</p>
        @if ($activeRegistration)
            <a href="{{ route('mahasiswa.logbooks.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#0F5C4D] hover:bg-[#0B463A] text-white text-sm font-medium rounded">
                + Tambah Logbook
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('mahasiswa.logbooks.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-4 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau deskripsi kegiatan..." class="sm:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        <select name="status" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Status</option>
            <option value="pending" @selected($status === 'pending')>Menunggu Persetujuan</option>
            <option value="approved" @selected($status === 'approved')>Disetujui</option>
            <option value="revision" @selected($status === 'revision')>Perlu Revisi</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('mahasiswa.logbooks.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Kegiatan & Catatan Pembimbing</th>
                        <th class="px-5 py-3">Jam</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($logbooks as $log)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs whitespace-nowrap">{{ $log->activity_date->format('d M Y') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $log->activity_title }}</div>
                                <div class="text-xs text-[#4B5563] mt-0.5">{{ $log->description }}</div>
                                @if ($log->mentor_notes)
                                    <div class="mt-1.5 text-xs px-2.5 py-1 rounded bg-[#FAF9F6] border border-[#E4E1D8] text-[#374151]">
                                        <span class="font-semibold">Catatan Pembimbing:</span> {{ $log->mentor_notes }}
                                    </div>
                                @endif
                                @if ($log->evidence_path)
                                    <a href="{{ route('logbooks.evidence', $log) }}" class="inline-block mt-1 text-xs text-[#0F5C4D] hover:underline">Unduh Bukti</a>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs tabular-nums">{{ number_format($log->hours, 1) }} j</td>
                            <td class="px-5 py-3.5"><x-status-badge :status="$log->status" /></td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2 text-xs font-medium">
                                @if (in_array($log->status, ['pending', 'revision'], true))
                                    <a href="{{ route('mahasiswa.logbooks.edit', $log) }}" class="text-[#0F5C4D] hover:underline">Edit</a>
                                @endif
                                @if ($log->status === 'pending')
                                    <form method="POST" action="{{ route('mahasiswa.logbooks.destroy', $log) }}" class="inline" onsubmit="return confirm('Hapus catatan logbook ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[#B91C1C] hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#6B7280]">Belum ada catatan logbook.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logbooks->hasPages())
            <div class="px-5 py-3 border-t border-[#E4E1D8]">{{ $logbooks->links() }}</div>
        @endif
    </div>
</div>
@endsection
