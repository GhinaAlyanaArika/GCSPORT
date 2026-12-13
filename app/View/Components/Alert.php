<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Komponen alert reusable. Pemakaian: <x-alert type="success">Pesan</x-alert>
 */
class Alert extends Component
{
    public string $icon;

    public function __construct(public string $type = 'info')
    {
        $this->icon = match ($type) {
            'success' => 'bi-check-circle-fill',
            'danger'  => 'bi-exclamation-triangle-fill',
            'warning' => 'bi-exclamation-circle-fill',
            default   => 'bi-info-circle-fill',
        };
    }

    public function render(): View
    {
        return view('components.alert');
    }
}
