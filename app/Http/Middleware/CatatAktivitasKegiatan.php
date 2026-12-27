<?php

namespace App\Http\Middleware;

use App\Services\Notifikasi\LogAktivitasService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CatatAktivitasKegiatan
{
    public function __construct(private readonly LogAktivitasService $logAktivitasService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $route = $request->route()?->getName();

        if (! $request->user() || ! $route || ! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
            || ! preg_match('/^(kwarda|panitia|kwarcab|juri|admin)\./', $route)
            || str_starts_with($route, 'admin.akun.') || str_starts_with($route, 'kwarda.notifikasi.') || str_starts_with($route, 'panitia.notifikasi.') || str_starts_with($route, 'kwarcab.notifikasi.')
            || $request->attributes->get('kegiatan_dicatat') || $response->getStatusCode() >= 400
            || $request->session()->hasAny(['errors', 'error'])) {
            return $response;
        }

        $parts = explode('.', $route);
        $verbs = ['store' => 'Menambahkan', 'update' => 'Memperbarui', 'destroy' => 'Menghapus',
            'submit' => 'Mengirim', 'resolve' => 'Memutuskan', 'sync' => 'Memperbarui',
            'toggle' => 'Mengubah status', 'restore' => 'Memulihkan', 'force_destroy' => 'Menghapus permanen'];
        $verb = array_pop($parts);
        $verbLabel = $verbs[$verb] ?? 'Memproses '.str_replace('_', ' ', $verb);
        $area = str_replace(['.', '_'], ' ', implode('.', array_slice($parts, 1)));
        $this->logAktivitasService->catatLog(
            str_replace('.', '_', $route),
            trim($verbLabel.' '.$area),
            meta: ['route' => $route]
        );

        return $response;
    }
}
