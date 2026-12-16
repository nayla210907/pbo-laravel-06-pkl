@extends('layouts.app')

@section('title', 'Detail Pembimbing')
@section('header', 'Detail Pembimbing & Daftar Bimbingan')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-[#E4E1D8] rounded-md p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="font-mono text-xs text-[#0F5C4D]">{{ $mentor->nip_or_code }} &bull; {{ $mentor->isCompany() ? 'Pembimbing Perusahaan' : 'Pembimbing Kampus' }}</div>
            <h2 class="text-xl font-semibold text-[#111827] mt-1">{{ $mentor->user->name }}</h2>
            <p class="text-sm text-[#4B5563]">{{ $mentor->user->email }} &bull; {{ $mentor->company?->name ?? ($mentor->expertise ?? '-') }}</p>
        </div>
        <x-status-badge :status="$mentor->user->is_active ? 'active' : 'inactive'" />
    </div>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E1D8] font-semibold text-sm text-[#111827]">Mahasiswa Bimbingan ({{ $registrations->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">Mahasiswa</th>
                        <th class="px-5 py-3">Perusahaan</th>
                        <th class="px-5 py-3">Judul PKL</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($registrations as $reg)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="font-medium text-[#111827]">{{ $reg->student->user->name }}</div>
                                <div class="text-xs font-mono text-[#6B7280]">{{ $reg->student->nim }}</div>
                            </td>
                            <td class="px-5 py-3 text-[#374151]">{{ $reg->company->name }}</td>
                            <td class="px-5 py-3 text-xs text-[#4B5563]">{{ $reg->title }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$reg->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-[#6B7280]">Belum ada mahasiswa bimbingan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
