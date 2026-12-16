@extends('layouts.app')

@section('title', 'Detail Mahasiswa Bimbingan')
@section('header', 'Detail Progres Mahasiswa Bimbingan')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-[#E4E1D8] rounded-md p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="font-mono text-xs text-[#0F5C4D]">{{ $registration->registration_code }} &bull; NIM {{ $registration->student->nim }}</div>
            <h2 class="text-xl font-semibold text-[#111827] mt-1">{{ $registration->student->user->name }}</h2>
            <p class="text-sm text-[#4B5563]">{{ $registration->company->name }} &bull; {{ $monitoring['period_label'] }}</p>
        </div>
        <a href="{{ route('pembimbing.evaluations.edit', $registration) }}" class="px-4 py-2 text-sm font-medium bg-[#0F5C4D] text-white rounded">
            Input / Edit Penilaian
        </a>
    </div>

    <div class="bg-white border border-[#E4E1D8] rounded-md p-5 space-y-3">
        <div class="flex items-center justify-between">
            <span class="text-sm font-semibold text-[#111827]">Progres Logbook Disetujui</span>
            <span class="font-mono text-sm font-semibold text-[#0F5C4D]">{{ $monitoring['approved_percentage'] }}%</span>
        </div>
        <div class="w-full bg-[#ECE9E0] h-2 rounded-full overflow-hidden">
            <div class="bg-[#0F5C4D] h-2 rounded-full" style="width: {{ $monitoring['approved_percentage'] }}%"></div>
        </div>
        @if ($monitoring['has_logbook_warning'])
            <div class="text-xs text-[#92400E] bg-[#FFFBEB] border border-[#FDE68A] rounded px-3 py-2">{{ $monitoring['warning_message'] }}</div>
        @endif
    </div>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E1D8] font-semibold text-sm text-[#111827]">Catatan Logbook Mahasiswa</div>
        <div class="divide-y divide-[#EFECE4]">
            @forelse ($registration->logbooks->sortByDesc('activity_date') as $log)
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="text-xs font-mono text-[#6B7280]">{{ $log->activity_date->format('d M Y') }} &bull; {{ number_format($log->hours, 1) }} jam</div>
                        <div class="font-medium text-sm text-[#111827]">{{ $log->activity_title }}</div>
                        <div class="text-xs text-[#4B5563]">{{ $log->description }}</div>
                    </div>
                    <x-status-badge :status="$log->status" />
                </div>
            @empty
                <div class="p-6 text-center text-sm text-[#6B7280]">Belum ada logbook diisi.</div>
            @endforelse
        </div>
    </div>

    @include('partials.evaluation-history', ['evaluations' => $registration->evaluations])
</div>
@endsection
