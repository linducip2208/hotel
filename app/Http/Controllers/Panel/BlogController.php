<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Services\Seo\IndexNowService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $posts = BlogPost::with('category')
            ->where('property_id', app('current_property')->id)
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('panel.blog.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::orderBy('name')->get();

        return view('panel.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug',
            'category_id' => 'nullable|exists:blog_categories,id',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        $data['property_id'] = app('current_property')->id;
        $data['author_id'] = auth()->id();

        if ($request->boolean('is_published') && ! $request->filled('published_at')) {
            $data['published_at'] = now();
        }

        $data['content'] = $this->sanitizeHtml($data['content']);

        $post = BlogPost::create($data);

        if ($post->is_published && class_exists(IndexNowService::class)) {
            try {
                (new IndexNowService)->submitSingle(route('blog.show', $post->slug));
            } catch (\Throwable) {
            }
        }

        return redirect()->route('panel.blog.index')->with('success', 'Artikel diterbitkan.');
    }

    public function edit(string $id)
    {
        $post = BlogPost::where('property_id', app('current_property')->id)->findOrFail($id);
        $categories = BlogCategory::orderBy('name')->get();

        return view('panel.blog.create', compact('post', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $post = BlogPost::where('property_id', app('current_property')->id)->findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug,'.$post->id,
            'category_id' => 'nullable|exists:blog_categories,id',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        if ($request->boolean('is_published') && ! $request->filled('published_at')) {
            $data['published_at'] = $post->published_at ?? now();
        }

        if (! $request->boolean('is_published')) {
            $data['published_at'] = null;
        }

        $data['content'] = $this->sanitizeHtml($data['content']);

        $post->update($data);

        if ($post->is_published && class_exists(IndexNowService::class)) {
            try {
                (new IndexNowService)->submitSingle(route('blog.show', $post->slug));
            } catch (\Throwable) {
            }
        }

        return redirect()->route('panel.blog.index')->with('success', 'Artikel diperbarui.');
    }

    public function destroy(string $id)
    {
        $post = BlogPost::where('property_id', app('current_property')->id)->findOrFail($id);
        $post->delete();

        return redirect()->route('panel.blog.index')->with('success', 'Artikel dihapus.');
    }

    /**
     * Sanitize rich-text HTML on write so `{!! $post->content !!}` in the
     * public view can never emit stored XSS (script/iframe/event-handlers,
     * javascript: URIs). Allowlist keeps basic formatting tags only.
     */
    private function sanitizeHtml(string $html): string
    {
        // Drop active content entirely (including inner text like JS payloads).
        $html = preg_replace('/<(script|style|iframe|object|embed|form|input|button|select|textarea|link|meta|base)[^>]*>.*?<\/\1\s*>/is', '', $html);

        $allowed = '<p><br><b><strong><i><em><u><ul><ol><li><h1><h2><h3><h4><a><img><table><thead><tbody><tr><td><th><blockquote><pre><code>';
        $html = strip_tags($html, $allowed);

        // Strip event-handler (onclick=...) and style attributes strip_tags leaves behind.
        $html = preg_replace('/\s+on[a-zA-Z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', (string) $html);
        $html = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', (string) $html);

        // Neutralize javascript:/vbscript:/data:text/html URIs in href/src.
        $html = preg_replace('/((?:href|src)\s*=\s*["\']\s*)(javascript|vbscript|data\s*:\s*text\/html)[^"\']*/i', '$1#', (string) $html);

        return $html;
    }
}
