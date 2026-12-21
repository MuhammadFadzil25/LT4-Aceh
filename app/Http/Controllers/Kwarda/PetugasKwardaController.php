<?php

namespace App\Http\Controllers\Kwarda;

use App\Http\Controllers\Controller;
use App\Models\User;

class PetugasKwardaController extends Controller
{
    public function index()
    {
        $officers = User::where('role', 'kwarda_panitia')
            ->orderBy('id')
            ->get();

        $stats = [
            'total' => $officers->count(),
            'kwarda' => $officers->where('committee_type', 'kwarda')->count(),
            'panitia' => $officers->where('committee_type', 'panitia')->count(),
            'keduanya' => $officers->where('committee_type', 'kwarda_panitia')->count(),
        ];

        return view('kwarda.petugas', [
            'officers' => $officers,
            'stats' => $stats,
            'permissionCatalog' => User::KWARDA_PERMISSIONS,
        ]);
    }
}
