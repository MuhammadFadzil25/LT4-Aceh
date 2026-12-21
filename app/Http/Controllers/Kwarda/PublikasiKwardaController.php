<?php

namespace App\Http\Controllers\Kwarda;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\NewsPost;
use App\Services\Notifikasi\LogAktivitasService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublikasiKwardaController extends Controller
{
    public function __construct(private readonly LogAktivitasService $notifikasiService) {}

    private function activeEvent(): Event
    {
        return Event::where('is_active', true)->first() ?? Event::firstOrFail();
    }

    public function index()
    {
        $event = $this->activeEvent();

        $posts = NewsPost::with('competition')
            ->where('event_id', $event->id)
            ->orderByDesc('published_at')
            ->get();

        $competitions = Competition::where('event_id', $event->id)
            ->orderBy('code')
            ->get(['id', 'code', 'name']);

        return view('kwarda.publikasi', [
            'activeEvent' => $event,
            'posts' => $posts,
            'competitions' => $competitions,
        ]);
    }

    public function perbaruiFlyer(Request $request)
    {
        $this->pastikanHakAksesKwarda('kelola_publikasi');

        $event = $this->activeEvent();
        $request->validate([
            'flyer' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $stored = $request->file('flyer')->store('flyer', 'public');
        $event->update(['flyer_path' => 'storage/'.$stored]);

        $this->notifikasiService->catatLog(
            'kwarda_ubah_flyer',
            Auth::user()->name.' memperbarui Flyer Utama event "'.$event->name.'".',
            'berhasil',
            Event::class,
            $event->id
        );

        return redirect()->route('kwarda.publikasi.index')->with('success', 'Flyer Utama berhasil diperbarui dan langsung tayang di Landing Page.');
    }

    public function simpan(Request $request)
    {
        $this->pastikanHakAksesKwarda('kelola_publikasi');

        $event = $this->activeEvent();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:40'],
            'competition_id' => ['nullable', 'integer', Rule::exists('competitions', 'id')],
            'excerpt' => ['required', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $imagePath = ($validated['image_path'] ?? null) ?: 'images/gallery/seulawah-drone-arena.jpg';
        if ($request->hasFile('image')) {
            $imagePath = 'storage/'.$request->file('image')->store('berita', 'public');
        }

        $post = NewsPost::create([
            'event_id' => $event->id,
            'competition_id' => ($validated['competition_id'] ?? null) ?: null,
            'author_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(5)),
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'published_at' => now(),
        ]);

        $this->notifikasiService->catatLog(
            'terbit_berita',
            'Tim Kwarda menerbitkan berita "'.$post->title.'".',
            'berhasil',
            NewsPost::class,
            $post->id
        );

        return redirect()->route('kwarda.publikasi.index')->with('success', 'Berita "'.$post->title.'" berhasil diterbitkan.');
    }

    public function perbarui(Request $request, NewsPost $newsPost)
    {
        $this->pastikanHakAksesKwarda('kelola_publikasi');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:40'],
            'competition_id' => ['nullable', 'integer', Rule::exists('competitions', 'id')],
            'excerpt' => ['required', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $imagePath = ($validated['image_path'] ?? null) ?: $newsPost->image_path;
        if ($request->hasFile('image')) {
            $imagePath = 'storage/'.$request->file('image')->store('berita', 'public');
        }

        $newsPost->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'competition_id' => ($validated['competition_id'] ?? null) ?: null,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
        ]);

        $this->notifikasiService->catatLog(
            'ubah_berita',
            'Tim Kwarda memperbarui berita "'.$newsPost->title.'".',
            'berhasil',
            NewsPost::class,
            $newsPost->id
        );

        return redirect()->route('kwarda.publikasi.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function hapus(NewsPost $newsPost)
    {
        $this->pastikanHakAksesKwarda('kelola_publikasi');

        $title = $newsPost->title;
        $newsPost->delete();

        $this->notifikasiService->catatLog('hapus_berita', 'Tim Kwarda menghapus berita "'.$title.'".');

        return redirect()->route('kwarda.publikasi.index')->with('success', 'Berita "'.$title.'" dihapus.');
    }
}
