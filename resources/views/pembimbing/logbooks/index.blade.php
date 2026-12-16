@extends('layouts.app')

@section('title', 'Review Logbook')
@section('header', 'Persetujuan & Revisi Logbook Mahasiswa')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('pembimbing.logbooks.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari aktivitas atau nama mahasiswa..." class="lg:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        <select name="registration_id" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Mahasiswa Bimbingan</option>
            @foreach ($assignedRegistrations as $reg)
                <option value="{{ $reg->id }}" @selected($registrationId == $reg->id)>{{ $reg->student->user->name }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            <option value="">Semua Status</option>
            <option value="pending" @selected($status === 'pending')>Menunggu Persetujuan</option>
            <option value="approved" @selected($status === 'approved')>Disetujui</option>
            <option value="revision" @selected($status === 'revision')>Perlu Revisi</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('pembimbing.logbooks.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    <div class="space-y-4">
        @forelse ($logbooks as $log)
            <div class="bg-white border border-[#E4E1D8] rounded-md p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div>
                        <div class="text-xs font-mono text-[#0F5C4D]">
                            {{ $log->activity_date->format('d M Y') }} &bull; {{ number_format($log->hours, 1) }} jam &bull; {{ $log->registration->student->user->name }} ({{ $log->registration->student->nim }})
                        </div>
                        <h3 class="text-base font-semibold text-[#111827] mt-1">{{ $log->activity_title }}</h3>
                        <p class="text-sm text-[#374151] mt-1">{{ $log->description }}</p>
                        @if ($log->evidence_path)
                            <a href="{{ route('logbooks.evidence', $log) }}" class="inline-block mt-2 text-xs font-medium text-[#0F5C4D] hover:underline">Unduh Bukti Kegiatan</a>
                        @endif
                    </div>
                    <x-status-badge :status="$log->status" />
                </div>

                <form method="POST" action="{{ route('pembimbing.logbooks.review', $log) }}" class="pt-3 border-t border-[#EFECE4] flex flex-col md:flex-row gap-3 items-stretch md:items-center">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="mentor_notes" value="{{ old('mentor_notes', $log->mentor_notes) }}" placeholder="Catatan persetujuan / alasan revisi (wajib jika revisi)..." class="flex-1 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                    <div class="flex gap-2">
                        <button type="submit" name="status" value="approved" class="px-3.5 py-2 text-xs font-medium bg-[#0F5C4D] hover:bg-[#0B463A] text-white rounded cursor-pointer">Setujui</button>
                        <button type="submit" name="status" value="revision" class="px-3.5 py-2 text-xs font-medium bg-[#B45309] hover:bg-[#92400E] text-white rounded cursor-pointer">Minta Revisi</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-white border border-[#E4E1D8] rounded-md p-8 text-center text-sm text-[#6B7280]">
                Belum ada logbook mahasiswa bimbingan yang perlu ditinjau.
            </div>
        @endforelse
    </div>

    @if ($logbooks->hasPages())
        <div>{{ $logbooks->links() }}</div>
    @endif
</div>
@endsection
