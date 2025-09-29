<?php

namespace App\Http\Controllers;

use App\Models\News;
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
            ->with('author')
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
        if (
            $news->status !== 'published' &&
            !$news->canEdit(auth()->user()) &&
            !auth()->user()->isAdmin()
        ) {
            abort(404);
        }

        return view('news.show', compact('news'));
    }

    /**
     * Form buat berita (admin & editor)
     */
    public function create()
    {
        // Cek apakah user adalah admin atau editor
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('editor')) {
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
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('editor')) {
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
        // Cek apakah user adalah admin atau editor
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('editor')) {
            abort(403, 'Hanya admin dan editor yang bisa mengelola berita');
        }

        $query = News::with('author');

        // Admin bisa lihat semua berita, editor hanya berita sendiri
        if (!auth()->user()->isAdmin()) {
            $query->byAuthor(auth()->id());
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
        // Cek permission untuk edit
        if (!$news->canEdit(auth()->user())) {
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
        // Hanya admin yang bisa menghapus berita
        if (!$news->canDelete(auth()->user())) {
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
        if (!$news->canEdit(auth()->user())) {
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
}