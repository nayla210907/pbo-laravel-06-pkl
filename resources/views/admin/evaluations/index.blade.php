@extends('layouts.app')

@section('title', 'Penilaian & Riwayat Nilai')
@section('header', 'Rekap Penilaian Akhir PKL')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.evaluations.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, kode PKL..." class="lg:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        <select name="company_id" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Perusahaan</option>
            @foreach ($companies as $comp)
                <option value="{{ $comp->id }}" @selected($companyId == $comp->id)>{{ $comp->name }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Status PKL</option>
            <option value="approved" @selected($status === 'approved')>Aktif</option>
            <option value="completed" @selected($status === 'completed')>Selesai</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('admin.evaluations.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">Mahasiswa</th>
                        <th class="px-5 py-3">Perusahaan</th>
                        <th class="px-5 py-3">Kampus (50%)</th>
                        <th class="px-5 py-3">Perusahaan (50%)</th>
                        <th class="px-5 py-3">Nilai Akhir</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($registrations as $reg)
                        @php $combined = $reg->calculateCombinedScore(); $grade = \App\Models\Registration::determineGrade($combined); @endphp
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $reg->student->user->name }}</div>
                                <div class="text-xs font-mono text-[#6B7280]">{{ $reg->student->nim }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-[#374151]">{{ $reg->company->name }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs tabular-nums">
                                {{ $reg->academicEvaluation ? number_format($reg->academicEvaluation->final_component_score, 2) : '-' }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs tabular-nums">
                                {{ $reg->companyEvaluation ? number_format($reg->companyEvaluation->final_component_score, 2) : '-' }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs font-semibold tabular-nums">
                                @if ($combined !== null)
                                    <span class="text-[#0F5C4D]">{{ number_format($combined, 2) }} ({{ $grade }})</span>
                                @else
                                    <span class="text-[#6B7280]">Belum Lengkap</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs font-medium">
                                <a href="{{ route('admin.evaluations.show', $reg) }}" class="text-[#0F5C4D] hover:underline">Rincian & Riwayat</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#6B7280]">Belum ada data penilaian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($registrations->hasPages())
            <div class="px-5 py-3 border-t border-[#E4E1D8]">{{ $registrations->links() }}</div>
        @endif
    </div>
</div>
@endsection
