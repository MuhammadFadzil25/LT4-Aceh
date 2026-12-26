<?php

namespace App\Http\Controllers\Kwarda;

use App\Http\Controllers\Controller;
use App\Models\User;

class PetugasKwardaController extends Controller
{
    public function index()
    {
        $officers = User::whereIn('role', User::STAFF_ROLES)
            ->orderBy('id')
            ->get();

        $kwardaCount = $officers->filter(fn (User $u) => $u->role === 'kwarda' || ($u->role === 'kwarda_panitia' && $u->committee_type === 'kwarda'))->count();
        $panitiaCount = $officers->count() - $kwardaCount;

        $stats = [
            'total' => $officers->count(),
            'kwarda' => $kwardaCount,
            'panitia' => $panitiaCount,
        ];

        return view('kwarda.petugas', [
            'officers' => $officers,
            'stats' => $stats,
            'permissionCatalog' => User::KWARDA_PERMISSIONS,
        ]);
    }
}
