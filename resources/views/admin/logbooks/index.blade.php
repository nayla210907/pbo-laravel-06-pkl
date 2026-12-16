@extends('layouts.app')

@section('title', 'Seluruh Logbook')
@section('header', 'Monitoring Seluruh Logbook PKL')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.logbooks.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kegiatan atau mahasiswa..." class="lg:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        <select name="status" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Status</option>
            <option value="pending" @selected($status === 'pending')>Menunggu</option>
            <option value="approved" @selected($status === 'approved')>Disetujui</option>
            <option value="revision" @selected($status === 'revision')>Perlu Revisi</option>
        </select>
        <select name="company_id" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Perusahaan</option>
            @foreach ($companies as $comp)
                <option value="{{ $comp->id }}" @selected($companyId == $comp->id)>{{ $comp->name }}</option>
            @endforeach
        </select>
        <select name="student_id" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Mahasiswa</option>
            @foreach ($students as $st)
                <option value="{{ $st->id }}" @selected($studentId == $st->id)>{{ $st->user->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('admin.logbooks.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Mahasiswa & Perusahaan</th>
                        <th class="px-5 py-3">Kegiatan</th>
                        <th class="px-5 py-3">Jam</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($logbooks as $log)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs whitespace-nowrap">{{ $log->activity_date->format('d M Y') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $log->registration->student->user->name }}</div>
                                <div class="text-xs text-[#6B7280]">{{ $log->registration->company->name }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $log->activity_title }}</div>
                                <div class="text-xs text-[#4B5563]">{{ Str::limit($log->description, 90) }}</div>
                                @if ($log->evidence_path)
                                    <a href="{{ route('logbooks.evidence', $log) }}" class="text-[11px] text-[#0F5C4D] hover:underline">Unduh Bukti</a>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs tabular-nums">{{ number_format($log->hours, 1) }} j</td>
                            <td class="px-5 py-3.5"><x-status-badge :status="$log->status" /></td>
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
