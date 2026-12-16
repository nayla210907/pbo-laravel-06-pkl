@extends('layouts.app')

@section('title', 'Detail Penilaian PKL')
@section('header', 'Rincian & Riwayat Penilaian PKL')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-[#E4E1D8] rounded-md p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="font-mono text-xs text-[#0F5C4D]">{{ $registration->registration_code }} &bull; {{ $registration->student->nim }}</div>
            <h2 class="text-lg font-semibold text-[#111827] mt-1">{{ $registration->student->user->name }}</h2>
            <p class="text-sm text-[#4B5563]">{{ $registration->company->name }}</p>
        </div>
        <div class="text-left sm:text-right">
            @if ($monitoring['evaluation_summary']['is_complete'])
                <div class="text-xs text-[#6B7280]">Nilai Akhir (50/50)</div>
                <div class="text-2xl font-mono font-semibold text-[#0F5C4D] tabular-nums">
                    {{ $monitoring['evaluation_summary']['final_score'] }} ({{ $monitoring['evaluation_summary']['grade'] }})
                </div>
                <div class="text-xs text-[#374151]">{{ $monitoring['evaluation_summary']['predicate'] }}</div>
            @else
                <span class="text-xs text-[#92400E] bg-[#FFFBEB] border border-[#FDE68A] px-2.5 py-1 rounded">Penilaian belum lengkap</span>
            @endif
        </div>
    </div>

    @include('partials.evaluation-history', ['evaluations' => $registration->evaluations])
</div>
@endsection
