@extends('layouts.app')

@section('title', 'Pendaftaran PKL')
@section('header', 'Pendaftaran Praktik Kerja Lapangan')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-[#4B5563]">Ajukan pendaftaran PKL ke perusahaan mitra dan pantau status verifikasinya.</p>
        @if ($canCreate)
            <a href="{{ route('mahasiswa.registrations.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#0F5C4D] hover:bg-[#0B463A] text-white text-sm font-medium rounded">
                + Ajukan Pendaftaran PKL
            </a>
        @else
            <span class="text-xs px-3 py-1.5 bg-[#FFFBEB] border border-[#FDE68A] text-[#92400E] rounded">
                Anda memiliki pendaftaran PKL berstatus menunggu atau aktif.
            </span>
        @endif
    </div>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Perusahaan & Judul</th>
                        <th class="px-5 py-3">Pembimbing</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($registrations as $reg)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs">{{ $reg->registration_code }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $reg->company->name }}</div>
                                <div class="text-xs text-[#6B7280]">{{ $reg->title }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#374151]">
                                <div>Kampus: {{ $reg->academicMentor?->user?->name ?? 'Menunggu penetapan' }}</div>
                                <div>Perusahaan: {{ $reg->companyMentor?->user?->name ?? 'Menunggu penetapan' }}</div>
                            </td>
                            <td class="px-5 py-3.5"><x-status-badge :status="$reg->status" /></td>
                            <td class="px-5 py-3.5 text-right text-xs font-medium">
                                <a href="{{ route('mahasiswa.registrations.show', $reg) }}" class="text-[#0F5C4D] hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#6B7280]">Anda belum pernah mengajukan pendaftaran PKL.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
