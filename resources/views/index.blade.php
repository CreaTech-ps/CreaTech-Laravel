@extends('layout')

@section('title', 'CreaTech - للحلول الإبداعية الذكية')
@section('meta_description', 'نحول الأفكار إلى حلول برمجية وتصميمية مبتكرة تعكس هوية علامتك التجارية. تطوير مواقع وتطبيقات، هوية بصرية، وتصوير احترافي - CreaTech.')

@section('content')
<main class="relative overflow-x-hidden">
  <div class="fixed inset-0 pointer-events-none z-0">
    <div class="absolute top-[10%] left-[5%] w-[400px] h-[400px] bg-primary/5 dark:bg-primary/10 rounded-full blur-[100px] animate-blob"></div>
    <div class="absolute bottom-[20%] right-[5%] w-[500px] h-[500px] bg-secondary/5 dark:bg-secondary/10 rounded-full blur-[120px] animate-blob" style="animation-delay: 3s;"></div>
  </div>

  <!-- ================= HERO ================= -->
  <section class="relative pb-32 z-10 overflow-hidden" style="background: url(assets/img/home-bg.webp) center/cover no-repeat; z-index: 1;">
    <div class="container mx-auto max-w-[1200px] px-6">
      <div class="flex flex-wrap items-center justify-center lg:justify-between">

        <div class="w-full lg:w-7/12 order-2 lg:order-1 text-center lg:text-right mt-12 lg:mt-0">
          <div
            class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-secondary/10 border border-secondary/20 text-secondary text-xs font-bold tracking-widest uppercase mb-8">
            <span>CreaTech - للحلول الإبداعية الذكية</span>
          </div>

          <h1
            class="text-4xl md:text-6xl font-black leading-tight tracking-tight text-primary dark:text-white">
            مرحباً بك في <span class="text-secondary">CreaTech</span>
          </h1>

          <p
            class="mt-6 text-lg md:text-xl text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl lg:ml-0 mx-auto">
            نحول الأفكار إلى حلول برمجية و تصميمية مبتكرة تعكس هوية علامتك التجارية.
          </p>

          <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4 mt-10">
            <!-- WhatsApp Floating Button -->

            @if(!empty($whatsappNumber))
            <a href="{{ $whatsappUrl }}"
              class="bg-primary text-white px-10 py-4 rounded-xl text-lg font-bold shadow-xl shadow-primary/20 hover:shadow-primary/40 transition-all hover:-translate-y-1 text-center">
              تواصل معنا
            </a>
            @endif

            <a href="#work">
              <button
                class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-primary dark:text-white px-10 py-4 rounded-xl text-lg font-bold hover:bg-slate-50 transition-all hover:-translate-y-1">
                شاهد أعمالنا
              </button>
            </a>
          </div>
        </div>

        <div class="w-full lg:w-4/12 order-1 lg:order-2 flex justify-center items-center">
          <div class="relative home-image-wrapper">
            <div class="floating-icon icon-settings absolute z-20">
              <img src="assets/img/settings.webp" alt="settings" class="w-16 h-16"
                loading="lazy">
            </div>
            <div class="floating-icon icon-drone absolute z-20">
              <img src="assets/img/drone.webp" alt="drone" class="w-16 h-16" loading="lazy">
            </div>
            <div class="floating-icon icon-play absolute z-20">
              <img src="assets/img/play.webp" alt="play" class="w-16 h-16" loading="lazy">
            </div>
            <div class="floating-icon icon-brush absolute z-20">
              <img src="assets/img/brush.webp" alt="brush" class="w-16 h-16" loading="lazy">
            </div>

            <img src="assets/img/robot.webp" alt="CreaTech Robot"
              class="robot-img w-[280px] md:w-[360px] relative z-10" loading="lazy">

            <div class="absolute inset-0 bg-secondary/5 rounded-full blur-3xl -z-0 transform scale-150">
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- ================= bAnnER ================= -->
  <section class="relative mx-auto max-w-[1200px] px-6 pb-24 z-10 py-24">
    <div
      class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-l from-primary to-indigo-900 p-8 md:p-16 shadow-2xl group">
      <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-10">
        <div class="text-center lg:text-right">
          <span
            class="inline-block px-4 py-1 rounded-full bg-secondary/20 text-secondary text-sm font-bold mb-6 border border-secondary/30">عرض
            خاص لعام 2026</span>
          <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">احصل على هوية بصرية متكاملة بخصم 20%
          </h2>
          <p class="text-slate-200 text-lg max-w-xl">استثمر في مستقبل علامتك التجارية اليوم مع باقة CreaTech
            المتكاملة للتصميم والبرمجة.</p>
        </div>
        @if(!empty($whatsappNumber))
        <a href="{{ $whatsappUrl }}">
          <button
            class="whitespace-nowrap bg-secondary text-primary px-10 py-5 rounded-2xl font-bold text-xl hover:bg-white transition-all shadow-xl hover:scale-105 active:scale-95">
            احجز استشارتك الآن
          </button>
        </a>
        @endif
      </div>
      <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-secondary/10 rounded-full blur-3xl"></div>
      <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 blur-3xl"></div>
    </div>
  </section>
  <!-- ================= SERVICES ================= -->
  <section class="relative py-20 md:py-32 bg-slate-50/50 dark:bg-slate-900/30 border-y border-border-light dark:border-border-dark/20 z-10" id="services" dir="rtl">
    <div class="mx-auto max-w-[1200px] px-6">

      <div class="flex flex-col md:flex-row justify-between items-end mb-12 md:mb-20 gap-8">
        <div class="max-w-xl">
          <div class="flex items-center gap-3 text-secondary font-bold mb-4">
            <span class="w-12 h-1 bg-secondary rounded-full"></span>
            <span>خدماتنا المتميزة</span>
          </div>
          <h2 class="text-3xl md:text-5xl font-bold leading-tight text-primary dark:text-white">
            نبتكر حلولاً تتجاوز التوقعات
          </h2>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 items-start">

        @forelse($services as $service)
        <div x-data="{ expanded: false }"
          class="group relative bg-white dark:bg-card-dark border border-border-light dark:border-border-dark p-6 md:p-10 rounded-3xl hover:border-secondary transition-all duration-500 shadow-sm hover:shadow-2xl hover:shadow-secondary/5 h-fit">

          <div class="w-14 h-14 md:w-16 md:h-16 bg-primary/5 dark:bg-primary/20 rounded-2xl p-2 flex items-center justify-center text-primary dark:text-secondary mb-6 md:mb-8 group-hover:bg-secondary group-hover:text-white transition-all duration-300">
            @if($service->icon)
            @if(str_contains($service->icon, '<i') || str_contains($service->icon, 'fa-'))
              {!! $service->icon !!}
              @else
              <span class="material-symbols-outlined text-3xl md:text-4xl">
                {{ $service->icon }}
              </span>
              @endif
              @endif
          </div>

          <h4 class="text-xl md:text-2xl font-bold mb-4 text-primary dark:text-white">
            {{ $service->title }}
          </h4>

          <div class="relative overflow-hidden">
            <div x-show="!expanded"
              class="text-slate-500 dark:text-slate-400 leading-relaxed line-clamp-1">
              {{ $service->description }}
            </div>

            <div x-show="expanded" x-collapse x-cloak>
              <p class="text-slate-500 dark:text-slate-400 leading-relaxed">
                {{ $service->description }}
              </p>
            </div>
          </div>

          <button @click="expanded = !expanded"
            class="mt-6 text-secondary font-bold flex items-center gap-2 text-sm group/link outline-none focus:ring-0">
            <span x-text="expanded ? 'عرض أقل' : 'اكتشف المزيد'"></span>
            <span class="material-symbols-outlined text-lg transition-transform duration-500"
              :class="expanded ? 'rotate-180' : 'group-hover/link:-translate-x-2'">
              expand_more
            </span>
          </button>
        </div>
        @empty
        <div class="col-span-full text-center py-10">
          <p class="text-slate-500">لا توجد خدمات متاحة حالياً</p>
        </div>
        @endforelse

      </div>
    </div>
  </section>

  <style>
    /* لمنع حدوث "قفزة" في النص عند التحميل */
    [x-cloak] {
      display: none !important;
    }

    /* تنعيم حركة الشبكة عند تغير الارتفاع */
    .grid {
      transition: all 0.5s ease-in-out;
    }
  </style>
  <!-- ================= PORTFOLIO ================= -->
  <section class="relative py-32 z-10" id="work"
    x-data="{ selected: 'all', limit: 3 }">
    <div class="mx-auto max-w-[1200px] px-6">

      <div class="text-center mb-20">
        <h2 class="text-4xl md:text-5xl font-bold mb-6 text-primary dark:text-white">معرض أعمالنا</h2>
        <div class="w-24 h-1.5 bg-secondary mx-auto mb-10 rounded-full"></div>

        <div class="flex flex-wrap justify-center gap-4">
          <button
            @click="selected = 'all'; limit = 3"
            :class="selected === 'all' ? 'bg-primary text-white' : 'bg-white dark:bg-card-dark text-slate-600 dark:text-slate-300'"
            class="px-8 py-2.5 rounded-full font-bold shadow-lg transition-all border border-transparent hover:border-secondary">
            الكل
          </button>

          @foreach($sections as $section)
          <button
            @click="selected = '{{ $section->name }}'; limit = 3"
            :class="selected === '{{ $section->name }}' ? 'bg-primary text-white' : 'bg-white dark:bg-card-dark text-slate-600 dark:text-slate-300'"
            class="px-8 py-2.5 rounded-full font-bold shadow-lg transition-all border border-border-light dark:border-border-dark hover:border-secondary">
            {{ $section->name }}
          </button>
          @endforeach
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @php $workItemIndex = 0; $totalWorksCount = 0; @endphp
        @foreach($sections as $section)
          @foreach($section->works as $work)
            @php $totalWorksCount++; $workItemIndex++; @endphp
        <div
          x-show="selected === 'all' ? ($el.getAttribute('data-index') <= limit) : ($el.getAttribute('data-section') === selected)"
          data-index="{{ $workItemIndex }}"
          data-section="{{ $section->name }}"
          class="portfolio-item group relative overflow-hidden rounded-[2rem] aspect-[4/5] shadow-xl bg-slate-200 transition-all duration-500"
          x-transition:enter="transition ease-out duration-300"
          x-transition:enter-start="opacity-0 transform scale-90"
          x-transition:enter-end="opacity-100 transform scale-100">

          <img alt="{{ $work->title }}"
            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
            src="{{ $work->image ? asset($work->image_path) : asset('assets/images/work1.jpg') }}"
            loading="lazy" />

          <div class="portfolio-overlay absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-10">
            <span class="text-secondary font-bold mb-2 translate-y-4 group-hover:translate-y-0 transition-transform">
              {{ $work->title }}
            </span>
            <h4 class="text-2xl font-bold text-white mb-6 translate-y-4 group-hover:translate-y-0 transition-transform delay-75">
              {{ $work->description }}
            </h4>
            <a class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-primary self-start hover:bg-secondary hover:text-white transition-all transform hover:rotate-12" href="#">
              <span class="material-symbols-outlined">arrow_outward</span>
            </a>
          </div>
        </div>
          @endforeach
        @endforeach
      </div>

      <div class="mt-20 text-center" x-show="selected === 'all' && limit < {{ $totalWorksCount }}">
        <button
          @click="limit += 3"
          class="group inline-flex items-center gap-4 px-12 py-5 rounded-full border-2 border-primary/10 dark:border-white/10 text-primary dark:text-white font-bold hover:bg-primary hover:text-white transition-all">
          عرض المزيد
          <span class="material-symbols-outlined group-hover:-translate-x-2 transition-transform">arrow_back</span>
        </button>
      </div>

    </div>
  </section>

  <!-- ================= FAQ ================= -->
  <section class="relative py-32 bg-secondary/5 dark:bg-slate-900/50 z-10" id="faq">
    <div class="mx-auto max-w-[800px] px-6">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold mb-4 text-primary dark:text-white">الأسئلة الشائعة</h2>
        <p class="text-slate-500 dark:text-slate-400">نحن هنا للإجابة على جميع استفساراتك حول كيفية العمل مع
          CreaTech.</p>
      </div>
      <div class="space-y-4">
        @forelse($faqs as $index => $faq)
        <details
          class="faq-item group bg-white dark:bg-card-dark border border-border-light dark:border-border-dark rounded-2xl transition-all shadow-sm">
          <summary class="flex items-center justify-between p-7 cursor-pointer list-none outline-none">
            <h4 class="text-xl font-bold text-primary dark:text-white">{{ $faq['question'] ?? 'سؤال' }}
            </h4>
            <span
              class="faq-icon material-symbols-outlined text-secondary transition-transform duration-300">expand_circle_down</span>
          </summary>
          <div
            class="px-7 pb-7 text-slate-600 dark:text-slate-400 leading-relaxed border-t border-slate-50 dark:border-border-dark pt-5">
            {{ $faq['answer'] ?? 'إجابة' }}
          </div>
        </details>
        @empty
        <div class="mb-2">
          <p class="text-center">لا توجد أسئلة شائعة متاحة حالياً</p>
        </div>
        @endforelse
      </div>
    </div>
  </section>
  <!-- ================= COnTACT US ================= -->
  <section class="relative py-32 z-10" id="contact">
    <div class="mx-auto max-w-[1200px] px-6">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
        <div>
          <h2 class="text-5xl font-bold mb-8 text-primary dark:text-white leading-tight">جاهز لتحويل <span
              class="text-secondary">فكرتك</span> إلى واقع؟</h2>
          <p class="text-lg text-slate-600 dark:text-slate-400 mb-12">نحن متحمسون لسماع أفكارك وتقديم
            الخبرة اللازمة لتحقيقها. تواصل معنا اليوم ودعنا نبدأ رحلة النجاح معاً.</p>
          <div class="space-y-8">
            <div class="flex items-start gap-6 group">
              <div
                class="w-14 h-14 bg-secondary/10 rounded-2xl flex items-center justify-center text-secondary flex-shrink-0 group-hover:bg-secondary group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-3xl">alternate_email</span>
              </div>
              <div>
                <h5 class="font-bold text-xl mb-1 text-primary dark:text-white">البريد الإلكتروني
                </h5>
                <p class="text-slate-500 dark:text-slate-400">info@createch.ps</p>
              </div>
            </div>
          </div>
          <div class="flex gap-5 flex items-center justify-center" style="margin-top: 64px;">
            @if(!empty($socialSettings['linkedin'] ?? null))
            <a class="w-12 h-12 bg-card-dark border border-border-dark rounded-xl flex items-center justify-center hover:bg-secondary hover:text-primary transition-all text-sm font-bold shadow-lg"
              href="{{$socialSettings['linkedin']}}">In</a>
            @endif
            @if(!empty($socialSettings['twitter']))
            <a class="w-12 h-12 bg-card-dark border border-border-dark rounded-xl flex items-center justify-center hover:bg-secondary hover:text-primary transition-all text-sm font-bold shadow-lg"
              href="{{$socialSettings['twitter']}}">X</a>
            @endif
            @if(!empty($socialSettings['instagram']))
            <a class="w-12 h-12 bg-card-dark border border-border-dark rounded-xl flex items-center justify-center hover:bg-secondary hover:text-primary transition-all text-sm font-bold shadow-lg"
              href="{{$socialSettings['instagram']}}">Ig</a>
            @endif
            @if(!empty($socialSettings['whatsapp']))
            <a class="w-12 h-12 bg-card-dark border border-border-dark rounded-xl flex items-center justify-center hover:bg-secondary hover:text-primary transition-all text-sm font-bold shadow-lg"
              href="{{ $whatsappUrl }}">WA</a>
            @endif
            @if(!empty($socialSettings['facebook']))
            <a class="w-12 h-12 bg-card-dark border border-border-dark rounded-xl flex items-center justify-center hover:bg-secondary hover:text-primary transition-all text-sm font-bold shadow-lg"
              href="{{$socialSettings['facebook']}}">F</a>
            @endif
            @if(!empty($socialSettings['youtube']))
            <a class="w-12 h-12 bg-card-dark border border-border-dark rounded-xl flex items-center justify-center hover:bg-secondary hover:text-primary transition-all text-sm font-bold shadow-lg"
              href="{{$socialSettings['youtube']}}">YT</a>
            @endif
            @if(!empty($socialSettings['tiktok']))
            <a class="w-12 h-12 bg-card-dark border border-border-dark rounded-xl flex items-center justify-center hover:bg-secondary hover:text-primary transition-all text-sm font-bold shadow-lg"
              href="{{$socialSettings['tiktok']}}">TI</a>
            @endif
            @if(!empty($socialSettings['snapchat']))
            <a class="w-12 h-12 bg-card-dark border border-border-dark rounded-xl flex items-center justify-center hover:bg-secondary hover:text-primary transition-all text-sm font-bold shadow-lg"
              href="{{$socialSettings['snapchat']}}">Sn</a>
            @endif
          </div>
        </div>
        <div class="relative">
          @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-secondary/10 border border-secondary/30 text-secondary font-bold text-center">
              {{ session('success') }}
            </div>
          @endif
          @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm">
              <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          <div
            class="relative bg-white dark:bg-card-dark p-10 md:p-14 rounded-[2.5rem] border border-border-light dark:border-border-dark shadow-2xl">
            <form class="space-y-6" action="{{ route('contact.store') }}" method="POST">
              @csrf
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                  <label
                    class="text-sm font-bold text-slate-600 dark:text-slate-300">الاسم</label>
                  <input
                    class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-xl px-5 py-4 focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-all dark:text-white"
                    name="name" value="{{ old('name') }}" placeholder="عبدالله علي" type="text" required />
                </div>
                <div class="space-y-2">
                  <label
                    class="text-sm font-bold text-slate-600 dark:text-slate-300">البريد</label>
                  <input
                    class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-xl px-5 py-4 focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-all dark:text-white"
                    name="email" value="{{ old('email') }}" placeholder="example@mail.com" type="email" required />
                </div>
              </div>
              <div class="space-y-2">
                <label class="text-sm font-bold text-slate-600 dark:text-slate-300">الخدمة
                  المطلوبة</label>
                <select
                  name="company"
                  class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-xl px-5 py-4 focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-all dark:text-white">
                  <option value="">اختر الخدمة</option>
                  @foreach($services as $service)
                    <option value="{{ $service->title }}" {{ old('company') === $service->title ? 'selected' : '' }}>{{ $service->title }}</option>
                  @endforeach
                  <option value="أخرى" {{ old('company') === 'أخرى' ? 'selected' : '' }}>أخرى</option>
                </select>
              </div>
              <div class="space-y-2">
                <label class="text-sm font-bold text-slate-600 dark:text-slate-300">رقم الهاتف</label>
                <input
                  class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-xl px-5 py-4 focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-all dark:text-white"
                  name="phone" value="{{ old('phone') }}" placeholder="05xxxxxxxx" type="tel" />
              </div>
              <div class="space-y-2">
                <label class="text-sm font-bold text-slate-600 dark:text-slate-300">تفاصيل
                  المشروع</label>
                <textarea
                  class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-xl px-5 py-4 focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-all resize-none dark:text-white"
                  name="message" placeholder="اشرح لنا فكرتك باختصار..." rows="4" required>{{ old('message') }}</textarea>
              </div>
              <button
                class="w-full bg-primary text-white font-bold py-5 rounded-xl hover:bg-primary/90 transition-all shadow-xl shadow-primary/20 hover:scale-[1.02] active:scale-[0.98]"
                type="submit">إرسال
                الرسالة</button>
            </form>
          </div>
          <div class="absolute -top-10 -right-10 w-40 h-40 bg-secondary/10 rounded-full blur-3xl -z-10">
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection