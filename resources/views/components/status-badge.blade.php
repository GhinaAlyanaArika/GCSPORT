@props(['status'])
<span class="badge-status {{ \App\Helpers\Gcs::warnaStatus($status) }}">{{ $status }}</span>
