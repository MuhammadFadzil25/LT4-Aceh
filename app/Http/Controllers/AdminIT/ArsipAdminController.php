<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Services\AdminIT\LogArsipService;
use Illuminate\Support\Facades\Auth;

class ArsipAdminController extends Controller
{
    public function __construct(
        private readonly LogArsipService $logArsipService,
    ) {}

    public function index()
    {
        return view('admin-it.arsip', [
            'trashedItems' => $this->logArsipService->daftarArsipTerhapus(),
        ]);
    }

    public function pulihkan(string $type, int $id)
    {
        $label = $this->logArsipService->pulihkan($type, $id, Auth::user());

        return redirect()->route('admin.arsip.index')
            ->with('success', 'Data "'.$label.'" berhasil dipulihkan dari Arsip.');
    }

    public function hapusPermanen(string $type, int $id)
    {
        $label = $this->logArsipService->hapusPermanen($type, $id, Auth::user());

        return redirect()->route('admin.arsip.index')
            ->with('success', 'Data "'.$label.'" dihapus permanen dari database.');
    }
}
