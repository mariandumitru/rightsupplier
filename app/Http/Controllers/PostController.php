<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostConclusionRequest;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Services\File\FileServiceInterface;
use App\Services\SEO\SeoServiceInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(SeoServiceInterface $seoService): View
    {
        $posts = Post::paginate(10);
        $meta  = $seoService->getBlogIndexMetaTags();
        $data  = array_merge($meta, ['posts' => $posts, 'meta' => $meta]);

        return view('blog.posts.index', $data);
    }

    public function show(SeoServiceInterface $seoService, string $slug): View
    {
        $post        = Post::where('slug', $slug)->firstOrFail();
        $recentPosts = Post::where('id', '!=', $post->id)
                           ->orderBy('created_at', 'desc')
                           ->take(5)
                           ->get();
        $meta        = $seoService->getPostMetaTags($post);
        $data        = array_merge($meta, ['post' => $post, 'recentPosts' => $recentPosts]);

        return view('blog.posts.show', $data);
    }


    // -------------------------- ADMIN ----------------------------------------------
    public function adminIndex(): View
    {
        $posts = Post::paginate(10);

        return view('admin.blog.posts.index', ['posts' => $posts]);
    }

    public function adminShow(string $slug): View
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        return view('admin.blog.posts.show', ['post' => $post]);
    }

    public function create(): View
    {
        return view('admin.blog.posts.create');
    }

    public function store(StorePostRequest $request, FileServiceInterface $fileService): RedirectResponse
    {
        $validated         = $request->validated();
        $slug              = Str::slug($validated['title']);
        $validated['slug'] = $slug;
        $post              = Post::create($validated);

        if ($request->hasFile('post_image') && $request->file('post_image')->isValid()) {
            $fileService->uploadPostImage($post);
        }

        return redirect()->route('sections.create', ['postId' => $post->id]);
    }

    public function edit(int $id): View
    {
        $post = Post::findOrFail($id);

        return view('admin.blog.posts.edit', ['post' => $post]);
    }

    public function creteConclusion(int $id): View
    {
        $post = Post::findOrFail($id);

        return view('admin.blog.posts.create_conclusion', ['post' => $post]);
    }

    public function update(
        UpdatePostRequest    $request,
        FileServiceInterface $fileService
    ): RedirectResponse
    {
        $validated = $request->validated();
        $post      = Post::findOrFail($validated['id']);
        $post->update($validated);

        if ($request->hasFile('post_image') && $request->file('post_image')->isValid()) {
            $fileService->uploadPostImage($post);
        }

        return redirect()->route('admin.posts');
    }

    public function storeConclusion(StorePostConclusionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $post      = Post::findOrFail($validated['id']);
        $post->update($validated);

        return redirect()->route('blog.posts.show', ['slug' => $post->slug]);
    }

    public function delete(int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        $post->sections()->delete();
        $post->delete();

        return redirect()->route('blog.posts.index');
    }
}
