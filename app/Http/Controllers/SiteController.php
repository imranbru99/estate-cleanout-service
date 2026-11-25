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

        return back()->with('success', 'Thanks! Oakmere will follow up within one business day.');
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
            'full-estate-cleanout' => [
                'title' => 'Full Estate Cleanout',
                'summary' => 'Room-by-room clearing with keep, donate, recycle, and haul lanes for whole homes.',
                'body' => 'Oakmere stages every floor with your decision-maker present or on call. Furniture, clothing, kitchenware, and garage contents are sorted before trucks load. We leave broom-clean rooms ready for listing photos, renovations, or the next chapter.',
                'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80',
            ],
            'probate-property-clearing' => [
                'title' => 'Probate Property Clearing',
                'summary' => 'Documented clears that help trustees, attorneys, and heirs meet court and listing timelines.',
                'body' => 'Probate properties need calm crews and clear records. We photograph stages on request, isolate personal papers and valuables for the estate contact, and coordinate multi-day schedules when access is limited. Finish reports help property managers turn keys faster.',
                'image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1600&q=80',
            ],
            'senior-downsizing' => [
                'title' => 'Senior Downsizing',
                'summary' => 'Patient sorting for moves into smaller homes, apartments, and care communities.',
                'body' => 'Downsizing is emotional work. Oakmere crews move at the family’s pace, protect floors and walls, and help identify donation-worthy pieces. We can sequence rooms so living spaces stay usable until move day.',
                'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80',
            ],
            'donation-auction-coordination' => [
                'title' => 'Donation & Auction Coordination',
                'summary' => 'Routing usable goods to charities, consignors, and estate sale partners.',
                'body' => 'Not everything belongs in a transfer station. We separate donation-ready furniture and household goods, arrange pickups with local nonprofits when available, and flag higher-value items for estate sale or auction partners named by the family.',
                'image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1600&q=80',
            ],
            'light-demo-debris-haul' => [
                'title' => 'Light Demo & Debris Haul',
                'summary' => 'Post-cleanout debris, leftover remodel scrap, and shed tear-downs staged for haul-off.',
                'body' => 'After rooms are emptied, leftover debris and light demo piles still block listings. Oakmere loads bagged waste, broken fixtures, and shed contents, then invoices against the estate job in our ERP so trustees see one clear total.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'sensitive-soft-cleanout' => [
                'title' => 'Sensitive Soft Cleanout',
                'summary' => 'Discreet, paced clearing for cluttered homes that need extra care and privacy.',
                'body' => 'Some properties need smaller crews, closed trucks, and no judgment. We work room by room, bag biohazard-adjacent trash appropriately for facilities, and keep communication with one designated contact. Soft cleanouts pair with our sort-first process so nothing meaningful is lost in the rush.',
                'image' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
