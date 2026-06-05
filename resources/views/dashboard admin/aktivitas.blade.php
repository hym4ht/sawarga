@extends('dashboard admin.layouts.admin')

@section('title', 'Log Aktivitas')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/aktivitas.css') }}">
@endsection

@section('content')
<div class="page-header">
    <div class="header-text">
        <h2>Log Aktivitas</h2>
        <p>Jejak audit pemantauan kinerja staf administrasi desa.</p>
    </div>
    <div class="header-action">
        <button class="btn-ekspor">
            <i class="fa-solid fa-download"></i> Ekspor
        </button>
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <div class="overflow-x-auto w-full">
<table class="aktivitas-table min-w-[900px] w-full">
            <thead>
                <tr>
                    <th width="15%">WAKTU</th>
                    <th width="25%">NAMA ADMIN</th>
                    <th width="20%">AKSI</th>
                    <th width="40%">KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="log-date">12 Okt 2023</div>
                        <div class="log-time">14:30 WIB</div>
                    </td>
                    <td>
                        <div class="admin-profile">
                            <div class="avatar bg-blue">RH</div>
                            <span class="admin-name">Rina Hastuti</span>
                        </div>
                    </td>
                    <td>
                        <span class="action-badge badge-blue">
                            <i class="fa-solid fa-check-double"></i> Menyetujui Surat
                        </span>
                    </td>
                    <td class="log-desc">
                        "Menyetujui Surat Domisili atas nama Budi Santoso (RT 02/RW 04)"
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="log-date">12 Okt 2023</div>
                        <div class="log-time">11:15 WIB</div>
                    </td>
                    <td>
                        <div class="admin-profile">
                            <div class="avatar bg-gray">AH</div>
                            <span class="admin-name">Ahmad Hidayat</span>
                        </div>
                    </td>
                    <td>
                        <span class="action-badge badge-purple">
                            <i class="fa-solid fa-user-plus"></i> Menambah Warga
                        </span>
                    </td>
                    <td class="log-desc">
                        "Mendaftarkan data warga baru a.n. Siti Aminah ke dalam sistem kependudukan"
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="log-date">11 Okt 2023</div>
                        <div class="log-time">16:45 WIB</div>
                    </td>
                    <td>
                        <div class="admin-profile">
                            <div class="avatar bg-red">SA</div>
                            <span class="admin-name">Siti Aisyah</span>
                        </div>
                    </td>
                    <td>
                        <span class="action-badge badge-red">
                            <i class="fa-solid fa-user-minus"></i> Menghapus Admin
                        </span>
                    </td>
                    <td class="log-desc">
                        "Menghapus akun staf magang (ID: ADM-092) karena masa tugas selesai"
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="log-date">11 Okt 2023</div>
                        <div class="log-time">09:20 WIB</div>
                    </td>
                    <td>
                        <div class="admin-profile">
                            <div class="avatar bg-blue">RH</div>
                            <span class="admin-name">Rina Hastuti</span>
                        </div>
                    </td>
                    <td>
                        <span class="action-badge badge-gray">
                            <i class="fa-solid fa-right-to-bracket"></i> Login Sistem
                        </span>
                    </td>
                    <td class="log-desc">
                        "Autentikasi berhasil dari IP 192.168.1.45 (Perangkat Kantor Desa)"
                    </td>
                </tr>
            </tbody>
        </table>
</div>
    </div>

    <div class="pagination-wrapper flex flex-wrap justify-center gap-1 mt-3 md:mt-0">
        <span class="pagination-info flex flex-wrap justify-center gap-1 mt-3 md:mt-0">Menampilkan 1-4 dari 128 log</span>
        <div class="pagination-controls flex flex-wrap justify-center gap-1 mt-3 md:mt-0">
            <button class="page-nav disabled"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="page-num active">1</button>
            <button class="page-num">2</button>
            <button class="page-num">3</button>
            <span class="page-dots">...</span>
            <button class="page-num">32</button>
            <button class="page-nav"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>
</div>
@endsection
