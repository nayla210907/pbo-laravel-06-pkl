
@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran PKL')
@section('header', 'Detail & Verifikasi Pendaftaran PKL')

@section('content')
<div class="space-y-6">

    {{-- Header halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-sm text-gray-500">Informasi lengkap pengajuan mahasiswa dan proses verifikasi.</p>
            <div class="mt-2">
                <a href="{{ route('admin.registrations.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-[#0F5C4D] hover:text-[#0B463A]">
                    <span>&larr;</span> Kembali ke Data Pendaftaran
                </a>
            </div>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-[#E4E1D8] rounded-xl">
            <span class="text-xs text-gray-500">Kode Pendaftaran</span>
            <span class="font-mono text-sm font-semibold text-[#0F5C4D]">{{ $registration->registration_code }}</span>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">

        {{-- Informasi pendaftaran --}}
        <div class="lg:col-span-7 space-y-6">

            <div class="bg-white border border-[#E4E1D8] rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-[#EFECE4]">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#0F5C4D] mb-2">
                                Informasi Pendaftaran
                            </p>
                            <h2 class="text-xl font-bold text-gray-900">
                                {{ $registration->title }}
                            </h2>
                            <p class="text-sm text-gray-500 mt-2">
                                {{ $registration->student->user->name }}
                                <span class="mx-1">•</span>
                                {{ $registration->student->nim }}
                            </p>
                        </div>
                        <x-status-badge :status="$registration->status" />
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-4">Detail Pelaksanaan PKL</h3>
                        <dl class="grid sm:grid-cols-2 gap-5">
                            <div class="p-4 bg-[#FAF9F6] rounded-xl">
                                <dt class="text-xs text-gray-500 mb-1">Perusahaan Tujuan</dt>
                                <dd class="font-semibold text-gray-900">
                                    {{ $registration->company->name }}
                                </dd>
                                <dd class="text-xs text-gray-500 mt-2">
                                    Sisa Kuota:
                                    <span class="font-semibold text-[#0F5C4D]">
                                        {{ $registration->company->remainingQuota() }}/{{ $registration->company->quota }}
                                    </span>
                                </dd>
                            </div>

                            <div class="p-4 bg-[#FAF9F6] rounded-xl">
                                <dt class="text-xs text-gray-500 mb-1">Periode PKL</dt>
                                <dd class="font-semibold text-gray-900">
                                    {{ $monitoring['period_label'] }}
                                </dd>
                            </div>

                            <div class="p-4 bg-[#FAF9F6] rounded-xl">
                                <dt class="text-xs text-gray-500 mb-1">Pembimbing Kampus</dt>
                                <dd class="font-medium text-gray-900">
                                    {{ $registration->academicMentor?->user?->name ?? 'Belum ditetapkan' }}
                                </dd>
                            </div>

                            <div class="p-4 bg-[#FAF9F6] rounded-xl">
                                <dt class="text-xs text-gray-500 mb-1">Pembimbing Perusahaan</dt>
                                <dd class="font-medium text-gray-900">
                                    {{ $registration->companyMentor?->user?->name ?? 'Belum ditetapkan' }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    @if ($registration->proposal_summary)
                        <div class="border-t border-[#EFECE4] pt-5">
                            <h3 class="text-sm font-semibold text-gray-900 mb-2">
                                Ringkasan Rencana PKL
                            </h3>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                {{ $registration->proposal_summary }}
                            </p>
                        </div>
                    @endif

                    <div class="border-t border-[#EFECE4] pt-5">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900">Dokumen Pendukung</h3>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ basename($registration->document_path) }}
                                </p>
                            </div>
                            <a href="{{ route('registrations.document', $registration) }}"
                               class="inline-flex justify-center items-center gap-2 px-4 py-2 bg-[#E8F2EF] hover:bg-[#D7E9E3] text-[#0F5C4D] text-sm font-semibold rounded-lg transition">
                                Unduh Dokumen
                            </a>
                        </div>
                    </div>

                    @if ($registration->admin_notes)
                        <div class="p-4 bg-[#FAF9F6] border border-[#E4E1D8] rounded-xl">
                            <h3 class="text-xs font-bold text-gray-700 mb-1">
                                Catatan Verifikasi
                            </h3>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                {{ $registration->admin_notes }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Panel tindakan verifikasi --}}
        <div class="lg:col-span-5 space-y-5">

            @if ($registration->status === 'pending')

                {{-- Persetujuan --}}
                <div class="bg-white border border-[#D8E9E2] rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-5 bg-[#E8F2EF] border-b border-[#D8E9E2]">
                        <h3 class="font-bold text-[#0F5C4D]">Setujui Pendaftaran</h3>
                        <p class="text-xs text-gray-600 mt-1">
                            Tetapkan pembimbing sebelum menyetujui pengajuan PKL.
                        </p>
                    </div>

                    <div class="p-5">
                        <form method="POST" action="{{ route('admin.registrations.approve', $registration) }}" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Pembimbing Kampus
                                </label>
                                <select name="academic_mentor_id" required
                                        class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F5C4D]/20 focus:border-[#0F5C4D]">
                                    <option value="">-- Pilih Dosen Pembimbing --</option>
                                    @foreach ($academicMentors as $m)
                                        <option value="{{ $m->id }}" @selected(old('academic_mentor_id') == $m->id)>
                                            {{ $m->user->name }} ({{ $m->nip_or_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Pembimbing Perusahaan (Opsional)
                                </label>
                                <select name="company_mentor_id"
                                        class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F5C4D]/20 focus:border-[#0F5C4D]">
                                    <option value="">-- Pilih Pembimbing Perusahaan --</option>
                                    @foreach ($companyMentors as $m)
                                        <option value="{{ $m->id }}" @selected(old('company_mentor_id') == $m->id)>
                                            {{ $m->user->name }} ({{ $m->nip_or_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Catatan Persetujuan
                                </label>
                                <textarea name="admin_notes" rows="3"
                                          class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F5C4D]/20 focus:border-[#0F5C4D]">{{ old('admin_notes') }}</textarea>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 px-4 bg-[#0F5C4D] hover:bg-[#0B463A] text-white text-sm font-semibold rounded-lg transition">
                                Setujui Pendaftaran PKL
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Penolakan --}}
                <div class="bg-white border border-red-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-5 bg-red-50 border-b border-red-100">
                        <h3 class="font-bold text-red-800">Tolak Pendaftaran</h3>
                        <p class="text-xs text-red-700 mt-1">
                            Berikan alasan jika pengajuan mahasiswa ditolak.
                        </p>
                    </div>

                    <div class="p-5">
                        <form method="POST" action="{{ route('admin.registrations.reject', $registration) }}" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Alasan Penolakan
                                </label>
                                <textarea name="admin_notes" rows="3" required
                                          placeholder="Jelaskan alasan penolakan atau perbaikan yang diperlukan..."
                                          class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-400"></textarea>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 px-4 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition">
                                Tolak Pendaftaran
                            </button>
                        </form>
                    </div>
                </div>

            @elseif ($registration->status === 'approved')

                {{-- Penyelesaian PKL --}}
                <div class="bg-white border border-[#D8E9E2] rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-5 bg-[#E8F2EF] border-b border-[#D8E9E2]">
                        <h3 class="font-bold text-[#0F5C4D]">Penyelesaian PKL</h3>
                        <p class="text-xs text-gray-600 mt-1">
                            Selesaikan status PKL setelah masa pelaksanaan dan penilaian terpenuhi.
                        </p>
                    </div>

                    <div class="p-5">
                        <form method="POST" action="{{ route('admin.registrations.complete', $registration) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full py-3 px-4 bg-[#0F5C4D] hover:bg-[#0B463A] text-white text-sm font-semibold rounded-lg transition">
                                Tandai PKL Selesai
                            </button>
                        </form>
                    </div>
                </div>

            @endif

        </div>
    </div>
</div>
@endsection
