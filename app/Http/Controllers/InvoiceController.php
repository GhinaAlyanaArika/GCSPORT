<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;

class InvoiceController extends Controller
{
    public function show(Pendaftar $pendaftar)
    {
        $invoice = $pendaftar->invoice()->latest('id')->firstOrFail();
        $pendaftar->load(['program', 'paket']);

        return view('public.invoice', compact('pendaftar', 'invoice'));
    }
}
