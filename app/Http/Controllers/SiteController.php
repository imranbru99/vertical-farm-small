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

        return back()->with('success', 'Thanks! Tierlight will follow up within one business day.');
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
            'leafy-rack' => [
                'title' => 'Leafy Greens Rack Cycle',
                'summary' => 'Multi-tier lettuce and salad mixes on scheduled LED recipes.',
                'body' => 'Tierlight assigns tray slots by crop so harvest nights match kitchen standing orders.',
                'image' => 'https://images.unsplash.com/photo-1605812860427-4024433a70fd?auto=format&fit=crop&w=1600&q=80',
            ],
            'herb-tier' => [
                'title' => 'Herb Tier Cycle',
                'summary' => 'Basil and specialty herbs on dedicated upper tiers.',
                'body' => 'Herb tiers use separate light recipes so garnish crops do not share a suboptimal spectrum.',
                'image' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1600&q=80',
            ],
            'kitchen-sample' => [
                'title' => 'Kitchen Sample',
                'summary' => 'Small tasting packs before locking a weekly drop.',
                'body' => 'Samples include cut notes and suggested plate uses for purchasing approval.',
                'image' => 'https://images.unsplash.com/photo-1461354464878-ad924f0bd850?auto=format&fit=crop&w=1600&q=80',
            ],
            'neighborhood-drop' => [
                'title' => 'Neighborhood Drop',
                'summary' => 'Near-west and near-north kitchen drops on fixed windows.',
                'body' => 'Routes batch by neighborhood so greens spend less time in transit.',
                'image' => 'https://images.unsplash.com/photo-1523348835320-1e3e5b4c4b0f?auto=format&fit=crop&w=1600&q=80',
            ],
            'rack-commission' => [
                'title' => 'Rack Commissioning',
                'summary' => 'Install and first-cycle support for partner micro-rooms.',
                'body' => 'Commissioning covers tray maps, LED baselines, and first harvest documentation.',
                'image' => 'https://images.unsplash.com/photo-1592982537447-7440770cbfc9?auto=format&fit=crop&w=1600&q=80',
            ],
            'led-recipe' => [
                'title' => 'LED Recipe Tune',
                'summary' => 'Spectrum and photoperiod adjustments by crop tier.',
                'body' => 'Recipe tunes are logged on the job so future cycles start from a known baseline.',
                'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
