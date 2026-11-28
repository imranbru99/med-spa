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

        return back()->with('success', 'Thanks! Virelle will follow up within one business day.');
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
            'aesthetic-consult' => [
                'title' => 'Aesthetic Consult',
                'summary' => 'Goals, photo notes, and candidacy review before any treatment day.',
                'body' => 'Virelle charts contraindications so product is never opened on hope.',
                'image' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=1600&q=80',
            ],
            'neuromodulator-visit' => [
                'title' => 'Neuromodulator Visit',
                'summary' => 'Mapped units with lot numbers recorded on the visit note.',
                'body' => 'Neuro visits deduct lot inventory and store unit maps for follow-ups.',
                'image' => 'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?auto=format&fit=crop&w=1600&q=80',
            ],
            'filler-plan' => [
                'title' => 'Filler Plan',
                'summary' => 'Staged syringe plans with review checkpoints between visits.',
                'body' => 'Filler plans include consent fields and product lots on each appointment.',
                'image' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80',
            ],
            'chemical-peel' => [
                'title' => 'Chemical Peel',
                'summary' => 'Peel strength matched to skin history and downtime notes.',
                'body' => 'Peels schedule aftercare reminders and product retail on the same record.',
                'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1600&q=80',
            ],
            'laser-package' => [
                'title' => 'Laser Package',
                'summary' => 'Multi-visit laser blocks with device time booked against rooms.',
                'body' => 'Packages track remaining visits and settings notes from prior sessions.',
                'image' => 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80',
            ],
            'spa-membership' => [
                'title' => 'Spa Membership',
                'summary' => 'Monthly member rates with treatment credits and freeze rules.',
                'body' => 'Memberships renew with reminders so front desk is not guessing balances.',
                'image' => 'https://images.unsplash.com/photo-1560750588-73207b1ef5b6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
