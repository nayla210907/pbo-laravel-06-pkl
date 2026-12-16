
@extends('layouts.app')

@section('title', 'Pendaftaran PKL')
@section('header', 'Pendaftaran & Verifikasi PKL')

@section('content')
<div class="space-y-6">

    <!-- PAGE INTRO -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-lg font-extrabold text-[#17251E]">
                Data Pendaftaran PKL
            </h2>
            <p class="text-xs text-[#849188] mt-1">
                Kelola dan verifikasi pengajuan praktik kerja lapangan mahasiswa.
            </p>
        </div>

        <div class="text-xs text-[#718078]">
            Total data: <span class="font-bold text-[#176447]">{{ $registrations->total() }}</span> pendaftaran
        </div>
    </div>

    <!-- FILTER -->
    <form method="GET"
          action="{{ route('admin.registrations.index') }}"
          class="bg-white border border-[#E5E9E5] rounded-xl p-5 shadow-sm">

        <div class="flex items-center gap-2 mb-4">
            <svg class="w-5 h-5 text-[#176447]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M4 5h16M7 12h10m-7 7h4"/>
            </svg>
            <h3 class="text-sm font-bold text-[#26352E]">Filter Pendaftaran</h3>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3">

            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-[#526158] mb-1.5">
                    Pencarian
                </label>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kode, nama, NIM, judul..."
                    class="w-full px-3 py-2.5 text-xs bg-[#F8FAF8] border border-[#DDE5DE] rounded-lg outline-none focus:border-[#24815E] focus:ring-2 focus:ring-[#24815E]/10">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#526158] mb-1.5">
                    Status
                </label>
                <select name="status"
                    class="w-full px-3 py-2.5 text-xs bg-[#F8FAF8] border border-[#DDE5DE] rounded-lg outline-none focus:border-[#24815E]">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu Verifikasi</option>
                    <option value="approved" @selected($status === 'approved')>Disetujui (Aktif)</option>
                    <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                    <option value="completed" @selected($status === 'completed')>Selesai</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#526158] mb-1.5">
                    Perusahaan
                </label>
                <select name="company_id"
                    class="w-full px-3 py-2.5 text-xs bg-[#F8FAF8] border border-[#DDE5DE] rounded-lg outline-none focus:border-[#24815E]">
                    <option value="">Semua Perusahaan</option>
                    @foreach ($companies as $comp)
                        <option value="{{ $comp->id }}" @selected($companyId == $comp->id)>
                            {{ $comp->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="flex-1 px-3 py-2.5 bg-[#176447] hover:bg-[#12543B] text-white text-xs font-bold rounded-lg transition-colors cursor-pointer">
                    Terapkan
                </button>

                <a href="{{ route('admin.registrations.index') }}"
                    class="px-3 py-2.5 bg-[#F1F4F1] hover:bg-[#E5EBE6] border border-[#DDE5DE] text-[#526158] text-xs font-semibold rounded-lg transition-colors">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- TABLE -->
    <div class="bg-white border border-[#E5E9E5] rounded-xl shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-[#E9EEE9] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#26352E]">
                    Daftar Pendaftaran
                </h3>
                <p class="text-[11px] text-[#87938B] mt-1">
                    Informasi pengajuan praktik kerja lapangan mahasiswa
                </p>
            </div>

            <span class="hidden sm:inline-flex items-center gap-1.5 text-[10px] font-semibold text-[#176447] bg-[#EAF5EF] px-3 py-1.5 rounded-full">
                <span class="w-1.5 h-1.5 bg-[#16A36B] rounded-full"></span>
                Data Pendaftaran
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">

                <thead class="bg-[#F7F9F7] border-b border-[#E5E9E5] text-[10px] font-bold uppercase tracking-wider text-[#718078]">
                    <tr>
                        <th class="px-5 py-4">Kode</th>
                        <th class="px-5 py-4">Mahasiswa</th>
                        <th class="px-5 py-4">Perusahaan & Judul</th>
                        <th class="px-5 py-4">Pembimbing</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#EEF1EE]">

                    @forelse ($registrations as $reg)

                        <tr class="hover:bg-[#F8FAF8] transition-colors">

                            <!-- KODE -->
                            <td class="px-5 py-4">
                                <span class="inline-block font-mono text-[10px] font-semibold text-[#176447] bg-[#EAF5EF] px-2 py-1 rounded">
                                    {{ $reg->registration_code }}
                                </span>
                            </td>

                            <!-- MAHASISWA -->
                            <td class="px-5 py-4 min-w-[160px]">
                                <div class="font-bold text-[#26352E]">
                                    {{ $reg->student->user->name }}
                                </div>
                                <div class="text-[10px] text-[#87938B] mt-1 font-mono">
                                    NIM: {{ $reg->student->nim }}
                                </div>
                            </td>

                            <!-- PERUSAHAAN -->
                            <td class="px-5 py-4 min-w-[180px]">
                                <div class="font-semibold text-[#26352E]">
                                    {{ $reg->company->name }}
                                </div>
                                <div class="text-[10px] text-[#87938B] mt-1 leading-relaxed">
                                    {{ Str::limit($reg->title, 55) }}
                                </div>
                            </td>

                            <!-- PEMBIMBING -->
                            <td class="px-5 py-4 min-w-[170px]">
                                <div class="text-[#526158] text-[10px]">
                                    <span class="font-bold">Kampus:</span>
                                    {{ $reg->academicMentor?->user?->name ?? '-' }}
                                </div>
                                <div class="text-[#526158] text-[10px] mt-1">
                                    <span class="font-bold">Perusahaan:</span>
                                    {{ $reg->companyMentor?->user?->name ?? '-' }}
                                </div>
                            </td>

                            <!-- STATUS -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <x-status-badge :status="$reg->status" />
                            </td>

                            <!-- AKSI -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.registrations.show', $reg) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-[#EAF5EF] hover:bg-[#D8EDE0] text-[#176447] font-bold text-[10px] rounded-lg transition-colors">

                                    Detail & Verifikasi

                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-10 h-10 text-[#BCC8BE] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                    </svg>

                                    <p class="text-sm font-bold text-[#526158]">
                                        Tidak Ada Pendaftaran
                                    </p>

                                    <p class="text-xs text-[#9AA69E] mt-1">
                                        Belum ada data yang sesuai dengan pencarian.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if ($registrations->hasPages())
            <div class="px-5 py-4 border-t border-[#E9EEE9] bg-[#FCFDFC]">
                {{ $registrations->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
