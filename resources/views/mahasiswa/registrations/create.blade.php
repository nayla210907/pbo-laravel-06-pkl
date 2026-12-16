@extends('layouts.app')

@section('title', 'Ajukan PKL')
@section('header', 'Formulir Pendaftaran PKL')

@section('content')
<div class="max-w-2xl bg-white border border-[#E4E1D8] rounded-md p-6">
    <form method="POST" action="{{ route('mahasiswa.registrations.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Perusahaan Tujuan</label>
            <select name="company_id" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
                <option value="">-- Pilih Perusahaan Mitra (Kuota Tersedia) --</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>
                        {{ $company->name }} — {{ $company->industry_sector }} (Sisa kuota: {{ $company->remainingQuota() }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Topik / Posisi PKL</label>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pengembangan Sistem Informasi Inventaris" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Target Logbook</label>
                <input type="number" name="target_logbook_count" min="5" max="120" value="{{ old('target_logbook_count', 20) }}" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Ringkasan Rencana Kegiatan</label>
            <textarea name="proposal_summary" rows="3" class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">{{ old('proposal_summary') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Dokumen Pendukung (PDF/JPG/PNG, maks. 2MB)</label>
            <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-sm text-[#374151] file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-[#D7D3C8] file:bg-[#FAF9F6] file:text-xs file:font-medium">
        </div>

        <div class="flex justify-end gap-3 pt-2 border-t border-[#EFECE4]">
            <a href="{{ route('mahasiswa.registrations.index') }}" class="px-4 py-2 text-sm text-[#374151] border border-[#D7D3C8] rounded">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm font-medium bg-[#0F5C4D] text-white rounded cursor-pointer">Kirim Pendaftaran</button>
        </div>
    </form>
</div>
@endsection
