<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Work;
use App\Models\Section;
use App\Models\ContactRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Dashboard - عرض لوحة التحكم الرئيسية
     */
    public function dashboard()
    {
        $stats = [
            'services_count' => Service::count(),
            'active_services' => Service::where('is_active', true)->count(),
            'sections_count' => Section::count(),
            'active_sections' => Section::where('is_active', true)->count(),
            'works_count' => Work::count(),
            'active_works' => Work::where('is_active', true)->count(),
            'contact_requests' => ContactRequest::count(),
            'unread_requests' => ContactRequest::getUnreadCount(),
        ];

        $recent_contacts = ContactRequest::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_contacts'));
    }

    // ========== Services Management ==========
    public function services()
    {
        $services = Service::orderBy('order')->orderBy('id')->get();
        return view('admin.services.index', compact('services'));
    }

    public function createService()
    {
        return view('admin.services.create');
    }

    public function storeService(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'title.required' => 'العنوان مطلوب',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.mimes' => 'نوع الصورة يجب أن يكون: jpeg, png, jpg, gif',
            'image.max' => 'حجم الصورة يجب أن يكون أقل من 2MB',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['title', 'description', 'icon', 'order', 'is_active']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $data['order'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        Service::create($data);
        Cache::forget('services.active');

        return redirect()->route('admin.services')->with('success', 'تم إضافة الخدمة بنجاح');
    }

    public function editService($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function updateService(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'title.required' => 'العنوان مطلوب',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.mimes' => 'نوع الصورة يجب أن يكون: jpeg, png, jpg, gif',
            'image.max' => 'حجم الصورة يجب أن يكون أقل من 2MB',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['title', 'description', 'icon', 'order', 'is_active']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $data['order'] ?? 0;

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);
        Cache::forget('services.active');

        return redirect()->route('admin.services')->with('success', 'تم تحديث الخدمة بنجاح');
    }

    public function deleteService($id)
    {
        $service = Service::findOrFail($id);
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();
        Cache::forget('services.active');

        return redirect()->route('admin.services')->with('success', 'تم حذف الخدمة بنجاح');
    }

    // ========== Sections Management ==========
    public function sections()
    {
        $sections = Section::orderBy('order')->orderBy('id')->get();
        return view('admin.sections.index', compact('sections'));
    }

    public function createSection()
    {
        return view('admin.sections.create');
    }

    public function storeSection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'اسم القسم مطلوب',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['name', 'description', 'icon', 'order', 'is_active']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $data['order'] ?? 0;

        Section::create($data);
        Cache::forget('sections.with_works');

        return redirect()->route('admin.sections')->with('success', 'تم إضافة القسم بنجاح');
    }

    public function editSection($id)
    {
        $section = Section::findOrFail($id);
        return view('admin.sections.edit', compact('section'));
    }

    public function updateSection(Request $request, $id)
    {
        $section = Section::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'اسم القسم مطلوب',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['name', 'description', 'icon', 'order', 'is_active']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $data['order'] ?? 0;

        $section->update($data);
        Cache::forget('sections.with_works');

        return redirect()->route('admin.sections')->with('success', 'تم تحديث القسم بنجاح');
    }

    public function deleteSection($id)
    {
        $section = Section::findOrFail($id);
        // Set all works in this section to null
        Work::where('section_id', $section->id)->update(['section_id' => null]);
        $section->delete();
        Cache::forget('sections.with_works');

        return redirect()->route('admin.sections')->with('success', 'تم حذف القسم بنجاح');
    }

    // ========== Works Management ==========
    public function works()
    {
        $works = Work::with('section')->orderBy('order')->orderBy('id')->get();
        return view('admin.works.index', compact('works'));
    }

    public function createWork()
    {
        $sections = Section::where('is_active', true)->orderBy('order')->get();
        return view('admin.works.create', compact('sections'));
    }

    public function storeWork(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'section_id' => 'nullable|exists:sections,id',
        ], [
            'title.required' => 'العنوان مطلوب',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.mimes' => 'نوع الصورة يجب أن يكون: jpeg, png, jpg, gif',
            'image.max' => 'حجم الصورة يجب أن يكون أقل من 2MB',
            'section_id.exists' => 'القسم المحدد غير موجود',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['title', 'description', 'icon', 'order', 'is_active', 'section_id']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $data['order'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('works', 'public');
        }

        Work::create($data);
        Cache::forget('sections.with_works');
        Cache::forget('works.active');

        return redirect()->route('admin.works')->with('success', 'تم إضافة العمل بنجاح');
    }

    public function editWork($id)
    {
        $work = Work::findOrFail($id);
        $sections = Section::where('is_active', true)->orderBy('order')->get();
        return view('admin.works.edit', compact('work', 'sections'));
    }

    public function updateWork(Request $request, $id)
    {
        $work = Work::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'section_id' => 'nullable|exists:sections,id',
        ], [
            'title.required' => 'العنوان مطلوب',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.mimes' => 'نوع الصورة يجب أن يكون: jpeg, png, jpg, gif',
            'image.max' => 'حجم الصورة يجب أن يكون أقل من 2MB',
            'section_id.exists' => 'القسم المحدد غير موجود',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['title', 'description', 'icon', 'order', 'is_active', 'section_id']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $data['order'] ?? 0;

        if ($request->hasFile('image')) {
            if ($work->image) {
                Storage::disk('public')->delete($work->image);
            }
            $data['image'] = $request->file('image')->store('works', 'public');
        }

        $work->update($data);
        Cache::forget('sections.with_works');
        Cache::forget('works.active');

        return redirect()->route('admin.works')->with('success', 'تم تحديث العمل بنجاح');
    }

    public function deleteWork($id)
    {
        $work = Work::findOrFail($id);
        if ($work->image) {
            Storage::disk('public')->delete($work->image);
        }
        $work->delete();
        Cache::forget('sections.with_works');
        Cache::forget('works.active');

        return redirect()->route('admin.works')->with('success', 'تم حذف العمل بنجاح');
    }

    // ========== Contact Requests Management ==========
    public function contacts()
    {
        $contacts = ContactRequest::latest()->paginate(20);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function showContact($id)
    {
        $contact = ContactRequest::findOrFail($id);
        if ($contact->status === 'new') {
            $contact->markAsRead();
        }
        return view('admin.contacts.show', compact('contact'));
    }

    public function deleteContact($id)
    {
        $contact = ContactRequest::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts')->with('success', 'تم حذف الرسالة بنجاح');
    }

    // ========== Settings Management ==========
    public function settings()
    {
        $homeSettings = Setting::getByGroup('home');
        $bannerSettings = Setting::getByGroup('banner');
        $socialSettings = Setting::getByGroup('social');
        $faqJson = Setting::getValue('faq_items', '[]');
        $faqs = json_decode($faqJson, true) ?? [];

        return view('admin.settings.index', compact('homeSettings', 'bannerSettings', 'socialSettings', 'faqs'));
    }

    public function updateSettings(Request $request)
    {
        // Update home settings
        if ($request->has('home')) {
            foreach ($request->home as $key => $value) {
                Setting::setValue($key, $value, 'text', 'home');
            }
        }

        // Update banner settings
        if ($request->has('banner')) {
            foreach ($request->banner as $key => $value) {
                Setting::setValue($key, $value, 'text', 'banner');
            }
        }

        // Update Social Media Links
        if ($request->has('social')) {
            foreach ($request->social as $key => $value) {
                Setting::setValue($key, $value, 'text', 'social');
            }
        }

        // Update FAQ
        if ($request->has('faqs')) {
            $faqs = [];
            foreach ($request->faqs as $faq) {
                if (!empty($faq['question']) && !empty($faq['answer'])) {
                    $faqs[] = $faq;
                }
            }
            Setting::setValue('faq_items', json_encode($faqs, JSON_UNESCAPED_UNICODE), 'json');
        }

        return redirect()->route('admin.settings')->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}
