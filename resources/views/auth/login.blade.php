@extends('layouts.guest')

@section('title', 'Masuk Sistem')

@section('content')
<div class="min-h-screen grid lg:grid-cols-12">
    {{-- Left Editorial Institutional Panel --}}
    <div class="hidden lg:flex lg:col-span-7 bg-[#111917] text-[#E5E7EB] p-12 xl:p-16 flex-col justify-between border-r border-[#1F2D29]">
        <div>
            <div class="inline-flex items-center gap-3 mb-12">
                <div class="w-9 h-9 rounded bg-[#0F5C4D] border border-[#1E7E6B] flex items-center justify-center text-white font-semibold text-sm">
                    PK
                </div>
                <div>
                    <div class="text-sm font-semibold text-white tracking-tight">PKL Management System</div>
                    <div class="text-[11px] uppercase tracking-wider text-[#9CA3AF]">Sistem Informasi Praktik Kerja Lapangan</div>
                </div>
            </div>

            <div class="max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#6EE7B7] mb-4">
                    Tata Kelola PKL Terpadu
                </p>
                <h1 class="text-3xl xl:text-4xl font-semibold tracking-tight text-white leading-[1.2] mb-5">
                    Satu alur kerja terstruktur dari pengajuan penempatan hingga penilaian akhir.
                </h1>
                <p class="text-[15px] text-[#9CA3AF] leading-relaxed">
                    Membantu koordinator program studi, dosen pembimbing, pembimbing perusahaan, dan mahasiswa memantau logbook harian, kuota mitra industri, serta progres pencapaian PKL secara akurat.
                </p>
            </div>
        </div>

        <div class="border-t border-[#1F2D29] pt-8 grid grid-cols-3 gap-6 max-w-xl">
            <div>
                <div class="text-xs font-medium text-[#9CA3AF] mb-1">Pendaftaran</div>
                <div class="text-sm font-medium text-white">Verifikasi & Kuota Otomatis</div>
            </div>
            <div>
                <div class="text-xs font-medium text-[#9CA3AF] mb-1">Monitoring</div>
                <div class="text-sm font-medium text-white">Deteksi Keterlambatan Logbook</div>
            </div>
            <div>
                <div class="text-xs font-medium text-[#9CA3AF] mb-1">Penilaian</div>
                <div class="text-sm font-medium text-white">50% Kampus &bull; 50% Industri</div>
            </div>
        </div>
    </div>

    {{-- Right Login Form Panel --}}
    <div class="lg:col-span-5 flex items-center justify-center p-6 sm:p-10 lg:p-14 bg-[#F6F5F0]">
        <div class="w-full max-w-md">
            <div class="lg:hidden flex items-center gap-3 mb-8">
                <div class="w-8 h-8 rounded bg-[#0F5C4D] flex items-center justify-center text-white font-semibold text-sm">PK</div>
                <div>
                    <div class="text-sm font-semibold text-[#111827]">PKL Management System</div>
                    <div class="text-[11px] text-[#6B7280]">Portal Akademik</div>
                </div>
            </div>

            <div class="mb-7">
                <h2 class="text-2xl font-semibold tracking-tight text-[#111827]">Masuk ke Portal PKL</h2>
                <p class="mt-1.5 text-sm text-[#4B5563]">
                    Gunakan akun kampus atau pembimbing perusahaan yang terdaftar.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-5 px-4 py-3 rounded border border-[#BBF7D0] bg-[#F0FDF4] text-sm text-[#166534]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 px-4 py-3 rounded border border-[#FECACA] bg-[#FEF2F2] text-sm text-[#991B1B]">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white border border-[#E4E1D8] rounded-md p-6 sm:p-7">
                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@pkl.ac.id"
                            class="w-full px-3.5 py-2.5 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:bg-white focus:border-[#0F5C4D] focus:ring-2 focus:ring-[#0F5C4D]/15 transition-colors"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#374151] mb-1.5">
                            Kata Sandi
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full px-3.5 py-2.5 text-sm bg-[#FAF9F6] border border-[#D7D3C8] rounded focus:outline-none focus:bg-white focus:border-[#0F5C4D] focus:ring-2 focus:ring-[#0F5C4D]/15 transition-colors"
                        >
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label for="remember" class="inline-flex items-center gap-2 text-sm text-[#4B5563] cursor-pointer">
                            <input id="remember" type="checkbox" name="remember" class="w-4 h-4 rounded border-[#D7D3C8] text-[#0F5C4D] focus:ring-[#0F5C4D]">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 px-4 bg-[#0F5C4D] hover:bg-[#0B463A] text-white text-sm font-medium rounded transition-colors cursor-pointer"
                    >
                        Masuk ke Sistem
                    </button>
                </form>
            </div>

            {{-- Compact Demo Reference for Local Evaluation --}}
            <div class="mt-6 bg-white/80 border border-[#E4E1D8] rounded-md p-4">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280] mb-2">
                    Akun Demo (Kata sandi: <span class="font-mono text-[#111827]">password</span>)
                </div>
                <div class="space-y-1.5 text-xs text-[#374151] font-mono">
                    <div class="flex justify-between gap-2"><span>Admin</span><span>admin@pkl.ac.id</span></div>
                    <div class="flex justify-between gap-2"><span>Mahasiswa</span><span>mahasiswa1@pkl.ac.id</span></div>
                    <div class="flex justify-between gap-2"><span>Dosen Pembimbing</span><span>dosen1@pkl.ac.id</span></div>
                    <div class="flex justify-between gap-2"><span>Mentor Perusahaan</span><span>mentor.nusantara@pkl.ac.id</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
