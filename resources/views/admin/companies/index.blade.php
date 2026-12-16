@extends('layouts.app')

@section('title', 'Mitra Perusahaan')
@section('header', 'Manajemen Perusahaan Mitra PKL')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-[#4B5563]">Kuota terpakai dihitung khusus dari mahasiswa PKL dengan status disetujui (aktif).</p>
        <a href="{{ route('admin.companies.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#0F5C4D] hover:bg-[#0B463A] text-white text-sm font-medium rounded transition-colors">
            + Tambah Perusahaan
        </a>
    </div>

    <form method="GET" action="{{ route('admin.companies.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama perusahaan, PIC, bidang..." class="lg:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
        <select name="industry_sector" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            <option value="">Semua Bidang Usaha</option>
            @foreach ($sectors as $sec)
                <option value="{{ $sec }}" @selected($sector === $sec)>{{ $sec }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            <option value="">Semua Status</option>
            <option value="active" @selected($status === 'active')>Aktif</option>
            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('admin.companies.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">Perusahaan</th>
                        <th class="px-5 py-3">Bidang Usaha</th>
                        <th class="px-5 py-3">Kontak & PIC</th>
                        <th class="px-5 py-3">Kuota Aktif</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($companies as $company)
                        <tr class="hover:bg-[#FAF9F6]/70">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $company->name }}</div>
                                <div class="text-xs text-[#6B7280]">{{ Str::limit($company->address, 50) }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-[#374151]">{{ $company->industry_sector }}</td>
                            <td class="px-5 py-3.5 text-xs">
                                <div class="font-medium text-[#111827]">{{ $company->contact_person }}</div>
                                <div class="text-[#6B7280]">{{ $company->phone }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs tabular-nums">
                                <span class="font-semibold text-[#0F5C4D]">{{ $company->usedQuota() }}</span> / {{ $company->quota }}
                                <div class="text-[11px] text-[#6B7280]">Sisa: {{ $company->remainingQuota() }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$company->is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2 text-xs font-medium">
                                <a href="{{ route('admin.companies.show', $company) }}" class="text-[#0F5C4D] hover:underline">Detail</a>
                                <a href="{{ route('admin.companies.edit', $company) }}" class="text-[#374151] hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.companies.destroy', $company) }}" class="inline" onsubmit="return confirm('Arsipkan perusahaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#B91C1C] hover:underline cursor-pointer">Arsipkan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#6B7280]">Tidak ada data perusahaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($companies->hasPages())
            <div class="px-5 py-3 border-t border-[#E4E1D8]">{{ $companies->links() }}</div>
        @endif
    </div>
</div>
@endsection
