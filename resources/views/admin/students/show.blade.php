@extends('layouts.app')

@section('title', 'Detail Mahasiswa')
@section('header', 'Detail Mahasiswa & Riwayat PKL')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-[#E4E1D8] rounded-md p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="font-mono text-xs text-[#0F5C4D]">NIM {{ $student->nim }} &bull; {{ $student->study_program }}</div>
            <h2 class="text-xl font-semibold text-[#111827] mt-1">{{ $student->user->name }}</h2>
            <p class="text-sm text-[#4B5563]">{{ $student->user->email }} &bull; {{ $student->phone ?? 'Telepon belum diisi' }}</p>
        </div>
        <div class="flex items-center gap-2">
            <x-status-badge :status="$student->user->is_active ? 'active' : 'inactive'" />
            <a href="{{ route('admin.students.edit', $student) }}" class="px-3 py-1.5 text-xs font-medium border border-[#D7D3C8] rounded bg-[#FAF9F6]">Edit</a>
        </div>
    </div>

    @if ($monitoring)
        <div class="bg-white border border-[#E4E1D8] rounded-md p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#111827]">PKL Progress Monitoring ({{ $monitoring['company_name'] }})</h3>
                <span class="font-mono text-sm font-semibold text-[#0F5C4D]">{{ $monitoring['approved_percentage'] }}%</span>
            </div>
            <div class="w-full bg-[#ECE9E0] h-2 rounded-full overflow-hidden">
                <div class="bg-[#0F5C4D] h-2 rounded-full" style="width: {{ $monitoring['approved_percentage'] }}%"></div>
            </div>
            <div class="text-xs text-[#4B5563] flex flex-wrap gap-4">
                <span>Disetujui: {{ $monitoring['approved_count'] }}/{{ $monitoring['target_logbook_count'] }}</span>
                <span>Belum Disetujui: {{ $monitoring['unapproved_count'] }}</span>
                <span>Tahap: {{ $monitoring['stage_label'] }}</span>
                @if ($monitoring['evaluation_summary']['is_complete'])
                    <span class="font-semibold text-[#111827]">Nilai Akhir: {{ $monitoring['evaluation_summary']['final_score'] }} ({{ $monitoring['evaluation_summary']['grade'] }})</span>
                @endif
            </div>
        </div>
    @endif

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E1D8]">
            <h3 class="text-sm font-semibold text-[#111827]">Riwayat Pendaftaran PKL</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Perusahaan & Judul</th>
                        <th class="px-5 py-3">Pembimbing</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($student->registrations as $reg)
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs">{{ $reg->registration_code }}</td>
                            <td class="px-5 py-3">
                                <div class="font-medium text-[#111827]">{{ $reg->company->name }}</div>
                                <div class="text-xs text-[#6B7280]">{{ $reg->title }}</div>
                            </td>
                            <td class="px-5 py-3 text-xs text-[#374151]">
                                <div>Kampus: {{ $reg->academicMentor?->user?->name ?? '-' }}</div>
                                <div>Perusahaan: {{ $reg->companyMentor?->user?->name ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3"><x-status-badge :status="$reg->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-[#6B7280]">Belum ada pendaftaran PKL.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
