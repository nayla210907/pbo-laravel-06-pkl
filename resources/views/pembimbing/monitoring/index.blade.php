@extends('layouts.app')

@section('title', 'PKL Progress Monitoring')
@section('header', 'PKL Progress Monitoring Mahasiswa Bimbingan')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('pembimbing.monitoring.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 items-center">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, kode PKL..." class="lg:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        <select name="status" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Status</option>
            <option value="approved" @selected($status === 'approved')>PKL Aktif</option>
            <option value="completed" @selected($status === 'completed')>Selesai</option>
        </select>
        <label class="inline-flex items-center gap-2 text-xs font-medium text-[#374151] px-2">
            <input type="checkbox" name="warning_only" value="1" @checked($warningOnly) class="w-4 h-4 rounded border-[#D7D3C8] text-[#0F5C4D]">
            <span>Hanya Peringatan</span>
        </label>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('pembimbing.monitoring.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    @include('partials.monitoring-table', ['monitoringList' => $monitoringList])
</div>
@endsection
