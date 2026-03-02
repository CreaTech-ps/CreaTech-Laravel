<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Service;
use App\Models\Work;
use App\Models\Section;
use App\Models\ContactRequest;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    /**
     * Display the home page
     */
    public function index()
    {
      
        // Get settings by groups
        $homeSettings = Setting::getByGroup('home');
        $bannerSettings = Setting::getByGroup('banner');
        // dd($bannerSettings);
        // Get FAQ - can be stored as JSON array in settings
        $faqJson = Setting::getValue('faq_items', '[]');
        $faqs = json_decode($faqJson, true) ?? [];
        
        // Get active services and works
        $services = Service::getActive();
        // dd($services);
        $works = Work::getActive();
        // Get active sections with their works
        $sections = Section::with(['works' => function($query) {
            $query->where('is_active', true)->orderBy('order');
        }])->where('is_active', true)->orderBy('order')->get();
        // dd($services, $works);
        return view('index', compact('homeSettings', 'bannerSettings', 'faqs', 'services', 'works', 'sections'));
    }

    /**
     * Display the works page
     */
    public function works()
    {
        // Get active sections with their works
        $sections = Section::with(['works' => function($query) {
            $query->where('is_active', true)->orderBy('order');
        }])->where('is_active', true)->orderBy('order')->get();
        
        return view('works', compact('sections'));
    }

    /**
     * Store contact request
     */
    public function storeContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $contactRequest = ContactRequest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->company ?? 'طلب تواصل',
            'message' => $request->message,
            'status' => 'new',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.',
            'data' => $contactRequest
        ]);
    }
}
