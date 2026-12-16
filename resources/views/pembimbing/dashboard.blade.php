@extends('layouts.app')

@section('title', 'Dashboard Pembimbing')
@section('header', 'Dashboard Pembimbingan & Progres Mahasiswa')

@section('content')
<div class="space-y-6">
    @if ($mentor)
        <div class="bg-white border border-[#E4E1D8] rounded-md p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-xs font-mono text-[#0F5C4D] font-medium">
                    {{ $mentor->nip_or_code }} &bull; {{ $mentor->isCompany() ? 'Pembimbing Perusahaan' : 'Pembimbing Kampus' }}
                </div>
                <h2 class="text-lg font-semibold text-[#111827] mt-1">{{ auth()->user()->name }}</h2>
                <p class="text-sm text-[#4B5563]">
                    {{ $mentor->expertise ?? 'Pembimbing PKL' }}
                    @if ($mentor->company)
                        &bull; {{ $mentor->company->name }}
                    @endif
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('pembimbing.logbooks.index', ['status' => 'pending']) }}" class="px-3.5 py-2 text-xs font-medium bg-[#0F5C4D] hover:bg-[#0B463A] text-white rounded">
                    Review Logbook ({{ $stats['logbook_pending'] }})
                </a>
                <a href="{{ route('pembimbing.evaluations.index') }}" class="px-3.5 py-2 text-xs font-medium border border-[#D7D3C8] bg-[#FAF9F6] text-[#111827] rounded">
                    Penilaian ({{ $stats['pending_evaluations'] }} belum)
                </a>
            </div>
        </div>
    @endif

    {{-- Mentor-Scoped KPI Strip --}}
    <div class="bg-white border border-[#E4E1D8] rounded-md grid grid-cols-2 lg:grid-cols-6 divide-y lg:divide-y-0 lg:divide-x divide-[#E4E1D8]">
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Total Bimbingan</div>
            <div class="mt-1.5 text-2xl font-semibold text-[#111827] tabular-nums">{{ $stats['assigned_total'] }}</div>
            <div class="text-xs text-[#6B7280]">{{ $stats['active_pkl'] }} aktif &bull; {{ $stats['completed_pkl'] }} selesai</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Rata-rata Progres</div>
            <div class="mt-1.5 text-2xl font-semibold text-[#0F5C4D] tabular-nums">{{ $stats['avg_progress'] }}%</div>
            <div class="text-xs text-[#6B7280]">Logbook disetujui</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Logbook Pending</div>
            <div class="mt-1.5 text-2xl font-semibold text-[#B45309] tabular-nums">{{ $stats['logbook_pending'] }}</div>
            <div class="text-xs text-[#6B7280]">Menunggu review Anda</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Logbook Revisi</div>
            <div class="mt-1.5 text-2xl font-semibold text-[#9A3412] tabular-nums">{{ $stats['logbook_revision'] }}</div>
            <div class="text-xs text-[#6B7280]">Menunggu perbaikan mhs</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Peringatan Terlambat</div>
            <div class="mt-1.5 text-2xl font-semibold {{ $stats['warning_count'] > 0 ? 'text-[#B91C1C]' : 'text-[#0F5C4D]' }} tabular-nums">{{ $stats['warning_count'] }}</div>
            <div class="text-xs text-[#6B7280]">Mahasiswa &ge; 3 hari</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Belum Dinilai</div>
            <div class="mt-1.5 text-2xl font-semibold text-[#111827] tabular-nums">{{ $stats['pending_evaluations'] }}</div>
            <div class="text-xs text-[#6B7280]">Mahasiswa bimbingan</div>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E4E1D8] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#111827]">Progres PKL Mahasiswa Bimbingan</h3>
                    <p class="text-xs text-[#6B7280] mt-0.5">Menampilkan persentase logbook, status revisi/pending, peringatan, dan nilai akhir.</p>
                </div>
                <a href="{{ route('pembimbing.monitoring.index') }}" class="text-xs font-medium text-[#0F5C4D] hover:underline">Monitoring Lengkap</a>
            </div>
            <div class="divide-y divide-[#EFECE4]">
                @forelse ($monitoringList as $item)
                    <div class="p-4 sm:px-5 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-medium text-sm text-[#111827]">{{ $item['student_name'] }} <span class="font-mono text-xs text-[#6B7280]">({{ $item['student_nim'] }})</span></div>
                                <div class="text-xs text-[#6B7280]">{{ $item['company_name'] }} &bull; {{ $item['stage_label'] }}</div>
                            </div>
                            <span class="font-mono text-xs font-semibold text-[#0F5C4D] tabular-nums">{{ $item['approved_percentage'] }}%</span>
                        </div>
                        <div class="w-full bg-[#ECE9E0] h-1.5 rounded-full overflow-hidden">
                            <div class="bg-[#0F5C4D] h-1.5 rounded-full" style="width: {{ $item['approved_percentage'] }}%"></div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#6B7280]">
                            <span>Disetujui: {{ $item['approved_count'] }}/{{ $item['target_logbook_count'] }} &bull; Pending: {{ $item['pending_count'] }} &bull; Revisi: {{ $item['revision_count'] }}</span>
                            @if ($item['evaluation_summary']['is_complete'])
                                <span class="font-mono font-semibold text-[#111827]">Nilai Akhir: {{ $item['evaluation_summary']['final_score'] }} ({{ $item['evaluation_summary']['grade'] }})</span>
                            @endif
                        </div>
                        @if ($item['has_logbook_warning'])
                            <div class="text-xs text-[#92400E] bg-[#FFFBEB] border border-[#FDE68A] rounded px-2.5 py-1.5">
                                {{ $item['warning_message'] }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-[#6B7280]">Belum ada mahasiswa yang ditugaskan kepada Anda.</div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-4 bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E4E1D8] flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#111827]">Antrean Review Logbook</h3>
                <a href="{{ route('pembimbing.logbooks.index') }}" class="text-xs font-medium text-[#0F5C4D] hover:underline">Buka Semua</a>
            </div>
            <div class="divide-y divide-[#EFECE4]">
                @forelse ($pendingLogbooks as $log)
                    <div class="p-4 space-y-1">
                        <div class="text-xs font-mono text-[#6B7280]">{{ $log->activity_date->format('d M Y') }} &bull; {{ $log->registration->student->user->name }}</div>
                        <div class="text-sm font-medium text-[#111827]">{{ $log->activity_title }}</div>
                        <div class="text-xs text-[#4B5563]">{{ Str::limit($log->description, 75) }}</div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-[#6B7280]">Tidak ada logbook pending saat ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
