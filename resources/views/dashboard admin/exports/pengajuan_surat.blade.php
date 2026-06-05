<div class="overflow-x-auto w-full">
<table border="0" cellpadding="4" cellspacing="0" style="font-family: Arial, sans-serif; font-size: 11px;">
    {{-- HEADER LAPORAN --}}
    <tr>
        <td colspan="8" style="text-align:center; font-size:14px; font-weight:bold; color:#0B132B; padding-bottom:2px;">LAPORAN DATA PENGAJUAN SURAT</td>
    </tr>
    <tr>
        <td colspan="8" style="text-align:center; font-size:12px; font-weight:bold; color:#0B132B;">{{ $namaDesa }} - {{ $namaKecamatan }}</td>
    </tr>
    <tr>
        <td colspan="8" style="text-align:center; font-size:11px; color:#475569; padding-bottom:4px;">Periode: {{ $labelPeriode }}</td>
    </tr>
    <tr>
        <td colspan="8" style="text-align:center; font-size:10px; color:#94A3B8; border-bottom:2px solid #0B132B; padding-bottom:6px;">Dicetak pada: {{ $tanggalLaporan }} | Total Data: {{ $pengajuans->count() }} surat</td>
    </tr>
    <tr><td colspan="8"></td></tr>

    {{-- HEADER KOLOM --}}
    <tr style="background-color:#0B132B; color:#ffffff; font-weight:bold; text-align:center; font-size:10px;">
        <th style="padding:8px 6px; border:1px solid #000000;">NO</th>
        <th style="padding:8px 6px; border:1px solid #000000;">TANGGAL</th>
        <th style="padding:8px 6px; border:1px solid #000000;">NOMOR SURAT</th>
        <th style="padding:8px 6px; border:1px solid #000000;">NAMA WARGA</th>
        <th style="padding:8px 6px; border:1px solid #000000;">NIK</th>
        <th style="padding:8px 6px; border:1px solid #000000;">JENIS SURAT</th>
        <th style="padding:8px 6px; border:1px solid #000000;">STATUS</th>
        <th style="padding:8px 6px; border:1px solid #000000;">ADMIN PEMROSES</th>
    </tr>

    {{-- ISI DATA --}}
    @php $no = 1; @endphp
    @forelse($pengajuans as $row)
        @php
            $namaAdmin = $row->admin->username ?? $row->admin->nama_lengkap ?? '—';
            $statusColor = match($row->status) {
                'Selesai' => 'color:#065F46; background:#D1FAE5;',
                'Ditolak' => 'color:#B91C1C; background:#FEE2E2;',
                default   => 'color:#92400E; background:#FEF3C7;',
            };
            $rowBg = ($no % 2 === 0) ? "background-color:#F8FAFC;" : "background-color:#FFFFFF;";
        @endphp
        <tr style="{{ $rowBg }} font-size:10px;">
            <td style="text-align:center; border:1px solid #000000; padding:5px;">{{ $no++ }}</td>
            <td style="border:1px solid #000000; padding:5px;">{{ $row->created_at->format('d/m/Y H:i') }}</td>
            <td style="border:1px solid #000000; padding:5px;">{{ $row->nomor_surat ?? '—' }}</td>
            <td style="border:1px solid #000000; padding:5px; font-weight:bold;">{{ $row->user->penduduk->nama ?? $row->user->name }}</td>
            <td style="border:1px solid #000000; padding:5px; mso-number-format:'\@';">@if($row->user->penduduk->nik ?? false)&nbsp;@endif{{ $row->user->penduduk->nik ?? '—' }}</td>
            <td style="border:1px solid #000000; padding:5px;">{{ $row->jenisSurat->nama_surat ?? '—' }}</td>
            <td style="text-align:center; border:1px solid #000000; padding:5px; {{ $statusColor }} font-weight:bold;">{{ strtoupper($row->status) }}</td>
            <td style="border:1px solid #000000; padding:5px;">{{ $namaAdmin }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="8" style="text-align:center; padding:16px; color:#94A3B8; font-style:italic; border:1px solid #000000;">Tidak ada data pada periode ini.</td>
        </tr>
    @endforelse

    {{-- BARIS KOSONG --}}
    <tr><td colspan="8"></td></tr>
    <tr><td colspan="8"></td></tr>

    {{-- TANDA TANGAN --}}
    <tr><td colspan="8"></td></tr>
    <tr>
        <td colspan="5"></td>
        <td colspan="3" style="text-align: center;">{{ $namaDesa }}, {{ $tanggalLaporan }}</td>
    </tr>
    <tr>
        <td colspan="5"></td>
        <td colspan="3" style="text-align: center;">Kepala Desa,</td>
    </tr>
    <tr>
        <td colspan="8" style="height: 60px;"></td>
    </tr>
    <tr>
        <td colspan="5"></td>
        <td colspan="3" style="text-align: center; font-weight: bold; text-decoration: underline;">{{ $kepalaDesaNama }}</td>
    </tr>
    @if($kepalaDesaNip)
    <tr>
        <td colspan="5"></td>
        <td colspan="3" style="text-align: center;">NIP. {{ $kepalaDesaNip }}</td>
    </tr>
    @endif
</table>
</div>
