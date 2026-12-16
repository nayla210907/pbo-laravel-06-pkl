@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('header', 'Dashboard & PKL Progress Monitoring')

@section('content')
<div class="space-y-6">
    @if ($student)
        <div class="bg-white border border-[#E4E1D8] rounded-md p-5 sm:p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="text-xs font-mono text-[#0F5C4D] font-medium">NIM {{ $student->nim }} &bull; {{ $student->study_program }}</div>
                <h2 class="text-lg font-semibold text-[#111827] mt-1">{{ auth()->user()->name }}</h2>
                <p class="text-sm text-[#4B5563]">Angkatan {{ $student->batch_year }} &bull; Semester {{ $student->semester }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded border border-[#D7D3C8] bg-[#FAF9F6] text-xs font-semibold text-[#111827]">
                    {{ $monitoring['stage_label'] ?? 'Belum Mengajukan PKL' }}
                </span>
                @if ($registration && $registration->status === 'approved')
                    <a href="{{ route('mahasiswa.logbooks.create') }}" class="px-3.5 py-1.5 text-xs font-medium bg-[#0F5C4D] hover:bg-[#0B463A] text-white rounded">
                        + Isi Logbook Hari Ini
                    </a>
                @elseif (! $registration)
                    <a href="{{ route('mahasiswa.registrations.create') }}" class="px-3.5 py-1.5 text-xs font-medium bg-[#0F5C4D] hover:bg-[#0B463A] text-white rounded">
                        Ajukan Pendaftaran PKL
                    </a>
                @endif
            </div>
        </div>
    @endif

    @if ($monitoring)
        @if ($monitoring['has_logbook_warning'])
            @php
                $bannerClass = $monitoring['warning_severity'] === 'critical'
                    ? 'border-[#FECACA] bg-[#FEF2F2] text-[#991B1B]'
                    : 'border-[#FDE68A] bg-[#FFFBEB] text-[#92400E]';
            @endphp
            <div class="px-4 py-3.5 rounded-md border {{ $bannerClass }} flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                <div>
                    <span class="font-semibold">Peringatan Keterlambatan Logbook:</span> {{ $monitoring['warning_message'] }}
                    <div class="text-xs opacity-90 mt-0.5">{{ $monitoring['warning_rule'] }}</div>
                </div>
                <a href="{{ route('mahasiswa.logbooks.create') }}" class="px-3 py-1.5 text-xs font-semibold bg-white border border-current rounded shrink-0">
                    Catat Logbook Sekarang
                </a>
            </div>
        @endif

        <div class="grid lg:grid-cols-12 gap-6">
            {{-- Left: Progress Ring & Logbook Status Visualization --}}
            <div class="lg:col-span-7 bg-white border border-[#E4E1D8] rounded-md p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center gap-6 border-b border-[#EFECE4] pb-6">
                    {{-- Crisp SVG Progress Ring --}}
                    @php
                        $pct = $monitoring['approved_percentage'];
                        $radius = 44;
                        $circumference = 2 * pi() * $radius;
                        $dashOffset = $circumference * (1 - ($pct / 100));
                    @endphp
                    <div class="relative w-28 h-28 shrink-0 mx-auto sm:mx-0">
                        <svg class="w-28 h-28 -rotate-90" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="{{ $radius }}" stroke="#ECE9E0" stroke-width="8" fill="none" />
                            <circle cx="50" cy="50" r="{{ $radius }}" stroke="#0F5C4D" stroke-width="8" fill="none"
                                stroke-linecap="round"
                                stroke-dasharray="{{ round($circumference, 2) }}"
                                stroke-dashoffset="{{ round($dashOffset, 2) }}" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="font-mono text-lg font-semibold text-[#111827] tabular-nums">{{ $pct }}%</span>
                            <span class="text-[10px] uppercase tracking-wider text-[#6B7280]">Disetujui</span>
                        </div>
                    </div>

                    <div class="flex-1 space-y-2">
                        <h3 class="text-base font-semibold text-[#111827]">PKL Progress Monitoring</h3>
                        <p class="text-xs text-[#4B5563]">
                            Target pencapaian: <span class="font-mono font-semibold">{{ $monitoring['approved_count'] }}/{{ $monitoring['target_logbook_count'] }}</span> logbook disetujui
                            ({{ $monitoring['total_approved_hours'] }} jam kegiatan tercatat).
                        </p>
                        <div class="text-xs text-[#6B7280]">
                            Pengisian logbook terakhir: <span class="font-medium text-[#111827]">{{ $monitoring['last_logbook_readable'] }}</span>
                            @if ($monitoring['days_since_last_logbook'] !== null)
                                ({{ $monitoring['days_since_last_logbook'] }} hari lalu)
                            @endif
                        </div>
                        <div class="pt-1">
                            <div class="flex justify-between text-[11px] text-[#6B7280] mb-1">
                                <span>Progres Keseluruhan PKL</span>
                                <span class="font-mono font-medium text-[#111827]">{{ $monitoring['overall_progress_percentage'] }}%</span>
                            </div>
                            <div class="w-full bg-[#ECE9E0] h-1.5 rounded-full overflow-hidden">
                                <div class="bg-[#0F5C4D] h-1.5 rounded-full" style="width: {{ $monitoring['overall_progress_percentage'] }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Breakdown of Logbook Counts --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                    <div class="p-3 rounded bg-[#FAF9F6] border border-[#EFECE4]">
                        <div class="text-[11px] text-[#6B7280]">Disetujui</div>
                        <div class="text-lg font-mono font-semibold text-[#0F5C4D] tabular-nums">{{ $monitoring['approved_count'] }}</div>
                    </div>
                    <div class="p-3 rounded bg-[#FAF9F6] border border-[#EFECE4]">
                        <div class="text-[11px] text-[#6B7280]">Pending</div>
                        <div class="text-lg font-mono font-semibold text-[#B45309] tabular-nums">{{ $monitoring['pending_count'] }}</div>
                    </div>
                    <div class="p-3 rounded bg-[#FAF9F6] border border-[#EFECE4]">
                        <div class="text-[11px] text-[#6B7280]">Perlu Revisi</div>
                        <div class="text-lg font-mono font-semibold text-[#9A3412] tabular-nums">{{ $monitoring['revision_count'] }}</div>
                    </div>
                    <div class="p-3 rounded bg-[#FAF9F6] border border-[#EFECE4]">
                        <div class="text-[11px] text-[#6B7280]">Belum Disetujui</div>
                        <div class="text-lg font-mono font-semibold text-[#111827] tabular-nums">{{ $monitoring['unapproved_count'] }}</div>
                    </div>
                </div>

                {{-- Final Evaluation Summary --}}
                <div class="border-t border-[#EFECE4] pt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Ringkasan Penilaian Akhir (50% Kampus + 50% Perusahaan)</div>
                        @if ($monitoring['evaluation_summary']['is_complete'])
                            <div class="text-base font-semibold text-[#111827] mt-1">
                                Nilai Akhir: <span class="font-mono text-[#0F5C4D]">{{ number_format($monitoring['evaluation_summary']['final_score'], 2) }}</span>
                                &bull; Huruf Mutu: {{ $monitoring['evaluation_summary']['grade'] }}
                                <span class="text-xs font-normal text-[#4B5563]">({{ $monitoring['evaluation_summary']['predicate'] }})</span>
                            </div>
                        @else
                            <div class="text-xs text-[#6B7280] mt-1">Menunggu kelengkapan penilaian dari pembimbing kampus dan perusahaan.</div>
                        @endif
                    </div>
                    <a href="{{ route('mahasiswa.evaluations.index') }}" class="text-xs font-medium text-[#0F5C4D] hover:underline shrink-0">Lihat Rincian Nilai &rarr;</a>
                </div>
            </div>

            {{-- Right: Placement Info & Recent Logbooks --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white border border-[#E4E1D8] rounded-md p-5 space-y-3">
                    <div class="flex items-start justify-between gap-2 border-b border-[#EFECE4] pb-3">
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Penempatan PKL</div>
                            <div class="text-base font-semibold text-[#111827] mt-0.5">{{ $registration->company->name }}</div>
                            <div class="text-xs text-[#4B5563]">{{ $registration->title }}</div>
                        </div>
                        <x-status-badge :status="$registration->status" />
                    </div>
                    <dl class="space-y-2 text-xs">
                        <div class="flex justify-between gap-2"><dt class="text-[#6B7280]">Periode</dt><dd class="text-[#111827]">{{ $monitoring['period_label'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-[#6B7280]">Pembimbing Kampus</dt><dd class="text-[#111827]">{{ $monitoring['academic_mentor_name'] ?? 'Belum ditetapkan' }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-[#6B7280]">Pembimbing Perusahaan</dt><dd class="text-[#111827]">{{ $monitoring['company_mentor_name'] ?? 'Belum ditetapkan' }}</dd></div>
                    </dl>
                </div>

                <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-[#E4E1D8] flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-[#111827]">Logbook Terbaru</h3>
                        <a href="{{ route('mahasiswa.logbooks.index') }}" class="text-xs font-medium text-[#0F5C4D] hover:underline">Semua</a>
                    </div>
                    <div class="divide-y divide-[#EFECE4]">
                        @forelse ($recentLogbooks as $log)
                            <div class="px-5 py-3 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-xs font-mono text-[#6B7280]">{{ $log->activity_date->format('d M Y') }} &bull; {{ number_format($log->hours, 1) }} j</div>
                                    <div class="text-sm font-medium text-[#111827] truncate">{{ $log->activity_title }}</div>
                                </div>
                                <x-status-badge :status="$log->status" />
                            </div>
                        @empty
                            <div class="p-5 text-center text-xs text-[#6B7280]">Belum ada catatan logbook.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white border border-[#E4E1D8] rounded-md p-8 text-center space-y-3">
            <h3 class="text-base font-semibold text-[#111827]">Belum Ada Pendaftaran PKL</h3>
            <p class="text-sm text-[#4B5563]">Ajukan pendaftaran PKL Anda ke perusahaan mitra yang tersedia untuk memulai pemantauan progres.</p>
            <a href="{{ route('mahasiswa.registrations.create') }}" class="inline-flex px-4 py-2 text-sm font-medium bg-[#0F5C4D] text-white rounded">
                Ajukan Pendaftaran PKL
            </a>
        </div>
    @endif
</div>
@endsection
