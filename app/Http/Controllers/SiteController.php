<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Plankwright will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'hardwood-install' => [
                'title' => 'Hardwood Install',
                'summary' => 'Solid hardwood nail-down with acclimation and expansion gaps.',
                'body' => 'Plankwright meters moisture, racks boards, and documents rooms before Minneapolis punch-out.',
                'image' => 'https://images.unsplash.com/photo-1615874959471-d3dcdcbb0f0c?auto=format&fit=crop&w=1600&q=80',
            ],
            'engineered-wood' => [
                'title' => 'Engineered Wood',
                'summary' => 'Glue, nail, or float installs matched to subfloor type.',
                'body' => 'Engineered jobs store method notes and adhesive SKUs on the job card.',
                'image' => 'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1600&q=80',
            ],
            'luxury-vinyl-plank' => [
                'title' => 'Luxury Vinyl Plank',
                'summary' => 'Click-lock and glue LVP with underlayment checks.',
                'body' => 'LVP installs include flatness notes and transition schedules.',
                'image' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1600&q=80',
            ],
            'tile-flooring' => [
                'title' => 'Tile Flooring',
                'summary' => 'Ceramic and porcelain with mortar beds and movement joints.',
                'body' => 'Tile crews log layout lines and grout cures before final walk.',
                'image' => 'https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=1600&q=80',
            ],
            'stair-treads-risers' => [
                'title' => 'Stair Treads & Risers',
                'summary' => 'Matched treads, risers, and nosings for open and closed stairs.',
                'body' => 'Stair packages include template photos and finish schedules.',
                'image' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'subfloor-prep' => [
                'title' => 'Subfloor Prep',
                'summary' => 'Leveling, sistering, and moisture barriers before finish floors.',
                'body' => 'Prep work is invoiced and photographed so finish crews start clean.',
                'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
