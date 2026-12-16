@extends('layouts.app')

@section('title', 'Edit Logbook')
@section('header', 'Perbarui Catatan Logbook')

@section('content')
<div class="max-w-2xl bg-white border border-[#E4E1D8] rounded-md p-6 space-y-5">
    @if ($logbook->mentor_notes)
        <div class="p-3.5 rounded bg-[#FFF7ED] border border-[#FED7AA] text-sm text-[#9A3412]">
            <span class="font-semibold">Catatan Revisi Pembimbing:</span> {{ $logbook->mentor_notes }}
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.logbooks.update', $logbook) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Tanggal Kegiatan</label>
                <input type="date" name="activity_date" value="{{ old('activity_date', $logbook->activity_date->toDateString()) }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Durasi (Jam)</label>
                <input type="number" step="0.5" min="0.5" max="24" name="hours" value="{{ old('hours', $logbook->hours) }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Judul Kegiatan</label>
            <input type="text" name="activity_title" value="{{ old('activity_title', $logbook->activity_title) }}" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Deskripsi Pekerjaan</label>
            <textarea name="description" rows="4" required class="w-full px-3 py-2 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded">{{ old('description', $logbook->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">Ganti Bukti Kegiatan (Opsional)</label>
            <input type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-[#374151] file:mr-3 file:py-1.5 file:px-3 file:rounded file:border file:border-[#D7D3C8] file:bg-[#FAF9F6] file:text-xs">
        </div>

        <div class="flex justify-end gap-3 pt-2 border-t border-[#EFECE4]">
            <a href="{{ route('mahasiswa.logbooks.index') }}" class="px-4 py-2 text-sm text-[#374151] border border-[#D7D3C8] rounded">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm font-medium bg-[#0F5C4D] text-white rounded cursor-pointer">Kirim Ulang Logbook</button>
        </div>
    </form>
</div>
@endsection
