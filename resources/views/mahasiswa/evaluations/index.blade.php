@extends('layouts.app')

@section('title', 'Hasil Penilaian')
@section('header', 'Hasil Penilaian Akhir PKL')

@section('content')
<div class="space-y-6">
    @if ($registration && $monitoring)
        <div class="bg-white border border-[#E4E1D8] rounded-md p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="font-mono text-xs text-[#0F5C4D]">{{ $registration->registration_code }}</div>
                <h2 class="text-lg font-semibold text-[#111827] mt-1">{{ $registration->company->name }}</h2>
                <p class="text-sm text-[#4B5563]">{{ $registration->title }}</p>
            </div>
            <div class="text-left sm:text-right">
                @if ($monitoring['evaluation_summary']['is_complete'])
                    <div class="text-xs text-[#6B7280]">Nilai Akhir Gabungan (50% Kampus + 50% Perusahaan)</div>
                    <div class="text-3xl font-mono font-semibold text-[#0F5C4D] tabular-nums">
                        {{ $monitoring['evaluation_summary']['final_score'] }} &bull; {{ $monitoring['evaluation_summary']['grade'] }}
                    </div>
                    <div class="text-xs text-[#374151]">Predikat: {{ $monitoring['evaluation_summary']['predicate'] }}</div>
                @else
                    <div class="text-xs text-[#92400E] bg-[#FFFBEB] border border-[#FDE68A] px-3 py-1.5 rounded">
                        Menunggu kelengkapan nilai dari pembimbing kampus dan perusahaan.
                    </div>
                @endif
            </div>
        </div>

        @include('partials.evaluation-history', ['evaluations' => $registration->evaluations])
    @else
        <div class="bg-white border border-[#E4E1D8] rounded-md p-8 text-center text-sm text-[#6B7280]">
            Belum ada data penilaian karena Anda belum memiliki pendaftaran PKL.
        </div>
    @endif
</div>
@endsection
