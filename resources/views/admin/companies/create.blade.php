@extends('layouts.app')

@section('title', 'Tambah Perusahaan')
@section('header', 'Tambah Mitra Perusahaan')

@section('content')
<div class="max-w-2xl bg-white border border-[#E4E1D8] rounded-md p-6">
    <form method="POST" action="{{ route('admin.companies.store') }}" class="space-y-5">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Nama Perusahaan</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Bidang Usaha</label>
                <input type="text" name="industry_sector" value="{{ old('industry_sector') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Kuota Mahasiswa</label>
                <input type="number" name="quota" min="1" value="{{ old('quota', 3) }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Kontak PIC</label>
                <input type="text" name="contact_person" value="{{ old('contact_person') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Email Perusahaan</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Alamat Lengkap</label>
                <textarea name="address" rows="3" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:border-[#0F5C4D]">{{ old('address') }}</textarea>
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-2 border-t border-[#EFECE4]">
            <a href="{{ route('admin.companies.index') }}" class="px-4 py-2 text-sm text-[#374151] border border-[#D7D3C8] rounded">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm font-medium bg-[#0F5C4D] text-white rounded cursor-pointer">Simpan Perusahaan</button>
        </div>
    </form>
</div>
@endsection
