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

        return back()->with('success', 'Thanks! Latchline will follow up within one business day.');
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
            'home-safety-audit' => [
                'title' => 'Home Safety Audit',
                'summary' => 'Room-by-room hazard mapping with prioritized recommendations.',
                'body' => 'Latchline walks kitchens, stairs, and living rooms so parents buy hardware that matches actual risk.',
                'image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=80',
            ],
            'stair-gate-install' => [
                'title' => 'Stair Gate Install',
                'summary' => 'Pressure and hardware-mount gates with measured openings.',
                'body' => 'Gate installs document mount type and wall notes for renters and owners.',
                'image' => 'https://images.unsplash.com/photo-1484101403633-562f8917211b?auto=format&fit=crop&w=1600&q=80',
            ],
            'cabinet-hardware' => [
                'title' => 'Cabinet Hardware',
                'summary' => 'Latches and locks for kitchens, baths, and cleaning closets.',
                'body' => 'Hardware kits pull from inventory with room labels on the job.',
                'image' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80',
            ],
            'furniture-anchoring' => [
                'title' => 'Furniture Anchoring',
                'summary' => 'Tip-over prevention for dressers, TVs, and bookcases.',
                'body' => 'Anchoring visits include wall type notes so hardware choices are honest.',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80',
            ],
            'outlet-cord-kit' => [
                'title' => 'Outlet & Cord Kit',
                'summary' => 'Outlet covers, cord managers, and power-strip barriers.',
                'body' => 'Kits stage common living-room and nursery electrical hazards.',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
            ],
            'toddler-follow-up' => [
                'title' => 'Toddler Follow-Up',
                'summary' => 'Revisit after mobility leaps change what is reachable.',
                'body' => 'Follow-ups catch new hazards after climbers outgrow the first install.',
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
