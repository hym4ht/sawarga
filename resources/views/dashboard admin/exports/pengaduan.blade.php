<div class="overflow-x-auto w-full">
<table border="0" cellpadding="4" cellspacing="0" style="font-family: Arial, sans-serif; font-size: 11px;">
    {{-- HEADER LAPORAN --}}
    <tr>
        <td colspan="8" style="text-align:center; font-size:14px; font-weight:bold; color:#0B132B; padding-bottom:2px;">LAPORAN DATA PENGADUAN MASYARAKAT</td>
    </tr>
    <tr>
        <td colspan="8" style="text-align:center; font-size:12px; font-weight:bold; color:#0B132B;">{{ $namaDesa }} - {{ $namaKecamatan }}</td>
    </tr>
    <tr>
        <td colspan="8" style="text-align:center; font-size:11px; color:#475569; padding-bottom:4px;">Periode: {{ $labelPeriode }}</td>
    </tr>
    <tr>
        <td colspan="8" style="text-align:center; font-size:10px; color:#94A3B8; border-bottom:2px solid #0B132B; padding-bottom:6px;">Dicetak pada: {{ $tanggalLaporan }} | Total Data: {{ $totalData }} pengaduan</td>
    </tr>
    <tr><td colspan="8"></td></tr>

    {{-- HEADER KOLOM --}}
    <tr style="background-color:#0B132B; color:#ffffff; font-weight:bold; text-align:center; font-size:10px;">
        <th style="padding:8px 6px; border:1px solid #000000;">NO</th>
        <th style="padding:8px 6px; border:1px solid #000000;">TANGGAL PENGADUAN</th>
        <th style="padding:8px 6px; border:1px solid #000000;">NAMA PELAPOR</th>
        <th style="padding:8px 6px; border:1px solid #000000;">KATEGORI</th>
        <th style="padding:8px 6px; border:1px solid #000000;">SUBJEK</th>
        <th style="padding:8px 6px; border:1px solid #000000;">DESKRIPSI (ISI LAPORAN)</th>
        <th style="padding:8px 6px; border:1px solid #000000;">STATUS</th>
        <th style="padding:8px 6px; border:1px solid #000000;">TGL VERIFIKASI</th>
        <th style="padding:8px 6px; border:1px solid #000000;">ADMIN PEMROSES</th>
    </tr>

    {{-- ISI DATA --}}
    @php $no = 1; @endphp
    @forelse ($pengaduans as $row)
        @php
            $namaAdmin   = $row->admin->username ?? $row->admin->nama_lengkap ?? '-';
            $statusColor = match($row->status) {
                'selesai' => 'color:#065F46; background:#D1FAE5;',
                'ditolak' => 'color:#B91C1C; background:#FEE2E2;',
                'diproses'=> 'color:#1D4ED8; background:#EFF6FF;',
                default   => 'color:#92400E; background:#FEF3C7;', // menunggu
            };
            $rowBg = ($no % 2 === 0) ? "background-color:#F8FAFC;" : "background-color:#FFFFFF;";
        @endphp
        <tr style="{{ $rowBg }} font-size:10px;">
            <td style="text-align:center; border:1px solid #000000; padding:6px 4px;">{{ $no++ }}</td>
            <td style="border:1px solid #000000; padding:6px 4px;">{{ $row->created_at->format('d/m/Y H:i') }}</td>
            <td style="border:1px solid #000000; padding:6px 4px; font-weight:bold;">{{ $row->user->name ?? '-' }}</td>
            <td style="border:1px solid #000000; padding:6px 4px;">{{ $row->kategori->nama ?? '-' }}</td>
            <td style="border:1px solid #000000; padding:6px 4px;">{{ $row->subjek ?? '-' }}</td>
            <td style="border:1px solid #000000; padding:6px 4px;">{{ $row->deskripsi ?? '-' }}</td>
            <td style="text-align:center; border:1px solid #000000; padding:6px 4px; {{ $statusColor }} font-weight:bold;">{{ strtoupper($row->status) }}</td>
            <td style="border:1px solid #000000; padding:6px 4px;">{{ $row->updated_at && $row->status !== 'menunggu' ? $row->updated_at->format('d/m/Y') : '-' }}</td>
            <td style="border:1px solid #000000; padding:6px 4px;">{{ $namaAdmin }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="9" style="text-align:center; padding:16px; color:#94A3B8; font-style:italic; border:1px solid #000000;">Tidak ada data pada periode ini.</td>
        </tr>
    @endforelse

    {{-- BARIS KOSONG --}}
    <tr><td colspan="9"></td></tr>
    <tr><td colspan="9"></td></tr>

    {{-- BLOK TANDA TANGAN --}}
    <tr><td colspan="9"></td></tr>
    <tr>
        <td colspan="6"></td>
        <td colspan="3" style="text-align: center;">{{ $namaDesa }}, {{ $tanggalLaporan }}</td>
    </tr>
    <tr>
        <td colspan="6"></td>
        <td colspan="3" style="text-align: center;">Kepala Desa,</td>
    </tr>
    <tr>
        <td colspan="9" style="height: 60px;"></td>
    </tr>
    <tr>
        <td colspan="6"></td>
        <td colspan="3" style="text-align: center; font-weight: bold; text-decoration: underline;">{{ $kepalaDesaNama }}</td>
    </tr>
    @if($kepalaDesaNip)
    <tr>
        <td colspan="6"></td>
        <td colspan="3" style="text-align: center;">NIP. {{ $kepalaDesaNip }}</td>
    </tr>
    @endif
</table>
</div>
