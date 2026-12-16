@extends('layouts.app')

@section('title', 'Penilaian Mahasiswa')
@section('header', 'Penilaian Mahasiswa Bimbingan')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('pembimbing.evaluations.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, atau kode pendaftaran..." class="flex-1 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        <button type="submit" class="px-4 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Cari</button>
    </form>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">Mahasiswa</th>
                        <th class="px-5 py-3">Perusahaan</th>
                        <th class="px-5 py-3">Nilai Anda ({{ $mentor->isCompany() ? 'Perusahaan 50%' : 'Kampus 50%' }})</th>
                        <th class="px-5 py-3">Nilai Akhir Gabungan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($registrations as $reg)
                        @php
                            $ownEval = $mentor->isCompany() ? $reg->companyEvaluation : $reg->academicEvaluation;
                            $combined = $reg->calculateCombinedScore();
                            $grade = \App\Models\Registration::determineGrade($combined);
                        @endphp
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $reg->student->user->name }}</div>
                                <div class="text-xs font-mono text-[#6B7280]">{{ $reg->student->nim }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-[#374151]">{{ $reg->company->name }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs tabular-nums">
                                {{ $ownEval ? number_format($ownEval->final_component_score, 2) : 'Belum Dinilai' }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs tabular-nums">
                                {{ $combined !== null ? number_format($combined, 2) . " ({$grade})" : 'Menunggu Mitra/Kampus' }}
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs font-medium">
                                <a href="{{ route('pembimbing.evaluations.edit', $reg) }}" class="px-3 py-1.5 bg-[#0F5C4D] text-white rounded">
                                    {{ $ownEval ? 'Perbarui Nilai' : 'Beri Nilai' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#6B7280]">Belum ada mahasiswa PKL aktif untuk dinilai.</td></tr>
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
