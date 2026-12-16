
@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin')

@section('content')
<div class="space-y-6">

    {{-- Welcome --}}
    <div class="rounded-xl bg-[#111917] p-6 text-white">
        <p class="text-sm text-emerald-300">Sistem Informasi PKL</p>
        <h2 class="mt-2 text-2xl font-bold">Dashboard Administrator</h2>
        <p class="mt-2 text-sm text-gray-300">
            Selamat datang, {{ auth()->user()->name }}.
            Pantau aktivitas Praktik Kerja Lapangan melalui halaman ini.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Total Mahasiswa</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">
                {{ $stats['total_students'] ?? 0 }}
            </h3>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Total Pembimbing</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">
                {{ $stats['total_mentors'] ?? 0 }}
            </h3>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Total Perusahaan</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">
                {{ $stats['total_companies'] ?? 0 }}
            </h3>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Total Pendaftaran PKL</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">
                {{ $stats['reg_total'] ?? 0 }}
            </h3>
        </div>

    </div>

    {{-- Informasi --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <h3 class="text-lg font-semibold text-gray-800">
                Informasi PKL
            </h3>

            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between border-b border-gray-100 pb-3">
                    <span class="text-gray-500">Logbook</span>
                    <span class="font-semibold text-gray-800">
                        {{ $stats['logbook_total'] ?? 0 }}
                    </span>
                </div>

                <div class="flex justify-between border-b border-gray-100 pb-3">
                    <span class="text-gray-500">Pendaftaran menunggu</span>
                    <span class="font-semibold text-amber-600">
                        {{ $stats['reg_pending'] ?? 0 }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Evaluasi selesai</span>
                    <span class="font-semibold text-emerald-700">
                        {{ $stats['completed_evaluations'] ?? 0 }}
                    </span>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <h3 class="text-lg font-semibold text-gray-800">
                Monitoring PKL
            </h3>

            <p class="mt-3 text-sm leading-6 text-gray-500">
                Gunakan fitur monitoring untuk melihat perkembangan
                mahasiswa, memeriksa aktivitas logbook, dan mengetahui
                mahasiswa yang membutuhkan perhatian pembimbing.
            </p>

            <a href="{{ route('admin.monitoring.index') }}"
               class="mt-5 inline-flex rounded-lg bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800">
                Buka Monitoring PKL
            </a>
        </div>

    </div>

    {{-- Pendaftaran Terbaru --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="border-b border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-800">
                Pendaftaran PKL Terbaru
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Daftar pendaftaran mahasiswa yang terbaru.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Mahasiswa</th>
                        <th class="px-5 py-3 font-semibold">Perusahaan</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse(($recentRegistrations ?? collect()) as $registration)
                        <tr>
                            <td class="px-5 py-4 text-gray-800">
                                {{ $registration->student->user->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $registration->company->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                    {{ ucfirst($registration->status ?? 'Belum ada status') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-gray-500">
                                Belum ada data pendaftaran PKL.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
