@extends('layouts.app')

@section('title', 'Data Mahasiswa')
@section('header', 'Manajemen Data Mahasiswa')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-[#4B5563]">Kelola akun mahasiswa, profil akademik, dan status keaktifan tanpa menghapus riwayat PKL.</p>
        <a href="{{ route('admin.students.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#0F5C4D] hover:bg-[#0B463A] text-white text-sm font-medium rounded transition-colors">
            + Tambah Mahasiswa
        </a>
    </div>

    <form method="GET" action="{{ route('admin.students.index') }}" class="bg-white border border-[#E4E1D8] rounded-md p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, email..." class="lg:col-span-2 px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
        <select name="study_program" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            <option value="">Semua Program Studi</option>
            @foreach ($studyPrograms as $prodi)
                <option value="{{ $prodi }}" @selected($studyProgram === $prodi)>{{ $prodi }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            <option value="">Semua Status Akun</option>
            <option value="active" @selected($status === 'active')>Aktif</option>
            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-3 py-2 bg-[#111917] text-white text-sm font-medium rounded cursor-pointer">Filter</button>
            <a href="{{ route('admin.students.index') }}" class="px-3 py-2 bg-[#FAF9F6] border border-[#D7D3C8] text-sm text-[#374151] rounded">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-[#E4E1D8] rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF9F6] border-b border-[#E4E1D8] text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">
                    <tr>
                        <th class="px-5 py-3">NIM</th>
                        <th class="px-5 py-3">Nama & Email</th>
                        <th class="px-5 py-3">Program Studi</th>
                        <th class="px-5 py-3">PKL Aktif</th>
                        <th class="px-5 py-3">Akun</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4]">
                    @forelse ($students as $student)
                        <tr class="hover:bg-[#FAF9F6]/70">
                            <td class="px-5 py-3.5 font-mono text-xs text-[#111827]">{{ $student->nim }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#111827]">{{ $student->user->name }}</div>
                                <div class="text-xs text-[#6B7280]">{{ $student->user->email }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="text-[#111827]">{{ $student->study_program }}</div>
                                <div class="text-xs text-[#6B7280]">Angkatan {{ $student->batch_year }} &bull; Sem {{ $student->semester }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#374151]">
                                {{ $student->activeRegistration?->company?->name ?? 'Belum aktif' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$student->user->is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2 text-xs font-medium">
                                <a href="{{ route('admin.students.show', $student) }}" class="text-[#0F5C4D] hover:underline">Detail</a>
                                <a href="{{ route('admin.students.edit', $student) }}" class="text-[#374151] hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.students.destroy', $student) }}" class="inline" onsubmit="return confirm('Arsipkan dan nonaktifkan mahasiswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#B91C1C] hover:underline cursor-pointer">Arsipkan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-[#6B7280]">Tidak ada data mahasiswa yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($students->hasPages())
            <div class="px-5 py-3 border-t border-[#E4E1D8]">{{ $students->links() }}</div>
        @endif
    </div>
</div>
@endsection
