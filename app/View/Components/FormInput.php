<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Komponen input reusable (Pertemuan 3).
 * Pemakaian: <x-form-input name="nama" label="Nama" :required="true" />
 */
class FormInput extends Component
{
    public function __construct(
        public string $name,
        public string $label = '',
        public string $type = 'text',
        public mixed $value = null,
        public bool $required = false,
        public string $placeholder = '',
        public ?string $hint = null,
        public ?string $id = null,
    ) {
        $this->id = $id ?: str_replace(['[', ']', '.'], '_', $name);
    }

    public function render(): View
    {
        return view('components.form-input');
    }
}
