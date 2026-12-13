@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->no_invoice)
@section('cta_mode', 'none')

@section('content')
<section class="section">
    <div class="gcs-container">
        <div class="no-print d-flex justify-content-between flex-wrap gap-2 mb-3" style="max-width:780px;margin:0 auto">
            <a href="{{ route('pembayaran.show', $pendaftar->token) }}" class="btn-gcs-light sm">&larr; Kembali</a>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn-gcs-light sm" id="btnDownloadStrukImg"><i class="bi bi-download"></i> Download Struk</button>
                <button type="button" class="btn-gcs sm" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
            </div>
        </div>
        <div class="invoice-paper">
            <div class="d-flex justify-content-between flex-wrap gap-3 mb-4">
                <div>
                    <div class="brand"><span class="mark" style="color:#000;font-size:2.2rem">GCS</span><span class="sub" style="color:#000">GOLDEN COMBAT SPORT</span></div>
                    <div class="muted small mt-2">{{ $kontak->alamat }}<br>{{ $kontak->whatsapp_display }} · {{ $kontak->email }}</div>
                </div>
                <div class="text-md-end">
                    <div style="font-family:var(--font-display);font-size:2rem">INVOICE</div>
                    <div class="small"><strong>{{ $invoice->no_invoice }}</strong></div>
                    <div class="small muted">Diterbitkan {{ \App\Helpers\Gcs::tanggal($invoice->diterbitkan_at) }}</div>
                    <div class="mt-1"><x-status-badge :status="$invoice->status" /></div>
                </div>
            </div>

            <div class="row g-3 mb-4 small">
                <div class="col-sm-6"><div class="muted">Untuk (orang tua/wali)</div><strong>{{ $pendaftar->nama_ortu }}</strong><br>{{ $pendaftar->whatsapp }}</div>
                <div class="col-sm-6"><div class="muted">Siswa</div><strong>{{ $pendaftar->nama_lengkap }}</strong><br>{{ $pendaftar->no_registrasi }} · {{ $pendaftar->program->nama ?? '' }}</div>
            </div>

            <table>
                <thead><tr><th>Deskripsi</th><th class="r">Jumlah</th></tr></thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr><td>{{ $item['nama'] }}</td><td class="r">{{ \App\Helpers\Gcs::rupiah($item['jumlah']) }}</td></tr>
                    @endforeach
                    @if ($invoice->diskon > 0)
                        <tr><td>Diskon</td><td class="r">- {{ \App\Helpers\Gcs::rupiah($invoice->diskon) }}</td></tr>
                    @endif
                </tbody>
                <tfoot><tr><td><strong>Total</strong></td><td class="r"><strong style="font-size:1.3rem">{{ \App\Helpers\Gcs::rupiah($invoice->total) }}</strong></td></tr></tfoot>
            </table>

            <p class="muted small mt-4">Pembayaran dapat dilakukan via transfer bank atau tunai di lokasi latihan. Terima kasih telah mempercayakan latihan anak Anda kepada Golden Combat Sports.</p>
        </div>
    </div>
</section>
<script>
document.getElementById('btnDownloadStrukImg')?.addEventListener('click', function () {
    const c = document.createElement('canvas');
    c.width = 760;
    c.height = 540;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, c.width, c.height);
    ctx.fillStyle = '#0b0b0b';
    ctx.fillRect(0, 0, c.width, 96);
    ctx.fillStyle = '#f5eb18';
    ctx.fillRect(0, 96, c.width, 6);

    ctx.fillStyle = '#f5eb18';
    ctx.font = 'bold 28px sans-serif';
    ctx.fillText('GOLDEN COMBAT SPORT', 36, 48);
    ctx.fillStyle = '#ffffff';
    ctx.font = '14px sans-serif';
    ctx.fillText('Struk Resmi Pembayaran & Invoice', 36, 74);

    ctx.fillStyle = '#111111';
    ctx.font = 'bold 20px sans-serif';
    ctx.fillText(@json($invoice->no_invoice), 36, 146);
    ctx.font = '14px sans-serif';
    ctx.fillStyle = '#555555';
    ctx.fillText('Status: ' + @json($invoice->status) + '  |  Terbit: ' + @json(\App\Helpers\Gcs::tanggal($invoice->diterbitkan_at)), 36, 172);

    ctx.strokeStyle = '#e5e5e5';
    ctx.beginPath(); ctx.moveTo(36, 192); ctx.lineTo(724, 192); ctx.stroke();

    ctx.fillStyle = '#111111';
    ctx.font = '15px sans-serif';
    ctx.fillText('Siswa       : ' + @json($pendaftar->nama_lengkap) + ' (' + @json($pendaftar->no_registrasi) + ')', 36, 224);
    ctx.fillText('Orang Tua : ' + @json($pendaftar->nama_ortu), 36, 250);
    ctx.fillText('Program   : ' + @json($pendaftar->program->nama ?? 'Pencak Silat'), 36, 276);

    ctx.beginPath(); ctx.moveTo(36, 300); ctx.lineTo(724, 300); ctx.stroke();

    let y = 334;
    const items = @json($invoice->items);
    items.forEach(it => {
        ctx.fillStyle = '#111111';
        ctx.font = '15px sans-serif';
        ctx.fillText(it.nama, 36, y);
        ctx.fillText('Rp' + Number(it.jumlah).toLocaleString('id-ID'), 560, y);
        y += 28;
    });

    ctx.fillStyle = '#f7f7f7';
    ctx.fillRect(36, y + 10, 688, 52);
    ctx.fillStyle = '#111111';
    ctx.font = 'bold 18px sans-serif';
    ctx.fillText('TOTAL', 52, y + 42);
    ctx.fillText(@json(\App\Helpers\Gcs::rupiah($invoice->total)), 560, y + 42);

    ctx.fillStyle = '#666666';
    ctx.font = '12px sans-serif';
    ctx.fillText('Dokumen resmi sistem Golden Combat Sport · Jl. Bintaro Raya No.16, Jakarta Selatan', 36, 512);

    const a = document.createElement('a');
    a.download = 'Struk-' + @json($invoice->no_invoice) + '.png';
    a.href = c.toDataURL('image/png');
    a.click();
});
</script>
@endsection
