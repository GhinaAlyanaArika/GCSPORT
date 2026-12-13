<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;

class LogController extends Controller
{
    public function index()
    {
        return view('admin.log.index', [
            'logs' => LogAktivitas::with(['user', 'pendaftar'])->latest()->paginate(20),
        ]);
    }
}
