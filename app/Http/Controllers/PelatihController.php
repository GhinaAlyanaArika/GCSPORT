<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;

class PelatihController extends Controller
{
    public function show(Pelatih $pelatih)
    {
        abort_unless($pelatih->is_active, 404);

        return view('public.pelatih', compact('pelatih'));
    }
}
