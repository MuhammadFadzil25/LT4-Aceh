<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AdminIT\KunciPratinjauService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AksesPratinjauController extends Controller
{
    public function __construct(private readonly KunciPratinjauService $kunciPratinjauService) {}

    public function show(Request $request): View|RedirectResponse
    {
        $expected = $this->kunciPratinjauService->kataSandiAktif();

        if ($expected === '') {
            return redirect()->route('landing');
        }

        $sessionHash = (string) $request->session()->get('lt4_preview_access_hash', '');

        if ($sessionHash !== '' && hash_equals(hash('sha256', $expected), $sessionHash)) {
            return redirect()->route('landing');
        }

        return view('auth.kunci-pratinjau');
    }

    public function verify(Request $request): RedirectResponse
    {
        $expected = $this->kunciPratinjauService->kataSandiAktif();

        if ($expected === '') {
            return redirect()->route('landing');
        }

        $validated = $request->validate([
            'access_key' => ['required', 'string', 'max:120'],
        ], [
            'access_key.required' => 'Masukkan kata sandi akses pratinjau.',
        ]);

        if (! hash_equals($expected, (string) $validated['access_key'])) {
            return back()
                ->withErrors([
                    'access_key' => 'Kata sandi akses tidak sesuai. Silakan periksa kembali atau hubungi panitia.',
                ]);
        }

        $request->session()->regenerate();
        $request->session()->put('lt4_preview_access_hash', hash('sha256', $expected));

        $intended = (string) $request->session()->pull('url.intended', route('landing'));

        return redirect()->to($intended);
    }
}
