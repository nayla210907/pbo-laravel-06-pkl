@extends('layouts.app')

@section('title', 'Edit Pembimbing')
@section('header', 'Edit Data Pembimbing')

@section('content')
<div class="max-w-2xl bg-white border border-[#E4E1D8] rounded-md p-6">
    <form method="POST" action="{{ route('admin.mentors.update', $mentor) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $mentor->user->name) }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">NIP / Kode Pembimbing</label>
                <input type="text" name="nip_or_code" value="{{ old('nip_or_code', $mentor->nip_or_code) }}" required class="w-full px-3 py-2 text-sm font-mono bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Email Login</label>
                <input type="email" name="email" value="{{ old('email', $mentor->user->email) }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Tipe Pembimbing</label>
                <select name="type" id="mentor-type" onchange="toggleCompanyField()" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                    <option value="academic" @selected(old('type', $mentor->type) === 'academic')>Pembimbing Kampus</option>
                    <option value="company" @selected(old('type', $mentor->type) === 'company')>Pembimbing Perusahaan</option>
                </select>
            </div>
            <div id="company-field" class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Perusahaan</label>
                <select name="company_id" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                    <option value="">-- Pilih Perusahaan --</option>
                    @foreach ($companies as $comp)
                        <option value="{{ $comp->id }}" @selected(old('company_id', $mentor->company_id) == $comp->id)>{{ $comp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Bidang Keahlian / Jabatan</label>
                <input type="text" name="expertise" value="{{ old('expertise', $mentor->expertise) }}" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $mentor->phone) }}" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Status Akun</label>
                <select name="is_active" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                    <option value="1" @selected(old('is_active', $mentor->user->is_active) == true)>Aktif</option>
                    <option value="0" @selected(old('is_active', $mentor->user->is_active) == false)>Nonaktif</option>
                </select>
            </div>
            <div></div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Password Baru (Opsional)</label>
                <input type="password" name="password" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-2 border-t border-[#EFECE4]">
            <a href="{{ route('admin.mentors.index') }}" class="px-4 py-2 text-sm text-[#374151] border border-[#D7D3C8] rounded">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm font-medium bg-[#0F5C4D] text-white rounded cursor-pointer">Perbarui Pembimbing</button>
        </div>
    </form>
</div>
<script>
    function toggleCompanyField() {
        const type = document.getElementById('mentor-type').value;
        document.getElementById('company-field').style.display = type === 'company' ? 'block' : 'none';
    }
    toggleCompanyField();
</script>
@endsection
