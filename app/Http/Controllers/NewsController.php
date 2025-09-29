<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Tampilkan daftar berita (semua user bisa akses)
     */
    public function index()
    {
        $news = News::published()
            ->with(['author', 'likes'])
            ->withCount('likes')
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('news.index', compact('news'));
    }

    /**
     * Tampilkan detail berita (semua user bisa akses)
     */
    public function show(News $news)
    {
        // Hanya tampilkan berita yang published atau jika user adalah author/admin
        if ($news->status !== 'published') {
            // Check if user is logged in and has permission to view draft
            $user = auth()->user();
            if (!$user || (!$news->canEdit($user) && !$user->isAdmin())) {
                abort(404);
            }
        }

        // Load with likes and likes count
        $news->load(['author', 'likes']);
        $news->loadCount('likes');

        return view('news.show', compact('news'));
    }

    /**
     * Form buat berita (admin & editor)
     */
    public function create()
    {
        // Cek apakah user adalah admin atau editor
        $user = auth()->user();
        if (!$user || (!$user->hasRole('admin') && !$user->hasRole('editor'))) {
            abort(403, 'Hanya admin dan editor yang bisa membuat berita');
        }

        $categories = ['Politik', 'Ekonomi', 'Teknologi', 'Olahraga', 'Hiburan', 'Kesehatan', 'Pendidikan'];
        return view('news.create', compact('categories'));
    }

    /**
     * Simpan berita baru (admin & editor)
     */
    public function store(Request $request)
    {
        // Cek apakah user adalah admin atau editor
        $user = auth()->user();
        if (!$user || (!$user->hasRole('admin') && !$user->hasRole('editor'))) {
            abort(403, 'Hanya admin dan editor yang bisa membuat berita');
        }

        // Validasi
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'category' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        // Handle file upload
        $featuredImage = null;
        if ($request->hasFile('featured_image')) {
            $featuredImage = $request->file('featured_image')->store('news-images', 'public');
        }

        // Buat berita
        $news = News::create([
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'category' => $request->category,
            'featured_image' => $featuredImage,
            'status' => $request->status,
            'author_id' => auth()->id(),
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        return redirect()->route('news.manage')->with('success', 'Berita berhasil dibuat!');
    }

    /**
     * Kelola berita (admin & editor)
     */
    public function manage()
    {
        $user = auth()->user();

        // Cek apakah user adalah admin atau editor
        if (!$user || (!$user->hasRole('admin') && !$user->hasRole('editor'))) {
            abort(403, 'Hanya admin dan editor yang bisa mengelola berita');
        }

        $query = News::with('author');

        // Admin bisa lihat semua berita, editor hanya berita sendiri
        if (!$user->isAdmin()) {
            $query->byAuthor($user->id);
        }

        $news = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('news.manage', compact('news'));
    }

    /**
     * Form edit berita (admin & editor)
     */
    public function edit(News $news)
    {
        // Cek permission untuk edit
        if (!$news->canEdit(auth()->user())) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit berita ini');
        }

        $categories = ['Politik', 'Ekonomi', 'Teknologi', 'Olahraga', 'Hiburan', 'Kesehatan', 'Pendidikan'];
        return view('news.edit', compact('news', 'categories'));
    }

    /**
     * Update berita (admin & editor)
     */
    public function update(Request $request, News $news)
    {
        $user = auth()->user();

        // Cek permission untuk edit
        if (!$user || !$news->canEdit($user)) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit berita ini');
        }

        // Validasi
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'category' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published,archived',
        ]);

        // Handle file upload
        if ($request->hasFile('featured_image')) {
            // Hapus gambar lama jika ada
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }
            $featuredImage = $request->file('featured_image')->store('news-images', 'public');
        } else {
            $featuredImage = $news->featured_image;
        }

        // Update berita
        $news->update([
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'category' => $request->category,
            'featured_image' => $featuredImage,
            'status' => $request->status,
            'published_at' => $request->status === 'published' && !$news->published_at ? now() : $news->published_at,
        ]);

        return redirect()->route('news.manage')->with('success', 'Berita berhasil diupdate!');
    }

    /**
     * Hapus berita (admin saja)
     */
    public function destroy(News $news)
    {
        $user = auth()->user();

        // Hanya admin yang bisa menghapus berita
        if (!$user || !$news->canDelete($user)) {
            abort(403, 'Hanya admin yang bisa menghapus berita');
        }

        // Hapus gambar jika ada
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }

        $news->delete();

        return redirect()->route('news.manage')->with('success', 'Berita berhasil dihapus!');
    }

    /**
     * Ubah status berita (admin & editor untuk berita sendiri)
     */
    public function updateStatus(Request $request, News $news)
    {
        $user = auth()->user();

        if (!$user || !$news->canEdit($user)) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah status berita ini');
        }

        $request->validate([
            'status' => 'required|in:draft,published,archived'
        ]);

        $news->update([
            'status' => $request->status,
            'published_at' => $request->status === 'published' && !$news->published_at ? now() : $news->published_at,
        ]);

        return redirect()->back()->with('success', 'Status berita berhasil diupdate!');
    }

    /**
     * Like a news article
     */
    public function like(News $news)
    {
        $user = auth()->user();

        // Check if user already liked this news
        if ($news->isLikedByUser($user)) {
            return redirect()->back()->with('info', 'Anda sudah menyukai berita ini');
        }

        $news->likes()->create([
            'user_id' => $user->id
        ]);

        return redirect()->back()->with('success', 'Anda menyukai berita ini!');
    }

    /**
     * Unlike a news article
     */
    public function unlike(News $news)
    {
        $user = auth()->user();

        $news->likes()->where('user_id', $user->id)->delete();

        return redirect()->back()->with('success', 'Like berhasil dihapus!');
    }
}