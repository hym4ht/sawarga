<div class="overflow-x-auto w-full">
<table border="0" cellpadding="4" cellspacing="0" style="font-family: Arial, sans-serif; font-size: 11px;">
    {{-- HEADER LAPORAN --}}
    <tr>
        <td colspan="10" style="text-align:center; font-size:14px; font-weight:bold; color:#0B132B; padding-bottom:2px;">LAPORAN DATA PENDUDUK</td>
    </tr>
    <tr>
        <td colspan="10" style="text-align:center; font-size:12px; font-weight:bold; color:#0B132B;">{{ $namaDesa }} - {{ $namaKecamatan }}</td>
    </tr>
    <tr>
        <td colspan="10" style="text-align:center; font-size:11px; color:#475569; padding-bottom:4px;">Filter: {{ $labelFilter }}</td>
    </tr>
    <tr>
        <td colspan="10" style="text-align:center; font-size:10px; color:#94A3B8; border-bottom:2px solid #0B132B; padding-bottom:6px;">
            Dicetak pada: {{ $tanggalLaporan }} | Total Data: {{ $totalData }} Orang
        </td>
    </tr>
    <tr><td colspan="10"></td></tr>

    {{-- HEADER KOLOM --}}
    <tr style="background-color:#0B132B; color:#ffffff; font-weight:bold; text-align:center; font-size:10px;">
        <th style="padding:8px 6px; border:1px solid #000000;">NO</th>
        <th style="padding:8px 6px; border:1px solid #000000;">NIK</th>
        <th style="padding:8px 6px; border:1px solid #000000;">NOMOR KK</th>
        <th style="padding:8px 6px; border:1px solid #000000;">NAMA LENGKAP</th>
        <th style="padding:8px 6px; border:1px solid #000000;">JK</th>
        <th style="padding:8px 6px; border:1px solid #000000;">TEMPAT DAN TGL LAHIR</th>
        <th style="padding:8px 6px; border:1px solid #000000;">ALAMAT</th>
        <th style="padding:8px 6px; border:1px solid #000000;">RT/RW</th>
        <th style="padding:8px 6px; border:1px solid #000000;">PEKERJAAN</th>
        <th style="padding:8px 6px; border:1px solid #000000;">STATUS</th>
    </tr>

    {{-- ISI DATA --}}
    @php $no = 1; @endphp
    @forelse ($penduduks as $p)
        @php
            $statusColor = match($p->status) {
                'aktif'   => 'color:#065F46; background:#D1FAE5;',
                default   => 'color:#92400E; background:#FEF3C7;',
            };
            $rowBg = ($no % 2 === 0) ? "background-color:#F8FAFC;" : "background-color:#FFFFFF;";
        @endphp
        <tr style="{{ $rowBg }} font-size:10px;">
            <td style="text-align:center; border:1px solid #000000; padding:5px;">{{ $no++ }}</td>
            <td style="border:1px solid #000000; padding:5px; font-size:9px; mso-number-format:'\@';">@if($p->nik)&nbsp;@endif{{ $p->nik ?? '-' }}</td>
            <td style="border:1px solid #000000; padding:5px; font-size:9px; mso-number-format:'\@';">@if($p->no_kk)&nbsp;@endif{{ $p->no_kk ?? '-' }}</td>
            <td style="border:1px solid #000000; padding:5px; font-weight:bold;">{{ strtoupper($p->nama ?? '-') }}</td>
            <td style="text-align:center; border:1px solid #000000; padding:5px;">{{ $p->jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}</td>
            <td style="border:1px solid #000000; padding:5px;">{{ $p->tempat_lahir ?? '-' }}, {{ $p->tanggal_lahir?->format('d/m/Y') ?? '-' }}</td>
            <td style="border:1px solid #000000; padding:5px;">{{ $p->alamat ?? '-' }}</td>
            <td style="text-align:center; border:1px solid #000000; padding:5px;">{{ str_pad($p->rt, 3, '0', STR_PAD_LEFT) }}/{{ str_pad($p->rw, 2, '0', STR_PAD_LEFT) }}</td>
            <td style="border:1px solid #000000; padding:5px;">{{ $p->pekerjaan ?? '-' }}</td>
            <td style="text-align:center; border:1px solid #000000; padding:5px; {{ $statusColor }} font-weight:bold;">{{ strtoupper($p->status ?? '-') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="10" style="text-align:center; padding:16px; color:#94A3B8; font-style:italic; border:1px solid #000000;">Tidak ada data penduduk untuk filter ini.</td>
        </tr>
    @endforelse

    {{-- SPASI --}}
    <tr><td colspan="10"></td></tr>
    <tr><td colspan="10"></td></tr>

    {{-- TANDA TANGAN --}}
    <tr><td colspan="10"></td></tr>
    <tr>
        <td colspan="7"></td>
        <td colspan="3" style="text-align: center;">{{ $namaDesa }}, {{ $tanggalLaporan }}</td>
    </tr>
    <tr>
        <td colspan="7"></td>
        <td colspan="3" style="text-align: center;">Kepala Desa,</td>
    </tr>
    <tr>
        <td colspan="10" style="height: 60px;"></td>
    </tr>
    <tr>
        <td colspan="7"></td>
        <td colspan="3" style="text-align: center; font-weight: bold; text-decoration: underline;">{{ $kepalaDesaNama }}</td>
    </tr>
    @if($kepalaDesaNip)
    <tr>
        <td colspan="7"></td>
        <td colspan="3" style="text-align: center;">NIP. {{ $kepalaDesaNip }}</td>
    </tr>
    @endif
</table>
</div>
