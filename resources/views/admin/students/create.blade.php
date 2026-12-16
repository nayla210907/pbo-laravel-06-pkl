@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')
@section('header', 'Tambah Data Mahasiswa')

@section('content')
<div class="max-w-3xl bg-white border border-[#E4E1D8] rounded-md p-6">
    <form method="POST" action="{{ route('admin.students.store') }}" class="space-y-5">
        @csrf

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" required class="w-full px-3 py-2 text-sm font-mono bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Program Studi</label>
                <input type="text" name="study_program" value="{{ old('study_program') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Fakultas</label>
                <input type="text" name="faculty" value="{{ old('faculty') }}" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Angkatan</label>
                    <input type="number" name="batch_year" value="{{ old('batch_year', date('Y') - 3) }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Semester</label>
                    <input type="number" name="semester" value="{{ old('semester', 6) }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Password Awal</label>
                <input type="password" name="password" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Alamat</label>
            <textarea name="address" rows="2" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">{{ old('address') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-[#EFECE4]">
            <a href="{{ route('admin.students.index') }}" class="px-4 py-2 text-sm text-[#374151] border border-[#D7D3C8] rounded">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm font-medium bg-[#0F5C4D] hover:bg-[#0B463A] text-white rounded cursor-pointer">Simpan Mahasiswa</button>
        </div>
    </form>
</div>
@endsection
