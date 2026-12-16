<div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E4E1D8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-sm font-semibold text-[#111827]">Matriks PKL Progress Monitoring</h2>
            <p class="text-xs text-[#6B7280] mt-0.5">
                Aturan peringatan: aktif apabila mahasiswa PKL berjalan belum mengisi logbook &ge; {{ \App\Domain\PKL\Services\PklProgressMonitor::WARNING_THRESHOLD_DAYS }} hari (kritis &ge; {{ \App\Domain\PKL\Services\PklProgressMonitor::CRITICAL_THRESHOLD_DAYS }} hari).
            </p>
        </div>
        <span class="font-mono text-xs text-[#6B7280]">Total: {{ $monitoringList->count() }} mahasiswa</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                <tr>
                    <th class="px-5 py-3">Mahasiswa & Perusahaan</th>
                    <th class="px-5 py-3">Progres Logbook Disetujui</th>
                    <th class="px-5 py-3">Pending / Revisi</th>
                    <th class="px-5 py-3">Keterlambatan & Peringatan</th>
                    <th class="px-5 py-3">Ringkasan Nilai Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EFECE4]">
                @forelse ($monitoringList as $item)
                    <tr class="hover:bg-[#FAF9F6]/70">
                        <td class="px-5 py-3.5">
                            <div class="font-medium text-[#111827]">{{ $item['student_name'] }}</div>
                            <div class="text-xs font-mono text-[#6B7280]">{{ $item['student_nim'] }} &bull; {{ $item['company_name'] }}</div>
                            <div class="text-[11px] text-[#6B7280] mt-0.5">{{ $item['period_label'] }}</div>
                        </td>
                        <td class="px-5 py-3.5 min-w-[180px]">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-mono font-semibold text-[#0F5C4D] tabular-nums">{{ $item['approved_percentage'] }}%</span>
                                <span class="text-[#6B7280] tabular-nums">{{ $item['approved_count'] }}/{{ $item['target_logbook_count'] }} ({{ $item['total_approved_hours'] }} jam)</span>
                            </div>
                            <div class="w-full bg-[#ECE9E0] h-1.5 rounded-full overflow-hidden">
                                <div class="bg-[#0F5C4D] h-1.5 rounded-full" style="width: {{ $item['approved_percentage'] }}%"></div>
                            </div>
                            <div class="text-[11px] text-[#6B7280] mt-1">Tahap: {{ $item['stage_label'] }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs tabular-nums">
                            <div>Pending: <span class="font-semibold text-[#B45309]">{{ $item['pending_count'] }}</span></div>
                            <div>Revisi: <span class="font-semibold text-[#9A3412]">{{ $item['revision_count'] }}</span></div>
                        </td>
                        <td class="px-5 py-3.5 max-w-xs">
                            @if ($item['has_logbook_warning'])
                                @php
                                    $warnBox = $item['warning_severity'] === 'critical'
                                        ? 'bg-[#FEF2F2] text-[#991B1B] border-[#FECACA]'
                                        : 'bg-[#FFFBEB] text-[#92400E] border-[#FDE68A]';
                                @endphp
                                <div class="px-2.5 py-1.5 rounded border text-xs {{ $warnBox }}">
                                    <div class="font-semibold">{{ $item['warning_severity'] === 'critical' ? 'Peringatan Kritis' : 'Peringatan Keterlambatan' }}</div>
                                    <div>{{ $item['warning_message'] }}</div>
                                </div>
                            @else
                                <div class="text-xs text-[#065F46] bg-[#ECFDF5] border border-[#A7F3D0] rounded px-2.5 py-1 inline-block">
                                    Terjadwal baik (Terakhir: {{ $item['last_logbook_readable'] }})
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs tabular-nums">
                            @if ($item['evaluation_summary']['is_complete'])
                                <div class="font-semibold text-[#111827]">
                                    {{ number_format($item['evaluation_summary']['final_score'], 2) }} ({{ $item['evaluation_summary']['grade'] }})
                                </div>
                                <div class="text-[11px] text-[#4B5563]">{{ $item['evaluation_summary']['predicate'] }}</div>
                            @else
                                <span class="text-[#6B7280]">Belum Lengkap</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-[#6B7280]">Tidak ada data monitoring PKL yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
