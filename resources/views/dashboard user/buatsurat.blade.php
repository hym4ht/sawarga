<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Surat - SAWARGA</title>
    <!-- Fonts and Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard/buatsurat.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <!-- Dashboard Navbar -->
    @include('dashboard user.component user.navbaruser')

    <!-- Main Content -->
    <main class="dash-main container">

        <div class="mb-5">
            <a href="{{ url('/user/surat') }}"
               class="inline-flex items-center gap-2 text-slate-500 hover:text-[#120A45] text-sm font-semibold transition-colors duration-200">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                Kembali ke Surat Saya
            </a>
        </div>

        <div class="page-header">
            <div class="header-text-part">
                <span class="badge-layanan">LAYANAN PUBLIK</span>
                <h1>Pengajuan Surat <br>Digital <span>Efisien.</span></h1>
            </div>
            <div class="header-desc">
                Selesaikan permohonan administrasi desa Anda dalam hitungan menit. Transparansi proses dari pengajuan
                hingga pengambilan.
            </div>
        </div>

        <form action="{{ route('user.surat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="create-surat-grid">

                <!-- Sidebar Stepper -->
                <div class="step-sidebar">
                    <ul class="step-list flex flex-col md:flex-row flex-wrap gap-4 w-full">
                        <li class="step-item active" id="step-1" data-target="card-1">
                            <div class="step-circle">1</div>
                            <span class="step-text">Jenis Surat</span>
                        </li>
                        <li class="step-item" id="step-2" data-target="card-2">
                            <div class="step-circle">2</div>
                            <span class="step-text">Data Diri</span>
                        </li>
                        <li class="step-item" id="step-3" data-target="card-3">
                            <div class="step-circle">3</div>
                            <span class="step-text">Detail Keperluan</span>
                        </li>
                        <li class="step-item" id="step-4" data-target="card-4">
                            <div class="step-circle">4</div>
                            <span class="step-text">Persyaratan</span>
                        </li>
                    </ul>
                </div>

                <!-- Form Content -->
                <div class="form-content">

                    <!-- Card 1 -->
                    <div class="form-card" id="card-1">
                        <div class="card-title-row">
                            <h3 class="card-title">1. Pilih Jenis Surat</h3>
                        </div>

                        <label class="form-label">PILIH KATEGORI SURAT</label>
                        <select class="custom-select" name="jenis_surat_id" id="jenis_surat" required
                            onchange="updateFormFields()">
                            <option value="">-- Pilih Jenis Surat --</option>
                            @foreach($jenisSurats as $js)
                                <option value="{{ $js->id }}" {{ request('jenis') == $js->id ? 'selected' : '' }}>
                                    {{ $js->nama_surat }} ({{ $js->kode_surat }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Card 2 -->
                    <div class="form-card" id="card-2">
                        <div class="card-title-row">
                            <h3 class="card-title">2. Data Diri (Terisi Otomatis)</h3>
                        </div>

                        @php
                            $penduduk = Auth::user()->penduduk;
                        @endphp

                        @if(!$penduduk)
                            <div
                                style="padding:.75rem 1rem;background:#fef9c3;border-left:4px solid #eab308;border-radius:8px;color:#92400e;font-size:13px;margin-bottom:1rem;">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                Data kependudukan belum terhubung. Hubungi admin desa atau lengkapi profil Anda.
                            </div>
                        @endif

                        <div class="data-grid grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 w-full">
                            <div class="data-item">
                                <span class="data-label">NAMA LENGKAP</span>
                                <span class="data-value">{{ strtoupper($penduduk->nama ?? Auth::user()->name) }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">NIK</span>
                                <span class="data-value">{{ $penduduk->nik ?? '-' }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">NO. KARTU KELUARGA</span>
                                <span class="data-value">{{ $penduduk->no_kk ?? '-' }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">TEMPAT, TGL LAHIR</span>
                                <span class="data-value">
                                    @if($penduduk)
                                        {{ strtoupper($penduduk->tempat_lahir) }},
                                        {{ $penduduk->tanggal_lahir ? \Carbon\Carbon::parse($penduduk->tanggal_lahir)->format('d M Y') : '-' }}
                                    @else -
                                    @endif
                                </span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">JENIS KELAMIN</span>
                                <span class="data-value">{{ strtoupper($penduduk->jenis_kelamin ?? '-') }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">ALAMAT</span>
                                <span class="data-value">{{ strtoupper($penduduk->alamat ?? '-') }}, RT
                                    {{ $penduduk->rt ?? '' }}/RW {{ $penduduk->rw ?? '' }}</span>
                            </div>
                        </div>

                        {{-- Hidden fields untuk dikirim ke server --}}
                        @if($penduduk)
                            <input type="hidden" name="penduduk_id" value="{{ $penduduk->id }}">
                        @endif
                    </div>

                    <!-- Card 3 -->
                    <div class="form-card" id="card-3">
                        <div class="card-title-row">
                            <h3 class="card-title">3. Detail Keperluan</h3>
                        </div>

                        <label class="form-label">Tujuan Penggunaan Surat</label>
                        <textarea name="keperluan" class="custom-textarea"
                            placeholder="Contoh: Digunakan sebagai syarat pengajuan modal usaha di Bank BRI Cabang Cileunyi..."
                            required></textarea>

                        <div class="alert-info">
                            <i class="fa-solid fa-circle-info"></i>
                            <p>Pastikan alasan yang Anda tuliskan jelas dan sesuai dengan kebutuhan administrasi yang
                                diminta.</p>
                        </div>
                    </div>

                    <!-- Parameter Custom Section (Dynamic) -->
                    <div class="form-card" id="customParamSection" style="display:none;">
                        <div class="card-title-row">
                            <h3 class="card-title">Persyaratan Khusus Layanan Ini
                            </h3>
                        </div>
                        <div id="customParamContainer"></div>
                    </div>

                    <!-- Card 4 -->
                    <div class="form-card" id="card-4" style="display:none;">
                        <div class="card-title-row">
                            <h3 class="card-title">4. Dokumen Persyaratan</h3>
                        </div>

                        <div class="upload-grid" id="uploadContainer">
                            <!-- Injected via JS -->
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="form-actions-area">
                        <button type="submit" class="btn-solid" {{ !$penduduk ? 'disabled title="Harap lengkapi profil"' : '' }}>Kirim Pengajuan</button>
                    </div>

                </div>
            </div>
        </form>

    </main>

    <script>
        const jenisSuratsData = @json($jenisSurats);

        function updateFormFields() {
            const select = document.getElementById('jenis_surat');
            const selectedId = select.value;

            const customParamSection = document.getElementById('customParamSection');
            const customParamContainer = document.getElementById('customParamContainer');
            const dokumenWajibSection = document.getElementById('card-4');
            const uploadContainer = document.getElementById('uploadContainer');

            customParamContainer.innerHTML = '';
            uploadContainer.innerHTML = '';

            if (!selectedId) {
                customParamSection.style.display = 'none';
                dokumenWajibSection.style.display = 'none';
                return;
            }

            const js = jenisSuratsData.find(item => item.id == selectedId);

            // Render Custom Params
            if (js && js.parameter_custom && js.parameter_custom.length > 0) {
                customParamSection.style.display = 'block';
                js.parameter_custom.forEach(param => {
                    const isRequired = param.wajib ? 'required' : '';
                    const reqStar = param.wajib ? '<span class="text-red">*</span>' : '';

                    let inputHtml = '';
                    if (param.tipe === 'textarea') {
                        inputHtml = `<textarea name="${param.key}" class="custom-textarea" placeholder="Isi ${param.label}" ${isRequired}></textarea>`;
                    } else if (param.tipe === 'number') {
                        inputHtml = `<input type="number" name="${param.key}" class="custom-field-input" placeholder="Masukkan angka" ${isRequired}>`;
                    } else if (param.tipe === 'date') {
                        inputHtml = `<input type="date" name="${param.key}" class="custom-field-input" ${isRequired}>`;
                    } else {
                        inputHtml = `<input type="text" name="${param.key}" class="custom-field-input" placeholder="Isi ${param.label}" ${isRequired}>`;
                    }

                    customParamContainer.innerHTML += `
                    <div style="margin-bottom: 1rem;">
                        <label class="form-label">${param.label} ${reqStar}</label>
                        ${inputHtml}
                    </div>
                `;
                });
            } else {
                customParamSection.style.display = 'none';
            }

            // Render Dokumen Wajib
            if (js && js.dokumen_wajib && js.dokumen_wajib.length > 0) {
                dokumenWajibSection.style.display = 'block';
                js.dokumen_wajib.forEach(dok => {
                    const dokKey = 'dokumen_' + dok.toLowerCase().replace(/ /g, '_');
                    uploadContainer.innerHTML += `
                    <div class="target-box">
                        <label class="form-label">Upload ${dok}</label>
                        <div class="upload-box" style="position:relative;">
                            <input type="file" name="${dokKey}" required style="position:absolute; top:0;left:0;width:100%;height:100%;opacity:0;cursor:pointer;" onchange="this.nextElementSibling.nextElementSibling.innerText = this.files[0].name; if(typeof refreshBadges === 'function') refreshBadges();">
                            <div class="upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <span class="upload-title">Klik atau seret file</span>
                        </div>
                    </div>
                `;
                });
            } else {
                dokumenWajibSection.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateFormFields(); // Trigger on load in case a specific ?jenis= id is selected

            // ── Stepper: highlight step sesuai card yang terlihat di viewport ──
            const stepItems = document.querySelectorAll('.step-item');
            const cardIds = ['card-1', 'card-2', 'card-3', 'card-4'];

            /**
             * Cek apakah sebuah step sudah benar-benar terisi/valid
             * agar centang (done) hanya muncul jika memang sudah diisi.
             */
            function isStepDone(index) {
                if (index === 0) {
                    // Step 1: Jenis Surat — wajib dipilih
                    const jenisSelect = document.getElementById('jenis_surat');
                    return jenisSelect && jenisSelect.value !== '';
                }
                if (index === 1) {
                    // Step 2: Data Diri — terisi otomatis, tapi step 1 harus done dulu
                    const jenisSelect = document.getElementById('jenis_surat');
                    return jenisSelect && jenisSelect.value !== '';
                }
                if (index === 2) {
                    // Step 3: Detail Keperluan — textarea keperluan harus diisi
                    const jenisSelect = document.getElementById('jenis_surat');
                    if (!jenisSelect || jenisSelect.value === '') return false;
                    const keperluan = document.querySelector('textarea[name="keperluan"]');
                    return keperluan && keperluan.value.trim() !== '';
                }
                if (index === 3) {
                    // Step 4: Persyaratan — semua file input required harus terisi
                    const jenisSelect = document.getElementById('jenis_surat');
                    if (!jenisSelect || jenisSelect.value === '') return false;
                    const card4 = document.getElementById('card-4');
                    if (!card4 || card4.style.display === 'none') return false;
                    const fileInputs = card4.querySelectorAll('input[type="file"][required]');
                    if (fileInputs.length === 0) return false; // tidak ada persyaratan file
                    let allFilled = true;
                    fileInputs.forEach(input => {
                        if (!input.files || input.files.length === 0) allFilled = false;
                    });
                    return allFilled;
                }
                return false;
            }

            function setActiveStep(index) {
                stepItems.forEach((el, i) => {
                    const done = isStepDone(i);
                    if (done) {
                        // Jika step sudah selesai, selalu tampilkan done (centang) — termasuk step yang sedang aktif
                        el.classList.add('done');
                        el.classList.remove('active');
                    } else if (i === index) {
                        // Step yang sedang scroll — aktif (tapi belum done)
                        el.classList.add('active');
                        el.classList.remove('done');
                    } else {
                        el.classList.remove('active', 'done');
                    }
                });
            }

            // Gunakan Intersection Observer agar stepper mengikuti scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const idx = cardIds.indexOf(entry.target.id);
                        if (idx !== -1) setActiveStep(idx);
                    }
                });
            }, { threshold: 0.4 });

            cardIds.forEach(id => {
                const el = document.getElementById(id);
                if (el && el.style.display !== 'none') observer.observe(el);
            });

            // Juga update badge saat pilihan jenis surat berubah
            const jenisSelect = document.getElementById('jenis_surat');
            if (jenisSelect) {
                jenisSelect.addEventListener('change', () => {
                    // Re-evaluate semua step berdasarkan scroll position saat ini
                    const visibleCards = cardIds.map(id => document.getElementById(id))
                        .filter(el => el && el.style.display !== 'none');
                    // Temukan card pertama yang sedang visible
                    let activeIdx = 0;
                    visibleCards.forEach(el => {
                        const rect = el.getBoundingClientRect();
                        if (rect.top <= window.innerHeight * 0.6) {
                            activeIdx = cardIds.indexOf(el.id);
                        }
                    });
                    setActiveStep(activeIdx);
                });
            }

            // Klik step → scroll ke card terkait
            stepItems.forEach((el, i) => {
                el.style.cursor = 'pointer';
                el.addEventListener('click', () => {
                    const target = document.getElementById(cardIds[i]);
                    if (target && target.style.display !== 'none') {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            // Re-observe card-4 setelah muncul (karena awalnya hidden)
            const origUpdate = window.updateFormFields;
            window.updateFormFields = function () {
                origUpdate();
                setTimeout(() => {
                    cardIds.forEach(id => {
                        const el = document.getElementById(id);
                        if (el && el.style.display !== 'none') observer.observe(el);
                        else if (el) observer.unobserve(el);
                    });

                    // Tambahkan listener pada file inputs di card-4 agar badge realtime
                    const card4 = document.getElementById('card-4');
                    if (card4) {
                        card4.querySelectorAll('input[type="file"]').forEach(input => {
                            input.removeEventListener('change', refreshBadges);
                            input.addEventListener('change', refreshBadges);
                        });
                    }

                    // Langsung trigger refresh badge setelah update
                    refreshBadges();
                }, 150);
            };

            // Listener textarea keperluan — realtime badge update
            const keperluanTA = document.querySelector('textarea[name="keperluan"]');
            if (keperluanTA) {
                keperluanTA.addEventListener('input', refreshBadges);
            }

            /** Helper: re-evaluate badges berdasarkan posisi scroll saat ini */
            function refreshBadges() {
                const visibleCards = cardIds.map(id => document.getElementById(id))
                    .filter(el => el && el.style.display !== 'none');
                let activeIdx = 0;
                visibleCards.forEach(el => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top <= window.innerHeight * 0.6) {
                        activeIdx = cardIds.indexOf(el.id);
                    }
                });
                setActiveStep(activeIdx);
            }
        });


    </script>

</body>

</html>