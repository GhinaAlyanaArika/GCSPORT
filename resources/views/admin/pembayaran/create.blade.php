@extends('layouts.admin')

@section('title', 'Catat Pembayaran')
@section('heading', 'Catat Pembayaran')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.pembayaran.store') }}" enctype="multipart/form-data" class="a-card">
            @csrf
            <div class="a-title">Form Catat Pembayaran</div><div class="a-sub">Gunakan untuk pembayaran tunai/transfer yang diterima langsung. Status pendaftar otomatis menjadi Aktif.</div>

            <div class="mb-3">
                <label class="form-label">Pendaftar <span class="req">*</span></label>
                <select name="pendaftar_id" id="pendaftar_id" class="form-select @error('pendaftar_id') is-invalid @enderror" required>
                    <option value="">— Pilih pendaftar —</option>
                    @foreach ($kandidat as $k)
                        @php($inv = $k->invoice->sortByDesc('id')->first())
                        <option value="{{ $k->id }}" data-total="{{ $inv->total ?? 0 }}" @selected((int) old('pendaftar_id', $terpilih->id ?? 0) === $k->id)>{{ $k->no_registrasi }} — {{ $k->nama_lengkap }} ({{ \App\Helpers\Gcs::rupiah($inv->total ?? 0) }})</option>
                    @endforeach
                </select>
                @error('pendaftar_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($kandidat->isEmpty())<div class="form-text text-warning">Tidak ada pendaftar reguler yang menunggu pembayaran.</div>@endif
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Metode Pembayaran <span class="req">*</span></label>
                    <select name="metode" class="form-select @error('metode') is-invalid @enderror" required>
                        <option value="tunai" @selected(old('metode', 'tunai') === 'tunai')>Tunai</option>
                        <option value="transfer" @selected(old('metode') === 'transfer')>Transfer</option>
                    </select>
                    @error('metode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pembayaran <span class="req">*</span></label>
                    <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" class="form-control @error('tanggal_bayar') is-invalid @enderror" required>
                    @error('tanggal_bayar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Diterima (Rp) <span class="req">*</span></label>
                <input type="number" min="1" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" class="form-control @error('jumlah') is-invalid @enderror" required>
                @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text" id="hintJumlah">Terisi otomatis sesuai total tagihan saat pendaftar dipilih.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Bukti Pembayaran <span class="text-muted fw-normal">(opsional · JPG/PNG/PDF maks. 5 MB)</span></label>
                <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('bukti') is-invalid @enderror">
                @error('bukti')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Catatan Admin</label>
                <textarea name="catatan" rows="3" class="form-control" placeholder="Contoh: diterima tunai oleh Admin pada jam latihan">{{ old('catatan') }}</textarea>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input @error('diterima') is-invalid @enderror" type="checkbox" name="diterima" id="diterima" value="1" @checked(old('diterima'))>
                <label class="form-check-label" for="diterima">Saya menyatakan pembayaran telah diterima dan sesuai dengan tagihan. <span class="req">*</span></label>
                @error('diterima')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex justify-content-end gap-2"><a href="{{ route('admin.pembayaran.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan &amp; Konfirmasi</button></div>
        </form>
    </div>
    <div class="col-lg-4">
        <div class="a-card">
            <div class="a-title">Catatan</div>
            <p class="text-muted small mb-0">Setelah disimpan: pembayaran berstatus <strong>Terkonfirmasi</strong>, invoice menjadi <strong>Lunas</strong>, dan status pendaftar berubah menjadi <strong>Aktif</strong>. Semua tercatat di Riwayat Aktivitas.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var sel = document.getElementById('pendaftar_id');
        var jml = document.getElementById('jumlah');
        function isi() {
            var opt = sel.options[sel.selectedIndex];
            if (opt && opt.dataset.total && (!jml.value || jml.dataset.auto === '1')) { jml.value = opt.dataset.total; jml.dataset.auto = '1'; }
        }
        jml.addEventListener('input', function () { jml.dataset.auto = '0'; });
        sel.addEventListener('change', isi);
        isi();
    })();
</script>
@endpush
