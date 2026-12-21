<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Services\AdminIT\LogArsipService;

class LogAktivitasAdminController extends Controller
{
    public function __construct(
        private readonly LogArsipService $logArsipService,
    ) {}

    public function index()
    {
        return view('admin-it.log', $this->logArsipService->daftarLogData());
    }
}
