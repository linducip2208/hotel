<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsPageController extends Controller
{
    public function index()
    {
        $pages = CmsPage::where('property_id', app('current_property')->id)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('panel.cms.index', compact('pages'));
    }

    public function create()
    {
        return view('panel.cms.edit', ['page' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $page = CmsPage::create(array_merge($data, [
            'property_id' => app('current_property')->id,
            'slug' => $this->uniqueSlug($data['slug'] ?? Str::slug($data['title'])),
        ]));

        return redirect()->route('panel.cms.index')->with('success', 'Halaman dibuat.');
    }

    public function edit($id)
    {
        $page = CmsPage::where('property_id', app('current_property')->id)->findOrFail($id);

        return view('panel.cms.edit', compact('page'));
    }

    public function update(Request $request, $id)
    {
        $page = CmsPage::where('property_id', app('current_property')->id)->findOrFail($id);

        $data = $this->validateData($request);

        if (($data['slug'] ?? null) && $data['slug'] !== $page->slug) {
            $data['slug'] = $this->uniqueSlug($data['slug'], $page->id);
        } else {
            unset($data['slug']);
        }

        $page->update($data);

        return redirect()->route('panel.cms.index')->with('success', 'Halaman diperbarui.');
    }

    public function destroy($id)
    {
        $page = CmsPage::where('property_id', app('current_property')->id)->findOrFail($id);
        $page->delete();

        return back()->with('success', 'Halaman dihapus.');
    }

    protected function validateData(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191|alpha_dash',
            'meta_title' => 'nullable|string|max:191',
            'meta_description' => 'nullable|string|max:300',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'is_published' => 'boolean',
            'show_in_footer' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $data['content'] = $this->sanitizeHtml($data['content']);

        return $data;
    }

    protected function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug) ?: 'page';
        $candidate = $base;
        $i = 1;

        while (CmsPage::where('slug', $candidate)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$i++;
        }

        return $candidate;
    }

    /**
     * Sanitize rich-text HTML on write so `{!! $page->content !!}` in the
     * public view can never emit stored XSS. See BlogController for rationale.
     */
    private function sanitizeHtml(string $html): string
    {
        $html = preg_replace('/<(script|style|iframe|object|embed|form|input|button|select|textarea|link|meta|base)[^>]*>.*?<\/\1\s*>/is', '', $html);

        $allowed = '<p><br><b><strong><i><em><u><ul><ol><li><h1><h2><h3><h4><a><img><table><thead><tbody><tr><td><th><blockquote><pre><code>';
        $html = strip_tags($html, $allowed);

        $html = preg_replace('/\s+on[a-zA-Z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', (string) $html);
        $html = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', (string) $html);
        $html = preg_replace('/((?:href|src)\s*=\s*["\']\s*)(javascript|vbscript|data\s*:\s*text\/html)[^"\']*/i', '$1#', (string) $html);

        return $html;
    }
}
