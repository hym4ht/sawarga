@extends('dashboard admin.layouts.admin')

@php $activeMenu = isset($penduduk) ? 'penduduk' : 'penduduk_tambah'; @endphp

@section('title', isset($penduduk) ? 'Edit Data Penduduk' : 'Form Tambah Penduduk')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard admin/inputpenduduk.css') }}">
@endsection

@section('content')

    <h1 class="page-title">{{ isset($penduduk) ? 'Edit Data Penduduk' : 'Form Tambah Penduduk' }}</h1>

    {{-- Alert error --}}
    @if($errors->any())
    <div style="margin-bottom:1rem;padding:.75rem 1.25rem;background:#fee2e2;border-left:4px solid #ef4444;border-radius:8px;color:#991b1b;font-size:14px;">
        <strong><i class="fa-solid fa-circle-exclamation"></i> Terdapat kesalahan:</strong>
        <ul style="margin:.5rem 0 0 1rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ isset($penduduk) ? route('admin.penduduk.update', $penduduk->id) : route('admin.penduduk.store') }}"
          method="POST">
        @csrf
        @if(isset($penduduk)) @method('PUT') @endif

        {{-- Section 1: Identitas --}}
        <div class="form-section">
            <div class="form-card">
                <h2 class="section-title">Identitas</h2>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">NIK (NOMOR INDUK KEPENDUDUKAN)</label>
                        <input type="text" class="form-input" placeholder="16 digit nomor induk"
                               name="nik" maxlength="16" pattern="\d{16}"
                               value="{{ old('nik', $penduduk->nik ?? '') }}" required>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">NAMA LENGKAP</label>
                        <input type="text" class="form-input" placeholder="Masukkan nama lengkap sesuai KTP"
                               name="nama" value="{{ old('nama', $penduduk->nama ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">TEMPAT LAHIR</label>
                        <input type="text" class="form-input" placeholder="Kota/Kabupaten"
                               name="tempat_lahir" value="{{ old('tempat_lahir', $penduduk->tempat_lahir ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">TANGGAL LAHIR</label>
                        <input type="date" class="form-input" name="tanggal_lahir"
                               value="{{ old('tanggal_lahir', isset($penduduk) ? $penduduk->tanggal_lahir->format('Y-m-d') : '') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">JENIS KELAMIN</label>
                        <select class="form-select" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $penduduk->jenis_kelamin ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $penduduk->jenis_kelamin ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">GOLONGAN DARAH</label>
                        <select class="form-select" name="golongan_darah">
                            @foreach(['A','B','AB','O','Tidak Tahu'] as $gol)
                            <option value="{{ $gol }}"
                                {{ old('golongan_darah', $penduduk->golongan_darah ?? 'Tidak Tahu') === $gol ? 'selected' : '' }}>
                                {{ $gol }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Keluarga & Wilayah --}}
        <div class="form-section">
            <div class="form-card">
                <h2 class="section-title">Keluarga & Wilayah</h2>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="form-label">NOMOR KARTU KELUARGA (KK)</label>
                        <input type="text" class="form-input" placeholder="16 digit nomor KK"
                               name="no_kk" maxlength="16"
                               value="{{ old('no_kk', $penduduk->no_kk ?? '') }}" required>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">STATUS HUBUNGAN KELUARGA</label>
                        <select class="form-select" name="status_keluarga">
                            @foreach([
                                'Kepala Keluarga',
                                'Suami',
                                'Istri',
                                'Anak',
                                'Menantu',
                                'Cucu',
                                'Orang Tua',
                                'Mertua',
                                'Famili Lain',
                                'Lainnya'
                            ] as $sk)
                            <option value="{{ $sk }}"
                                {{ old('status_keluarga', $penduduk->status_keluarga ?? '') === $sk ? 'selected' : '' }}>
                                {{ $sk }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">ALAMAT LENGKAP</label>
                        <textarea class="form-textarea" rows="2"
                                  placeholder="Masukkan alamat lengkap sesuai KTP (Jalan, No Rumah, Dusun/Kampung)"
                                  name="alamat" required>{{ old('alamat', $penduduk->alamat ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">RT</label>
                        <input type="text" class="form-input" placeholder="000"
                               name="rt" value="{{ old('rt', $penduduk->rt ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">RW</label>
                        <input type="text" class="form-input" placeholder="000"
                               name="rw" value="{{ old('rw', $penduduk->rw ?? '') }}" required>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 3: Sosial & Statistik --}}
        <div class="form-section">
            <div class="form-card">
                <h2 class="section-title">Sosial </h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">AGAMA</label>
                        <select class="form-select" name="agama">
                            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $ag)
                            <option value="{{ $ag }}"
                                {{ old('agama', $penduduk->agama ?? 'Islam') === $ag ? 'selected' : '' }}>
                                {{ $ag }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">PENDIDIKAN TERAKHIR</label>
                        <select class="form-select" name="pendidikan">
                            @foreach([
                                'TIDAK / BELUM SEKOLAH',
                                'BELUM TAMAT SD / SEDERAJAT',
                                'TAMAT SD / SEDERAJAT',
                                'SLTP / SEDERAJAT',
                                'SLTA / SEDERAJAT',
                                'DIPLOMA I / II',
                                'AKADEMI / DIPLOMA III / S.MUDA',
                                'DIPLOMA IV / STRATA I',
                                'STRATA II',
                                'STRATA III'
                            ] as $pd)
                            <option value="{{ $pd }}"
                                {{ old('pendidikan', $penduduk->pendidikan ?? '') === $pd ? 'selected' : '' }}>
                                {{ $pd }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">PEKERJAAN UTAMA</label>
                        <input type="text" class="form-input"
                               placeholder="Contoh: Petani, Buruh, PNS, Wiraswasta"
                               name="pekerjaan"
                               value="{{ old('pekerjaan', $penduduk->pekerjaan ?? '') }}" required>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">STATUS PERKAWINAN</label>
                        <div class="radio-group">
                            @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $sp)
                            <label class="radio-item">
                                <input type="radio" name="status_perkawinan" value="{{ $sp }}"
                                       {{ old('status_perkawinan', $penduduk->status_perkawinan ?? 'Belum Kawin') === $sp ? 'checked' : '' }}>
                                <span>{{ $sp }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: Kontak (Opsional) --}}
        <div class="form-section">
            <div class="form-card">
                <h2 class="section-title">Kontak</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">NO HP</label>
                        <input type="text" class="form-input"
                               placeholder="Contoh: 081234567890"
                               name="no_hp"
                               value="{{ old('no_hp', $penduduk->no_hp ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">GMAIL</label>
                        @if(isset($penduduk) && $penduduk->user)
                            <input type="text" class="form-input form-input-readonly"
                                   value="{{ $penduduk->user->email }}" readonly
                                   title="Email diisi otomatis dari akun user yang terdaftar">
                        @else
                            <input type="text" class="form-input form-input-readonly"
                                   value="" readonly
                                   placeholder="Akan terisi otomatis setelah warga registrasi"
                                   title="Email diisi otomatis dari akun user yang terdaftar">
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex flex-col-reverse sm:flex-row justify-start gap-4 pb-10" style="margin-top: 32px;">
            <a href="{{ route('admin.penduduk') }}" class="btn-cancel w-full sm:w-auto text-center">Batal</a>
            <button type="submit" class="btn-save w-full sm:w-auto text-center">
                {{ isset($penduduk) ? 'Perbarui Data' : 'Simpan Data' }}
            </button>
        </div>

    </form>

@endsection
