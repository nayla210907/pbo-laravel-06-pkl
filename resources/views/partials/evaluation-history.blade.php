<div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E4E1D8]">
        <h3 class="text-sm font-semibold text-[#111827]">Riwayat Penilaian</h3>
        <p class="text-xs text-[#6B7280] mt-0.5">Jejak perubahan nilai yang tersimpan sebelum pembaruan dilakukan.</p>
    </div>

    <div class="divide-y divide-[#EFECE4]">
        @forelse ($evaluations as $evaluation)
            <div class="p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#0F5C4D]">
                            {{ $evaluation->evaluator_type === 'academic' ? 'Pembimbing Kampus (50%)' : 'Pembimbing Perusahaan (50%)' }}
                        </span>
                        <span class="text-xs text-[#6B7280] ml-2">&bull; {{ $evaluation->mentor?->user?->name ?? '-' }}</span>
                    </div>
                    <div class="font-mono text-sm font-semibold text-[#111827] tabular-nums">
                        Skor Komponen: {{ number_format($evaluation->final_component_score, 2) }}
                    </div>
                </div>

                @if ($evaluation->histories->isNotEmpty())
                    <div class="border-l-2 border-[#D7D3C8] pl-4 space-y-2.5">
                        @foreach ($evaluation->histories as $history)
                            <div class="text-xs text-[#374151]">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-medium text-[#111827]">
                                        {{ $history->action === 'created' ? 'Nilai Awal Dicatat' : 'Pembaruan Nilai' }}
                                        oleh {{ $history->changer?->name ?? 'Sistem' }}
                                    </span>
                                    <span class="font-mono text-[#6B7280]">{{ $history->recorded_at->format('d M Y H:i') }}</span>
                                </div>
                                <div class="mt-1 font-mono text-[11px] text-[#4B5563]">
                                    @if ($history->previous_scores)
                                        Sebelumnya: {{ number_format($history->previous_scores['final_component_score'] ?? 0, 2) }}
                                        &rarr;
                                    @endif
                                    Menjadi: <span class="font-semibold text-[#0F5C4D]">{{ number_format($history->final_component_score, 2) }}</span>
                                    (Disiplin {{ $history->discipline_score }}, Teknis {{ $history->technical_score }}, Komunikasi {{ $history->communication_score }}@if($evaluation->evaluator_type === 'academic'), Laporan {{ $history->report_score }}@endif)
                                </div>
                                @if ($history->notes)
                                    <div class="mt-0.5 text-[#6B7280] italic">"{{ $history->notes }}"</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="p-6 text-center text-sm text-[#6B7280]">Belum ada riwayat penilaian yang tercatat.</div>
        @endforelse
    </div>
</div>
