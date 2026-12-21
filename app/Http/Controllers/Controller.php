<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected function pastikanHakAksesKwarda(string ...$permissions): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403, 'Akses ditolak: Anda belum masuk.');
        }

        foreach ($permissions as $permission) {
            if ($user->hasKwardaPermission($permission)) {
                return;
            }
        }

        abort(403, 'Akses ditolak: akun Anda belum diberikan hak akses untuk mengubah modul ini oleh Admin IT.');
    }
}
