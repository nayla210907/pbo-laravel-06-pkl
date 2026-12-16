
@extends('layouts.app')

@section('title', 'Mahasiswa Bimbingan')
@section('header', 'Daftar Mahasiswa Bimbingan')

@section('content')
<div class="space-y-6">

    <div>
        <h2 class="text-lg font-bold text-gray-900">Mahasiswa Bimbingan</h2>
        <p class="mt-1 text-sm text-gray-500">
            Pantau aktivitas dan perkembangan mahasiswa PKL.
        </p>
    </div>

    <form method="GET" action="{{ route('pembimbing.students.index') }}"
          class="rounded-xl border border-gray-200 bg-white p-5">

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div class="lg:col-span-2">
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Cari Mahasiswa
                </label>

                <input
                    type="text"
                    name="q"
                    value="{{ $search ?? '' }}"
                    placeholder="Nama atau NIM mahasiswa"
                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Status PKL
                </label>

                <select
                    name="status"
                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm"
                >
                    <option value="">Semua Status</option>
                    <option value="approved" {{ ($status ?? '') === 'approved' ? 'selected' : '' }}>
                        PKL Aktif
                    </option>
                    <option value="completed" {{ ($status ?? '') === 'completed' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="rounded-lg bg-emerald-800 px-4 py-2 text-sm font-semibold text-white"
                >
                    Filter
                </button>

                <a
                    href="{{ route('pembimbing.students.index') }}"
                    class="rounded-lg bg-gray-100 px-4 py-2 text-sm text-gray-700"
                >
                    Reset
                </a>
            </div>

        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="border-b border-gray-200 p-5">
            <h3 class="font-bold text-gray-900">
                Data Mahasiswa Bimbingan
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Daftar mahasiswa yang menjadi tanggung jawab pembimbing.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Mahasiswa</th>
                        <th class="px-5 py-4">Perusahaan dan Judul</th>
                        <th class="px-5 py-4">Progres Logbook</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($registrations as $reg)

                        @php
                            $m = $monitoringMap[$reg->id] ?? [];
                            $percentage = min(100, max(0, (float) ($m['approved_percentage'] ?? 0)));
                            $approved = $m['approved_count'] ?? 0;
                            $target = $m['target_logbook_count'] ?? 0;
                        @endphp

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $reg->student->user->name ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $reg->student->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $reg->company->name ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $reg->title ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <div class="mb-2 flex justify-between gap-2">
                                    <span class="font-semibold text-gray-800">
                                        {{ $percentage }}%
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        {{ $approved }}/{{ $target }}
                                    </span>
                                </div>

                                <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100">
                                    <div
                                        class="h-2 rounded-full bg-emerald-700"
                                        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100">
    <div
        class="h-2 rounded-full bg-emerald-700"
        style="width: 0%;"
    ></div>
</div>
                                    ></div>
                                </div>

                                @if (!empty($m['has_logbook_warning']))
                                    <p class="mt-2 text-xs text-amber-700">
                                        {{ $m['warning_message'] ?? 'Perlu perhatian pembimbing.' }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <x-status-badge :status="$reg->status" />
                            </td>

                            <td class="px-5 py-4 text-right">
                                <div class="flex justify-end gap-3">

                                    <a
                                        href="{{ route('pembimbing.students.show', $reg) }}"
                                        class="font-semibold text-emerald-800 hover:underline"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('pembimbing.evaluations.edit', $reg) }}"
                                        class="rounded-lg bg-emerald-50 px-3 py-2 font-semibold text-emerald-800"
                                    >
                                        Nilai
                                    </a>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <p class="font-semibold text-gray-700">
                                    Belum Ada Mahasiswa
                                </p>
                                <p class="mt-1 text-sm text-gray-500">
                                    Belum ada mahasiswa bimbingan yang ditemukan.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if ($registrations->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $registrations->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
