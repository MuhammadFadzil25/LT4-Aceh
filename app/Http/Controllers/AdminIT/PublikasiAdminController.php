<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Event;
use App\Models\NewsPost;
use App\Services\Notifikasi\LogAktivitasService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublikasiAdminController extends Controller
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

        return view('admin-it.publikasi', [
            'activeEvent' => $event,
            'posts' => $posts,
            'competitions' => $competitions,
        ]);
    }

    public function perbaruiFlyer(Request $request)
    {
        $event = $this->activeEvent();
        $request->validate([
            'flyer' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $stored = $request->file('flyer')->store('flyer', 'public');
        $event->update(['flyer_path' => 'storage/'.$stored]);

        $this->notifikasiService->catatLog(
            'admin_ubah_flyer',
            Auth::user()->name.' memperbarui Flyer Utama event "'.$event->name.'".',
            'berhasil',
            Event::class,
            $event->id
        );

        return redirect()->route('admin.publikasi.index')->with('success', 'Flyer Utama berhasil diperbarui dan langsung tayang di Landing Page.');
    }

    public function simpanBerita(Request $request)
    {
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
            'admin_terbit_berita',
            Auth::user()->name.' menerbitkan berita "'.$post->title.'".',
            'berhasil',
            NewsPost::class,
            $post->id
        );

        return redirect()->route('admin.publikasi.index')->with('success', 'Berita "'.$post->title.'" berhasil diterbitkan.');
    }

    public function perbaruiBerita(Request $request, NewsPost $newsPost)
    {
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
            'admin_ubah_berita',
            Auth::user()->name.' memperbarui berita "'.$newsPost->title.'".',
            'berhasil',
            NewsPost::class,
            $newsPost->id
        );

        return redirect()->route('admin.publikasi.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function hapusBerita(NewsPost $newsPost)
    {
        $title = $newsPost->title;
        $newsPost->delete();

        $this->notifikasiService->catatLog(
            'admin_arsip_berita',
            Auth::user()->name.' mengarsipkan berita (soft delete) "'.$title.'".',
            'berhasil',
            NewsPost::class,
            $newsPost->id
        );

        return redirect()->route('admin.publikasi.index')->with('success', 'Berita "'.$title.'" dipindahkan ke Arsip / Sampah.');
    }
}
