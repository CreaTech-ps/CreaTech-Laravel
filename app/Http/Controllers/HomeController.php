<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactRequest;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Work;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    private const CACHE_TTL = 3600;

    /**
     * Display the home page
     */
    public function index()
    {
        $homeSettings = Cache::remember('settings.home', self::CACHE_TTL, fn () => Setting::getByGroup('home')->all());
        $bannerSettings = Cache::remember('settings.banner', self::CACHE_TTL, fn () => Setting::getByGroup('banner')->all());
        $faqJson = Setting::getCachedValue('faq_items', '[]');
        $faqs = json_decode($faqJson, true) ?? [];

        $services = Cache::remember('services.active', self::CACHE_TTL, fn () => Service::getActive());
        $sections = Cache::remember('sections.with_works', self::CACHE_TTL, function () {
            return Section::with(['works' => function ($query) {
                $query->where('is_active', true)->orderBy('order');
            }])->where('is_active', true)->orderBy('order')->get();
        });
        $works = Cache::remember('works.active', self::CACHE_TTL, fn () => Work::getActive());

        return view('index', compact('homeSettings', 'bannerSettings', 'faqs', 'services', 'works', 'sections'));
    }

    /**
     * Display the works page
     */
    public function works()
    {
        $sections = Cache::remember('sections.with_works', self::CACHE_TTL, function () {
            return Section::with(['works' => function ($query) {
                $query->where('is_active', true)->orderBy('order');
            }])->where('is_active', true)->orderBy('order')->get();
        });

        return view('works', compact('sections'));
    }

    /**
     * Store contact request
     */
    public function storeContact(StoreContactRequest $request): JsonResponse|RedirectResponse
    {
        $contactRequest = ContactRequest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->company ?? 'طلب تواصل',
            'message' => $request->message,
            'status' => 'new',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.',
                'data' => $contactRequest,
            ]);
        }

        return redirect()->back()->with('success', 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.');
    }
}
