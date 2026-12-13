@extends('layouts.app')

@section('title', $isTrial ? 'Coba Latihan Gratis' : 'Daftar Jadi Siswa')
@section('cta_mode', 'none')

@section('content')
<section class="section" style="padding-top:3.2rem">
    <div class="gcs-container" style="max-width:880px">
        <div class="eyebrow">{{ $isTrial ? 'Coba Gratis' : 'Pendaftaran Anggota' }}</div>
        <h1 class="section-title">{{ $isTrial ? 'Coba Latihan Gratis' : 'Daftar Jadi Siswa' }}<br><span class="hl-box">Golden Combat Sport</span></h1>
        <p class="muted mt-3 mb-4" style="font-size:.92rem">{{ $isTrial ? 'Isi data anak, orang tua/wali, dan jadwal latihan gratis (maksimal 3x pertemuan). Nomor pendaftaran langsung terbit setelah dikirim.' : 'Isi data anak, orang tua/wali, dan paket latihan di bawah ini. Tagihan otomatis terbit dan hanya pembayaran yang perlu diverifikasi admin.' }}</p>

        @if ($errors->any())
            <x-alert type="danger">Ada {{ $errors->count() }} isian yang perlu diperbaiki. Periksa kolom yang ditandai merah.</x-alert>
        @endif
        @if (session('error'))
            <x-alert type="danger">{{ session('error') }}</x-alert>
        @endif

        <div class="form-shell gcs-form">
            <div class="stepper" aria-label="Langkah pendaftaran">
                <div class="s active" data-step-tab><span class="n">1</span><span class="t">Data Anak</span></div>
                <div class="line" data-step-line><i></i></div>
                <div class="s" data-step-tab><span class="n">2</span><span class="t">Data Orang Tua</span></div>
                <div class="line" data-step-line><i></i></div>
                <div class="s" data-step-tab><span class="n">3</span><span class="t">Program</span></div>
            </div>

            <form id="regForm" method="POST" action="{{ route('register.store') }}" novalidate data-registrasi="{{ $registrasi->harga ?? 0 }}">
                @csrf
                <input type="hidden" name="tipe" value="{{ $isTrial ? 'free_trial' : 'reguler' }}">

                {{-- ============ LANGKAH 1: DATA ANAK ============ --}}
                <div class="form-step active">
                    <h2 class="step-title"><span class="n">01</span> Data Anak</h2>
                    <div class="row">
                        <div class="col-12"><x-form-input name="nama_lengkap" label="Nama Lengkap" :required="true" placeholder="Nama lengkap anak" /></div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Jenis Kelamin <span class="req">*</span></label>
                            <div class="opt-grid @error('jenis_kelamin') is-invalid @enderror" style="grid-template-columns:1fr 1fr">
                                @foreach (['Laki-laki', 'Perempuan'] as $jk)
                                    <label class="opt">
                                        <input type="radio" name="jenis_kelamin" value="{{ $jk }}" required @checked(old('jenis_kelamin') === $jk)>
                                        <span class="box"><strong>{{ $jk }}</strong></span>
                                    </label>
                                @endforeach
                            </div>
                            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6"><x-form-input name="tempat_lahir" label="Tempat Lahir" :required="true" placeholder="Kota kelahiran" /></div>
                        <div class="col-md-6">
                            <x-form-input name="tanggal_lahir" type="date" label="Tanggal Lahir" :required="true" :max="date('Y-m-d')" />
                            <div id="agePreview" class="form-text fw-semibold text-dark" style="margin-top:-10px;margin-bottom:10px;display:none"></div>
                        </div>

                        <div class="col-12"><div class="form-label mt-1" style="font-size:.95rem">Alamat Lengkap</div></div>
                        <div class="col-12"><x-form-input name="jalan" label="Nama Jalan" :required="true" placeholder="Nama jalan" /></div>
                        <div class="col-md-4"><x-form-input name="nomor_rumah" label="Nomor Rumah" :required="true" placeholder="No. 12" /></div>
                        <div class="col-6 col-md-4"><x-form-input name="rt" label="RT" :required="true" placeholder="001" maxlength="5" /></div>
                        <div class="col-6 col-md-4"><x-form-input name="rw" label="RW" :required="true" placeholder="002" maxlength="5" /></div>
                        <div class="col-md-6"><x-form-input name="kelurahan" label="Kelurahan/Desa" :required="true" placeholder="Kelurahan/Desa" /></div>
                        <div class="col-md-6"><x-form-input name="kecamatan" label="Kecamatan" :required="true" placeholder="Kecamatan" /></div>
                        <div class="col-md-6"><x-form-input name="kota" label="Kabupaten/Kota" :required="true" placeholder="Kabupaten/Kota" /></div>
                        <div class="col-md-6 mb-3">
                            <label for="provinsi" class="form-label">Provinsi <span class="req">*</span></label>
                            <select name="provinsi" id="provinsi" class="form-select @error('provinsi') is-invalid @enderror" required>
                                <option value="">Pilih provinsi</option>
                                @foreach ($provinsiList as $prov)
                                    <option value="{{ $prov }}" @selected(old('provinsi') === $prov)>{{ $prov }}</option>
                                @endforeach
                            </select>
                            @error('provinsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4"><x-form-input name="kode_pos" label="Kode Pos" :required="true" placeholder="12345" maxlength="5" inputmode="numeric" hint="5 digit angka" /></div>

                        <div class="col-12 mb-2">
                            <label for="riwayat_kesehatan" class="form-label">Riwayat Kesehatan/Alergi <span class="muted fw-normal">(opsional)</span></label>
                            <textarea name="riwayat_kesehatan" id="riwayat_kesehatan" rows="3" class="form-control @error('riwayat_kesehatan') is-invalid @enderror" placeholder="Riwayat kesehatan atau alergi anak">{{ old('riwayat_kesehatan') }}</textarea>
                            <div class="form-text">Contoh: asma, alergi, cedera. Tulis "Tidak ada" jika tidak ada.</div>
                            @error('riwayat_kesehatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-nav">
                        <a href="{{ route('home') }}" class="muted" style="font-size:.85rem">&larr; Batal</a>
                        <button type="button" class="btn-gcs" data-next>Lanjut <i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                {{-- ============ LANGKAH 2: ORANG TUA ============ --}}
                <div class="form-step">
                    <h2 class="step-title"><span class="n">02</span> Data Orang Tua/Wali</h2>
                    <x-form-input name="nama_ortu" label="Nama" :required="true" placeholder="Nama lengkap orang tua atau wali" />
                    <x-form-input name="whatsapp" label="Nomor WhatsApp" :required="true" placeholder="Contoh: 081807851183" inputmode="numeric" hint="Hanya angka, tanpa spasi atau tanda hubung. Admin akan menghubungi lewat nomor ini." />
                    <x-form-input name="instagram" label="Instagram (opsional)" placeholder="@username" />
                    <div class="form-nav">
                        <button type="button" class="btn-gcs-light" data-prev><i class="bi bi-arrow-left"></i> Kembali</button>
                        <button type="button" class="btn-gcs" data-next>Lanjut <i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                {{-- ============ LANGKAH 3: PROGRAM & PERSETUJUAN ============ --}}
                <div class="form-step">
                    <h2 class="step-title"><span class="n">03</span> Program dan Persetujuan</h2>

                    <div class="mb-4">
                        <label class="form-label">Pilih Program <span class="req">*</span></label>
                        <div class="opt-grid @error('program_id') is-invalid @enderror">
                            @foreach ($programs as $program)
                                <label class="opt {{ $program->isAktif() ? '' : 'disabled' }}">
                                    <input type="radio" name="program_id" value="{{ $program->id }}" data-nama="{{ $program->nama }}"
                                        @disabled(! $program->isAktif()) required
                                        @checked((int) old('program_id', $programDipilih?->id) === $program->id && $program->isAktif())>
                                    <span class="box">
                                        <strong>{{ $program->nama }}</strong>
                                        @if ($program->isAktif())<small>Tersedia</small>@else<span class="tagsm">Segera hadir</span>@endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('program_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @unless ($isTrial)
                        <div class="mb-4">
                            <label class="form-label">Pilih Paket Latihan <span class="req">*</span></label>
                            <div class="opt-grid @error('paket') is-invalid @enderror" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
                                @foreach ($paketList as $paket)
                                    <label class="opt">
                                        <input type="radio" name="paket" value="{{ $paket->kode }}" data-nama="{{ $paket->nama }}" data-harga="{{ $paket->harga }}" data-kali="{{ preg_match('/\d+/', (string) ($paket->frekuensi ?: $paket->deskripsi), $mm) ? (int) $mm[0] : 1 }}" required
                                            @checked(old('paket', $paketDipilih?->kode) === $paket->kode)>
                                        <span class="box">
                                            <strong>{{ $paket->nama }} — {{ \App\Helpers\Gcs::rupiah($paket->harga) }}/bln</strong>
                                            <small>{{ $paket->deskripsi }}</small>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('paket')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @else
                        <input type="hidden" name="paket" value="">
                    @endunless

                    @if ($jadwalList->isNotEmpty())
                        <div class="mb-4" data-sesi-wrap>
                            <label for="jadwal_id" class="form-label">Sesi latihan yang diinginkan <span class="muted fw-normal">(opsional)</span></label>
                            <select name="jadwal_id" id="jadwal_id" class="form-select @error('jadwal_id') is-invalid @enderror">
                                <option value="">Admin yang menentukan</option>
                                @foreach ($jadwalList as $j)
                                    <option value="{{ $j->id }}" @selected((int) old('jadwal_id') === $j->id)>{{ $j->hari }}, {{ $j->rentang }}</option>
                                @endforeach
                            </select>
                            @error('jadwal_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endif

                    @unless ($isTrial)
                        <div class="summary-box mb-4">
                            <div class="r"><span>Program</span><strong data-sum-program>-</strong></div>
                            <div class="r"><span>Paket</span><strong data-sum-paket>-</strong></div>
                            <div class="r"><span>Biaya registrasi awal</span><strong data-sum-reg>{{ \App\Helpers\Gcs::rupiah($registrasi->harga ?? 0) }}</strong></div>
                            <div class="r total"><span>Total pembayaran pertama</span><span data-sum-total>-</span></div>
                        </div>
                    @endunless

                    <div class="form-check mb-2">
                        <input class="form-check-input @error('setuju') is-invalid @enderror" type="checkbox" name="setuju" id="setuju" value="1" required @checked(old('setuju'))>
                        <label class="form-check-label" for="setuju" style="font-size:.84rem">Saya mengonfirmasi bahwa saya adalah orang tua/wali dari anak yang didaftarkan di Golden Combat Sports dan menyetujui data ini dipakai untuk keperluan pendaftaran. <span class="req">*</span></label>
                        @error('setuju')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-nav">
                        <button type="button" class="btn-gcs-light" data-prev><i class="bi bi-arrow-left"></i> Kembali</button>
                        <button type="submit" class="btn-gcs lg">Kirim Pendaftaran <i class="bi bi-arrow-up-right"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<script>
(function () {
    const form = document.getElementById('regForm');
    if (!form) return;

    const dobInput = form.querySelector('input[name="tanggal_lahir"]');
    const ageBox = document.getElementById('agePreview');
    const DRAFT_KEY = 'gcs_register_draft_v1';

    function updateAge() {
        if (!dobInput || !ageBox) return;
        const val = dobInput.value;
        if (!val) {
            ageBox.style.display = 'none';
            ageBox.textContent = '';
            return;
        }
        const dob = new Date(val);
        const today = new Date();
        if (isNaN(dob.getTime())) return;
        let age = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
        if (age >= 0 && age <= 100) {
            ageBox.textContent = 'Umur tercatat otomatis: ' + age + ' tahun';
            ageBox.style.display = 'block';
        } else {
            ageBox.style.display = 'none';
        }
    }

    function saveDraft() {
        try {
            const data = {};
            form.querySelectorAll('input, select, textarea').forEach(el => {
                if (!el.name || el.name === '_token' || el.type === 'hidden') return;
                if (el.type === 'radio' || el.type === 'checkbox') {
                    if (el.checked) data[el.name] = el.value;
                } else {
                    data[el.name] = el.value;
                }
            });
            localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
        } catch (e) {}
    }

    function restoreDraft() {
        try {
            const raw = localStorage.getItem(DRAFT_KEY);
            if (!raw) return;
            const data = JSON.parse(raw);
            Object.entries(data).forEach(([name, val]) => {
                const els = form.querySelectorAll('[name="' + name + '"]');
                if (!els.length) return;
                const first = els[0];
                if (first.type === 'radio') {
                    els.forEach(r => { if (r.value === String(val) && !r.disabled) r.checked = true; });
                } else if (first.type === 'checkbox') {
                    first.checked = Boolean(val);
                } else if (!first.value) {
                    first.value = val;
                }
            });
        } catch (e) {}
    }

    restoreDraft();
    updateAge();
    if (dobInput) dobInput.addEventListener('change', updateAge);
    form.addEventListener('input', saveDraft);
    form.addEventListener('change', saveDraft);
    form.addEventListener('submit', function () {
        try { localStorage.removeItem(DRAFT_KEY); } catch (e) {}
    });
})();
</script>
@endsection
