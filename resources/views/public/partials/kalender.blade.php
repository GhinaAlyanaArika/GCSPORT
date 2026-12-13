@php
    $dataJadwal = $jadwalList->map(fn ($j) => [
        'hari_ke' => $j->hari_ke,
        'jam'     => $j->rentang,
        'label'   => $j->label,
        'usia'    => $j->kelompok_usia,
        'lokasi'  => $j->lokasi,
    ])->values();
@endphp
<div class="schedule-wrap reveal d1">
    <div class="cal" data-calendar data-jadwal="{{ json_encode($dataJadwal) }}">
        <div class="cal-head">
            <button type="button" data-cal-prev aria-label="Bulan sebelumnya"><i class="bi bi-chevron-left"></i></button>
            <div class="title" data-cal-title></div>
            <button type="button" data-cal-next aria-label="Bulan berikutnya"><i class="bi bi-chevron-right"></i></button>
        </div>
        <div class="cal-grid" data-cal-grid></div>
        <div class="legend"><span><i></i>Hari latihan</span></div>
    </div>
    <div class="agenda">
        <div data-agenda>
            <h4>Detail Agenda</h4>
            <p class="empty">Pilih tanggal bertanda titik pada kalender untuk melihat detail sesi.</p>
        </div>

        <div style="border-top:1px solid rgba(255,255,255,.14);padding-top:1rem;margin-top:auto">
            <h4 style="font-size:1rem;margin-bottom:.65rem">Jadwal Tetap Mingguan</h4>
            <div class="d-grid gap-2" style="font-size:.82rem;color:#d6d8d2">
                @forelse ($jadwalList as $j)
                    <div class="d-flex justify-content-between align-items-center py-1" style="border-bottom:1px dashed rgba(255,255,255,.1)">
                        <span><strong style="color:#fff">{{ $j->hari }}</strong> · {{ $j->label }}</span>
                        <span style="color:var(--gcs-yellow);font-weight:700">{{ $j->rentang }}</span>
                    </div>
                @empty
                    <div>Kamis (16.00 – 18.00 WIB) &amp; Sabtu (09.00 – 11.00 WIB)</div>
                @endforelse
            </div>
            <div class="mt-3" style="font-size:.78rem;color:#a3a79f">
                <i class="bi bi-geo-alt-fill" style="color:var(--gcs-yellow)"></i> {{ $kontak->alamat }}
            </div>
        </div>
    </div>
</div>
