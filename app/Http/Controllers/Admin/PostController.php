<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Services\AuditService;
use App\Services\ImageUploader;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(private ImageUploader $uploader) {}

    public function index()
    {
        $posts = Post::query()->with('author')->latest('id')->paginate(15);

        return view('admin.posts', ['posts' => $posts, 'type' => request('type', 'post')]);
    }

    public function create()
    {
        return view('admin.post-form', ['post' => new Post(['type' => request('type', 'post'), 'status' => 'draft'])]);
    }

    public function store(PostRequest $request)
    {
        $post = Post::query()->create($this->payload($request, new Post));
        AuditService::log('post.created', $post);

        return redirect()->route('admin.posts.index')->with('success', 'محتوا ذخیره شد.');
    }

    public function edit(Post $post)
    {
        return view('admin.post-form', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post)
    {
        if ($request->hasFile('cover')) {
            $this->uploader->delete($post->cover);
        }
        $post->update($this->payload($request, $post));
        AuditService::log('post.updated', $post);

        return redirect()->route('admin.posts.index')->with('success', 'محتوا به‌روزرسانی شد.');
    }

    public function destroy(Post $post)
    {
        $this->uploader->delete($post->cover);
        $post->delete();
        AuditService::log('post.deleted', $post);

        return back()->with('info', 'محتوا حذف شد.');
    }

    public function upload(Request $request)
    {
        $request->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192']]);

        return response()->json(['url' => media_url($this->uploader->store($request->file('image'), 'posts', [1400, 1400]))]);
    }

    private function payload(PostRequest $request, Post $post): array
    {
        $data = $request->validated();
        if ($request->filled('ingredients_text')) {
            $data['ingredients'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $request->input('ingredients_text')))));
        }
        if ($request->filled('steps_text')) {
            $data['steps'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $request->input('steps_text')))));
        }
        $data['author_id'] = $post->exists ? $post->author_id : $request->user()->id;
        $data['featured'] = $request->boolean('featured');
        $data['tags'] = array_values(array_filter(array_map('trim', preg_split('/[,،]/u', (string) ($data['tags'] ?? '')))));

        if ($data['type'] !== 'recipe') {
            $data['ingredients'] = $data['steps'] = $data['prep_minutes'] = $data['cook_minutes'] = $data['servings'] = null;
        } else {
            $data['ingredients'] = array_values(array_filter($data['ingredients'] ?? [], fn ($v) => trim((string) $v) !== ''));
            $data['steps'] = array_values(array_filter($data['steps'] ?? [], fn ($v) => trim((string) $v) !== ''));
        }

        if (! ($data['excerpt'] ?? null)) {
            $data['excerpt'] = mb_substr(strip_tags((string) ($data['body'] ?? '')), 0, 160);
        }

        if ($data['status'] === 'published' && ! $post->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->uploader->store($request->file('cover'), 'posts', [1400, 900]);
        } else {
            unset($data['cover']);
        }

        return $data;
    }
}
