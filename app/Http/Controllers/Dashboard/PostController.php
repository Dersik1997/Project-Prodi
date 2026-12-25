<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with(['category', 'author'])
            ->withCount('comments')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub->where('title', 'like', $term)->orWhere('tags', 'like', $term));
            })
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('published_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::withCount('posts')->orderBy('sort_order')->get();
        $comments = PostComment::with('post')->latest()->limit(15)->get();

        return view('dashboard.posts.index', compact('posts', 'categories', 'comments'));
    }

    public function create(): View
    {
        return view('dashboard.posts.form', [
            'post' => new Post([
                'status' => 'published',
                'is_featured' => true,
                'author_name' => Auth::user()?->name ?? 'Admin Prodi TI',
                'published_at' => now(),
            ]),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Post::class, $data['title']);
        $data['user_id'] = Auth::id();
        $data['published_at'] = ($data['published_at'] ?? null) ?: now();

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'posts')['path'];
        } else {
            $data['image'] = 'assets/img/blog/blog_1_1.jpg';
        }

        $post = Post::create($data);
        ActivityLog::record('create', 'Berita & Pengumuman', 'Mempublikasikan artikel/berita baru.', $post->title);

        return redirect()->route('dashboard.posts.index')->with('success', 'Berita / Artikel berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        return view('dashboard.posts.form', [
            'post' => $post,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(Post::class, $data['title'], $post->id);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->uploadPublicFile($request->file('image_file'), 'posts', $post->image)['path'];
        }

        $post->update($data);
        ActivityLog::record('update', 'Berita & Pengumuman', 'Memperbarui konten berita/artikel.', $post->title);

        return redirect()->route('dashboard.posts.index')->with('success', 'Berita / Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        $this->deletePublicUpload($post->image);
        $post->delete();

        ActivityLog::record('delete', 'Berita & Pengumuman', 'Menghapus berita/artikel.', $title);

        return redirect()->route('dashboard.posts.index')->with('success', 'Berita / Artikel berhasil dihapus.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug(Category::class, $validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => Category::count() + 1,
        ]);

        ActivityLog::record('create', 'Kategori Berita', 'Menambahkan kategori berita baru.', $category->name);

        return back()->with('success', "Kategori {$category->name} berhasil ditambahkan.");
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $name = $category->name;
        $category->delete();

        ActivityLog::record('delete', 'Kategori Berita', 'Menghapus kategori berita.', $name);

        return back()->with('success', "Kategori {$name} berhasil dihapus.");
    }

    public function toggleComment(PostComment $comment): RedirectResponse
    {
        $comment->update(['is_approved' => ! $comment->is_approved]);

        return back()->with('success', 'Status tampilan komentar berhasil diperbarui.');
    }

    public function destroyComment(PostComment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'author_name' => ['required', 'string', 'max:120'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'tags' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:published,draft'],
            'published_at' => ['nullable', 'date'],
            'image_file' => ['nullable', 'image', 'max:3072'],
        ]);

        unset($validated['image_file']);
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }
}
