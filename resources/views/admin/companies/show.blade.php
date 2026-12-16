@extends('layouts.app')

@section('title', 'Detail Perusahaan')
@section('header', 'Detail Mitra Perusahaan')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-[#E4E1D8] rounded-md p-6 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-[#0F5C4D]">{{ $company->industry_sector }}</div>
            <h2 class="text-xl font-semibold text-[#111827] mt-1">{{ $company->name }}</h2>
            <p class="text-sm text-[#4B5563] mt-1">{{ $company->address }}</p>
            <p class="text-xs text-[#6B7280] mt-2">PIC: {{ $company->contact_person }} &bull; {{ $company->phone }} @if($company->email) &bull; {{ $company->email }} @endif</p>
        </div>
        <div class="flex flex-col items-start sm:items-end gap-2">
            <x-status-badge :status="$company->is_active ? 'active' : 'inactive'" />
            <div class="text-xs font-mono text-[#111827]">Kuota Aktif: {{ $company->usedQuota() }}/{{ $company->quota }} (Sisa {{ $company->remainingQuota() }})</div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E4E1D8] font-semibold text-sm text-[#111827]">Pembimbing Lapangan Terdaftar</div>
            <div class="divide-y divide-[#EFECE4]">
                @forelse ($company->mentors as $mentor)
                    <div class="px-5 py-3 flex items-center justify-between text-sm">
                        <div>
                            <div class="font-medium text-[#111827]">{{ $mentor->user->name }}</div>
                            <div class="text-xs text-[#6B7280]">{{ $mentor->expertise ?? 'Pembimbing Lapangan' }}</div>
                        </div>
                        <span class="font-mono text-xs text-[#6B7280]">{{ $mentor->nip_or_code }}</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-[#6B7280]">Belum ada pembimbing perusahaan terdaftar.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E4E1D8] font-semibold text-sm text-[#111827]">Mahasiswa PKL di Perusahaan Ini</div>
            <div class="divide-y divide-[#EFECE4]">
                @forelse ($company->registrations as $reg)
                    <div class="px-5 py-3 flex items-center justify-between text-sm">
                        <div>
                            <div class="font-medium text-[#111827]">{{ $reg->student->user->name }}</div>
                            <div class="text-xs font-mono text-[#6B7280]">{{ $reg->student->nim }} &bull; {{ $reg->registration_code }}</div>
                        </div>
                        <x-status-badge :status="$reg->status" />
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-[#6B7280]">Belum ada mahasiswa yang mendaftar di perusahaan ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
