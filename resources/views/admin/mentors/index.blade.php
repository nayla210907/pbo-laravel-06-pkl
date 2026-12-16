@extends('layouts.app')

@section('title', 'Data Pembimbing')
@section('header', 'Manajemen Pembimbing PKL')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-[#4B5563]">Kelola dosen pembimbing kampus dan pembimbing perusahaan (keduanya login dengan role Pembimbing).</p>
        <a href="{{ route('admin.mentors.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#0F5C4D] hover:bg-[#0B463A] text-white text-sm font-medium rounded transition-colors">
            + Tambah Pembimbing
        </a>
    </div>

    <form method="GET" action="{{ route('admin.mentors.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIP/kode, keahlian..." class="lg:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
        <select name="type" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            <option value="">Semua Tipe</option>
            <option value="academic" @selected($type === 'academic')>Pembimbing Kampus</option>
            <option value="company" @selected($type === 'company')>Pembimbing Perusahaan</option>
        </select>
        <select name="company_id" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            <option value="">Semua Perusahaan</option>
            @foreach ($companies as $comp)
                <option value="{{ $comp->id }}" @selected($companyId == $comp->id)>{{ $comp->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('admin.mentors.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">NIP / Kode</th>
                        <th class="px-5 py-3">Nama & Email</th>
                        <th class="px-5 py-3">Tipe & Instansi</th>
                        <th class="px-5 py-3">Bimbingan</th>
                        <th class="px-5 py-3">Akun</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($mentors as $mentor)
                        @php
                            $bimbinganCount = $mentor->isCompany() ? $mentor->company_registrations_count : $mentor->academic_registrations_count;
                        @endphp
                        <tr class="hover:bg-[#FAF9F6]/70">
                            <td class="px-5 py-3.5 font-mono text-xs">{{ $mentor->nip_or_code }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $mentor->user->name }}</div>
                                <div class="text-xs text-[#6B7280]">{{ $mentor->user->email }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="text-[#111827]">{{ $mentor->isCompany() ? 'Pembimbing Perusahaan' : 'Pembimbing Kampus' }}</div>
                                <div class="text-xs text-[#6B7280]">{{ $mentor->company?->name ?? ($mentor->expertise ?? 'Program Studi') }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs tabular-nums">{{ $bimbinganCount }} mhs</td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$mentor->user->is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2 text-xs font-medium">
                                <a href="{{ route('admin.mentors.show', $mentor) }}" class="text-[#0F5C4D] hover:underline">Detail</a>
                                <a href="{{ route('admin.mentors.edit', $mentor) }}" class="text-[#374151] hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.mentors.destroy', $mentor) }}" class="inline" onsubmit="return confirm('Arsipkan dan nonaktifkan pembimbing ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#B91C1C] hover:underline cursor-pointer">Arsipkan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#6B7280]">Tidak ada data pembimbing.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($mentors->hasPages())
            <div class="px-5 py-3 border-t border-[#E4E1D8]">{{ $mentors->links() }}</div>
        @endif
    </div>
</div>
@endsection
