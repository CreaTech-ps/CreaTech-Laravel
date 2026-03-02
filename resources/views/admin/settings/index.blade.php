@extends('admin.layout')

@section('title', 'الإعدادات')
@section('page-title', 'الإعدادات')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection

@section('content')
<div class="card">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        <h3 style="color: var(--main-color); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #f0f0f0;">إعدادات الصفحة الرئيسية</h3>

        <div class="form-group">
            <label for="home_title">عنوان الصفحة الرئيسية</label>
            <input type="text" id="home_title" name="home[title]" class="form-control" value="{{ $homeSettings['title'] ?? '' }}">
        </div>

        <div class="form-group">
            <label for="home_subtitle">العنوان الفرعي</label>
            <input type="text" id="home_subtitle" name="home[subtitle]" class="form-control" value="{{ $homeSettings['subtitle'] ?? '' }}">
        </div>

        <div class="form-group">
            <label for="home_description">الوصف</label>
            <textarea id="home_description" name="home[description]" class="form-control" rows="4">{{ $homeSettings['description'] ?? '' }}</textarea>
        </div>

        <h3 style="color: var(--main-color); margin: 30px 0 20px 0; padding-top: 20px; border-top: 2px solid #f0f0f0;">إعدادات البانر</h3>

        <div class="form-group">
            <label for="banner_title">عنوان البانر</label>
            <input type="text" id="banner_title" name="banner[title]" class="form-control" value="{{ $bannerSettings['title'] ?? '' }}">
        </div>

        <div class="form-group">
            <label for="banner_subtitle">العنوان الفرعي للبانر</label>
            <input type="text" id="banner_subtitle" name="banner[subtitle]" class="form-control" value="{{ $bannerSettings['subtitle'] ?? '' }}">
        </div>

        <div class="form-group">
            <label for="banner_button_text">نص زر البانر</label>
            <input type="text" id="banner_button_text" name="banner[button_text]" class="form-control" value="{{ $bannerSettings['button_text'] ?? '' }}">
        </div>

        <h3 style="color: var(--main-color); margin: 30px 0 20px 0; padding-top: 20px; border-top: 2px solid #f0f0f0;">روابط السوشال ميديا</h3>

        <div class="form-group">
            <label for="social_facebook">
                <i class="fab fa-facebook-f" style="color: #1877F2; margin-left: 5px;"></i>
                فيسبوك (Facebook)
            </label>
            <input type="url" id="social_facebook" name="social[facebook]" class="form-control" value="{{ $socialSettings['facebook'] ?? '' }}" placeholder="https://www.facebook.com/yourpage">
        </div>

        <div class="form-group">
            <label for="social_twitter">
                <i class="fab fa-twitter" style="color: #1DA1F2; margin-left: 5px;"></i>
                تويتر (Twitter)
            </label>
            <input type="url" id="social_twitter" name="social[twitter]" class="form-control" value="{{ $socialSettings['twitter'] ?? '' }}" placeholder="https://twitter.com/yourhandle">
        </div>

        <div class="form-group">
            <label for="social_instagram">
                <i class="fab fa-instagram" style="color: #E4405F; margin-left: 5px;"></i>
                إنستغرام (Instagram)
            </label>
            <input type="url" id="social_instagram" name="social[instagram]" class="form-control" value="{{ $socialSettings['instagram'] ?? '' }}" placeholder="https://www.instagram.com/yourpage">
        </div>

        <div class="form-group">
            <label for="social_linkedin">
                <i class="fab fa-linkedin-in" style="color: #0077B5; margin-left: 5px;"></i>
                لينكد إن (LinkedIn)
            </label>
            <input type="url" id="social_linkedin" name="social[linkedin]" class="form-control" value="{{ $socialSettings['linkedin'] ?? '' }}" placeholder="https://www.linkedin.com/company/yourcompany">
        </div>

        <div class="form-group">
            <label for="social_whatsapp">
                <i class="fab fa-whatsapp" style="color: #25D366; margin-left: 5px;"></i>
                واتساب (WhatsApp)
            </label>
            <input type="url" id="social_whatsapp" name="social[whatsapp]" class="form-control" value="{{ $socialSettings['whatsapp'] ?? '' }}" placeholder="https://wa.me/1234567890">
        </div>

        <div class="form-group">
            <label for="social_youtube">
                <i class="fab fa-youtube" style="color: #FF0000; margin-left: 5px;"></i>
                يوتيوب (YouTube)
            </label>
            <input type="url" id="social_youtube" name="social[youtube]" class="form-control" value="{{ $socialSettings['youtube'] ?? '' }}" placeholder="https://www.youtube.com/channel/yourchannel">
        </div>

        <div class="form-group">
            <label for="social_tiktok">
                <i class="fab fa-tiktok" style="color: #000000; margin-left: 5px;"></i>
                تيك توك (TikTok)
            </label>
            <input type="url" id="social_tiktok" name="social[tiktok]" class="form-control" value="{{ $socialSettings['tiktok'] ?? '' }}" placeholder="https://www.tiktok.com/@yourhandle">
        </div>

        <div class="form-group">
            <label for="social_snapchat">
                <i class="fab fa-snapchat" style="color: #FFFC00; margin-left: 5px;"></i>
                سناب شات (Snapchat)
            </label>
            <input type="url" id="social_snapchat" name="social[snapchat]" class="form-control" value="{{ $socialSettings['snapchat'] ?? '' }}" placeholder="https://www.snapchat.com/add/yourhandle">
        </div>

        <h3 style="color: var(--main-color); margin: 30px 0 20px 0; padding-top: 20px; border-top: 2px solid #f0f0f0;">الأسئلة الشائعة (FAQ)</h3>

        <div id="faqs-container">
            @if(count($faqs) > 0)
                @foreach($faqs as $index => $faq)
                    <div class="faq-item" style="border: 1px solid #e0e0e0; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                        <div class="form-group">
                            <label>السؤال</label>
                            <input type="text" name="faqs[{{ $index }}][question]" class="form-control" value="{{ $faq['question'] ?? '' }}" required>
                        </div>
                        <div class="form-group">
                            <label>الإجابة</label>
                            <textarea name="faqs[{{ $index }}][answer]" class="form-control" rows="3" required>{{ $faq['answer'] ?? '' }}</textarea>
                        </div>
                        <button type="button" class="btn btn-danger" onclick="removeFaq(this)" style="padding: 5px 15px; font-size: 12px;">حذف</button>
                    </div>
                @endforeach
            @else
                <div class="faq-item" style="border: 1px solid #e0e0e0; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                    <div class="form-group">
                        <label>السؤال</label>
                        <input type="text" name="faqs[0][question]" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>الإجابة</label>
                        <textarea name="faqs[0][answer]" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="button" class="btn btn-danger" onclick="removeFaq(this)" style="padding: 5px 15px; font-size: 12px;">حذف</button>
                </div>
            @endif
        </div>

        <button type="button" class="btn btn-primary" onclick="addFaq()" style="margin-bottom: 20px;">إضافة سؤال جديد</button>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" class="btn btn-success">حفظ الإعدادات</button>
        </div>
    </form>
</div>

<script>
    let faqIndex = {{ count($faqs) }};

    function addFaq() {
        const container = document.getElementById('faqs-container');
        const faqItem = document.createElement('div');
        faqItem.className = 'faq-item';
        faqItem.style.cssText = 'border: 1px solid #e0e0e0; padding: 15px; margin-bottom: 15px; border-radius: 5px;';
        faqItem.innerHTML = `
            <div class="form-group">
                <label>السؤال</label>
                <input type="text" name="faqs[${faqIndex}][question]" class="form-control" required>
            </div>
            <div class="form-group">
                <label>الإجابة</label>
                <textarea name="faqs[${faqIndex}][answer]" class="form-control" rows="3" required></textarea>
            </div>
            <button type="button" class="btn btn-danger" onclick="removeFaq(this)" style="padding: 5px 15px; font-size: 12px;">حذف</button>
        `;
        container.appendChild(faqItem);
        faqIndex++;
    }

    function removeFaq(button) {
        button.closest('.faq-item').remove();
    }
</script>
@endsection

