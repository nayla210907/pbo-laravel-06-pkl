@props(['status'])

@php
    $styles = [
        'approved' => 'bg-[#ECFDF5] text-[#065F46] border-[#A7F3D0]',
        'pending' => 'bg-[#FFFBEB] text-[#92400E] border-[#FDE68A]',
        'rejected' => 'bg-[#FEF2F2] text-[#991B1B] border-[#FECACA]',
        'revision' => 'bg-[#FFF7ED] text-[#9A3412] border-[#FED7AA]',
        'completed' => 'bg-[#EFF6FF] text-[#1E40AF] border-[#BFDBFE]',
        'active' => 'bg-[#ECFDF5] text-[#065F46] border-[#A7F3D0]',
        'inactive' => 'bg-[#F3F4F6] text-[#4B5563] border-[#D1D5DB]',
    ];

    $labels = [
        'approved' => 'Disetujui',
        'pending' => 'Menunggu',
        'rejected' => 'Ditolak',
        'revision' => 'Perlu Revisi',
        'completed' => 'Selesai',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
    ];

    $key = strtolower((string) $status);
@endphp

<span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded border {{ $styles[$key] ?? 'bg-[#F3F4F6] text-[#374151] border-[#D1D5DB]' }}">
    {{ $labels[$key] ?? ucfirst($key) }}
</span>
