@extends('layouts.app')

@section('title', 'Detail Pendaftaran PKL')
@section('header', 'Detail Pendaftaran PKL')

@section('content')
<div class="max-w-3xl bg-white border border-[#E4E1D8] rounded-md p-6 space-y-5">
    <div class="flex items-start justify-between gap-4 border-b border-[#EFECE4] pb-4">
        <div>
            <div class="font-mono text-xs text-[#0F5C4D]">{{ $registration->registration_code }}</div>
            <h2 class="text-lg font-semibold text-[#111827] mt-1">{{ $registration->title }}</h2>
            <p class="text-sm text-[#4B5563]">{{ $registration->company->name }} &bull; {{ $registration->company->address }}</p>
        </div>
        <x-status-badge :status="$registration->status" />
    </div>

    <dl class="grid sm:grid-cols-2 gap-4 text-sm">
        <div>
            <dt class="text-xs text-[#6B7280]">Periode Pelaksanaan</dt>
            <dd class="font-medium text-[#111827]">{{ $registration->start_date->format('d M Y') }} - {{ $registration->end_date->format('d M Y') }}</dd>
        </div>
        <div>
            <dt class="text-xs text-[#6B7280]">Kontak Perusahaan</dt>
            <dd class="text-[#111827]">{{ $registration->company->contact_person }} ({{ $registration->company->phone }})</dd>
        </div>
        <div>
            <dt class="text-xs text-[#6B7280]">Pembimbing Kampus</dt>
            <dd class="text-[#111827]">{{ $registration->academicMentor?->user?->name ?? 'Menunggu penetapan' }}</dd>
        </div>
        <div>
            <dt class="text-xs text-[#6B7280]">Pembimbing Perusahaan</dt>
            <dd class="text-[#111827]">{{ $registration->companyMentor?->user?->name ?? 'Menunggu penetapan' }}</dd>
        </div>
    </dl>

    @if ($registration->admin_notes)
        <div class="p-3.5 rounded bg-[#FAF9F6] border border-[#E4E1D8] text-sm text-[#374151]">
            <span class="font-semibold">Catatan Admin:</span> {{ $registration->admin_notes }}
        </div>
    @endif

    <div class="pt-3 border-t border-[#EFECE4] flex items-center justify-between">
        <a href="{{ route('registrations.document', $registration) }}" class="px-3 py-1.5 text-xs font-medium bg-[#FAF9F6] border border-[#D7D3C8] rounded text-[#0F5C4D]">
            Unduh Dokumen Pengajuan
        </a>
        <a href="{{ route('mahasiswa.registrations.index') }}" class="text-sm text-[#4B5563] hover:underline">Kembali</a>
    </div>
</div>
@endsection
