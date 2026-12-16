@extends('layouts.app')

@section('title', 'PKL Progress Monitoring')
@section('header', 'PKL Progress Monitoring (Seluruh Mahasiswa)')

@section('content')
<div class="space-y-5">
    <div class="bg-white border border-[#E4E1D8] rounded-md grid grid-cols-2 lg:grid-cols-5 divide-y lg:divide-y-0 lg:divide-x divide-[#E4E1D8]">
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Mahasiswa Dipantau</div>
            <div class="mt-1 text-xl font-semibold text-[#111827] tabular-nums">{{ $summary['total'] }}</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Rata-rata Logbook Disetujui</div>
            <div class="mt-1 text-xl font-semibold text-[#0F5C4D] tabular-nums">{{ $summary['avg_approval'] }}%</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Logbook Belum Disetujui</div>
            <div class="mt-1 text-xl font-semibold text-[#B45309] tabular-nums">{{ $summary['unapproved_logbooks'] }}</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Peringatan Keterlambatan</div>
            <div class="mt-1 text-xl font-semibold text-[#B91C1C] tabular-nums">{{ $summary['warnings'] }}</div>
        </div>
        <div class="p-4">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Penilaian Lengkap</div>
            <div class="mt-1 text-xl font-semibold text-[#111827] tabular-nums">{{ $summary['completed_evaluations'] }}</div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.monitoring.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-2 lg:grid-cols-6 gap-3 items-center">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, kode PKL..." class="lg:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        <select name="company_id" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Perusahaan</option>
            @foreach ($companies as $comp)
                <option value="{{ $comp->id }}" @selected($companyId == $comp->id)>{{ $comp->name }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Aktif & Selesai</option>
            <option value="approved" @selected($status === 'approved')>PKL Aktif</option>
            <option value="completed" @selected($status === 'completed')>Selesai</option>
        </select>
        <label class="inline-flex items-center gap-2 text-xs font-medium text-[#374151] px-2">
            <input type="checkbox" name="warning_only" value="1" @checked($warningOnly) class="w-4 h-4 rounded border-[#D7D3C8] text-[#0F5C4D]">
            <span>Hanya Peringatan</span>
        </label>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('admin.monitoring.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    @include('partials.monitoring-table', ['monitoringList' => $monitoringList])
</div>
@endsection
