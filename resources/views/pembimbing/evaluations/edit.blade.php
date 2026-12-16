@extends('layouts.app')

@section('title', 'Input Penilaian PKL')
@section('header', 'Form Penilaian & Riwayat Nilai')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-6 bg-white border border-[#E4E1D8] rounded-md p-6 space-y-5">
        <div class="border-b border-[#EFECE4] pb-4">
            <div class="font-mono text-xs text-[#0F5C4D]">
                {{ $mentor->isCompany() ? 'Penilaian Pembimbing Perusahaan (Bobot 50%)' : 'Penilaian Pembimbing Kampus (Bobot 50%)' }}
            </div>
            <h2 class="text-lg font-semibold text-[#111827] mt-1">{{ $registration->student->user->name }} ({{ $registration->student->nim }})</h2>
            <p class="text-xs text-[#6B7280]">{{ $registration->company->name }} &bull; {{ $registration->title }}</p>
        </div>

        <form method="POST" action="{{ route('pembimbing.evaluations.upsert', $registration) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Kedisiplinan (0–100)</label>
                    <input type="number" step="0.01" min="0" max="100" name="discipline_score" value="{{ old('discipline_score', $currentEvaluation?->discipline_score) }}" required class="w-full px-3 py-2 text-sm font-mono bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Kemampuan Teknis (0–100)</label>
                    <input type="number" step="0.01" min="0" max="100" name="technical_score" value="{{ old('technical_score', $currentEvaluation?->technical_score) }}" required class="w-full px-3 py-2 text-sm font-mono bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Komunikasi & Kerja Sama (0–100)</label>
                    <input type="number" step="0.01" min="0" max="100" name="communication_score" value="{{ old('communication_score', $currentEvaluation?->communication_score) }}" required class="w-full px-3 py-2 text-sm font-mono bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                </div>
                @if ($mentor->isAcademic())
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Laporan PKL (0–100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="report_score" value="{{ old('report_score', $currentEvaluation?->report_score) }}" required class="w-full px-3 py-2 text-sm font-mono bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                    </div>
                @endif
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Catatan Evaluasi</label>
                <textarea name="notes" rows="3" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">{{ old('notes', $currentEvaluation?->notes) }}</textarea>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-[#EFECE4]">
                <a href="{{ route('pembimbing.evaluations.index') }}" class="text-sm text-[#4B5563] hover:underline">Kembali</a>
                <button type="submit" class="px-4 py-2 text-sm font-medium bg-[#0F5C4D] hover:bg-[#0B463A] text-white rounded cursor-pointer">
                    Simpan Penilaian
                </button>
            </div>
        </form>
    </div>

    <div class="lg:col-span-6 space-y-5">
        <div class="bg-white border border-[#E4E1D8] rounded-md p-5">
            <div class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Ringkasan Nilai Gabungan</div>
            @if ($monitoring['evaluation_summary']['is_complete'])
                <div class="mt-2 text-2xl font-mono font-semibold text-[#0F5C4D]">
                    {{ $monitoring['evaluation_summary']['final_score'] }} &bull; {{ $monitoring['evaluation_summary']['grade'] }}
                </div>
                <div class="text-xs text-[#4B5563]">{{ $monitoring['evaluation_summary']['predicate'] }}</div>
            @else
                <div class="mt-2 text-sm text-[#6B7280]">Menunggu kelengkapan komponen kampus (50%) dan perusahaan (50%).</div>
            @endif
        </div>

        @include('partials.evaluation-history', ['evaluations' => $registration->evaluations])
    </div>
</div>
@endsection
