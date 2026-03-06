@extends('layout')

@section('title', 'أعمالنا - CreaTech')
@section('meta_description', 'معرض أعمال CreaTech في التطوير البرمجي، الهوية البصرية، والتصوير الاحترافي.')

@section('content')

  <!-- end nav-->
  <section id="home" class="home-section" data-aos="fade-up"
    data-aos-duration="800">
    <div class=" reveal active align-items-center justify-content-center">
      @include('includes._header_white')
    </div>
  </section>

 
  <!-- ================= WORKS BY SECTIONS ================= -->
  <section class="section services-section my-5" data-aos="fade-up"
    data-aos-duration="800" id="works">
    <div class="container">
    @foreach($sections as $section)
      @if($section->works->count() >= 0)
      <!-- Section Title (TOP) -->
      <div class="gallary-header-box header-box">
        <h2>{{ $section->name }}</h2>
        <div class="line"></div>
        <div class="line_2"></div>
      </div>
      <div class="row">
        <div class="works-slider-container" id="worksSlider-{{ $section->id }}">
          @foreach($section->works as $index => $work)
          <div class="work-card {{ $index === 0 ? 'active' : '' }}" style="background-image: url('{{ $work->image ? $work->image_path : 'assets/images/work1.jpg' }}');">
            <div class="work-overlay"></div>
            <div class="work-content">
              <div class="work-icon">
                @if($work->icon)
                  @if(str_contains($work->icon, '<i') || str_contains($work->icon, 'fa-'))
                    {!! $work->icon !!}
                  @else
                    <i class="{{ $work->icon }}"></i>
                  @endif
                @else
                  <i class="fa-solid fa-code"></i>
                @endif
              </div>
              <div class="work-info">
                <h3>{{ $work->title }}</h3>
                <p>{{ $work->description }}</p>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endif
    @endforeach
    </div>
  </section>
@endsection

@push('styles')
<style>
/* تنسيق العنوان الرئيسي "المعرض" في المنتصف */
.works-main-header {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  padding: 60px 20px 40px;
  margin: 0 auto;
}

.works-main-header .contact-header-box {
  text-align: center;
  margin: 0 auto;
  position: relative;
}

.works-main-header .contact-header-box h2 {
  font-size: 36px;
  font-weight: 600;
  color: var(--main-color);
  margin: 0;
  padding: 10px 20px;
  position: relative;
  z-index: 2;
  letter-spacing: 1px;
}

.works-main-header .contact-header-box .line {
  border-radius: 3rem;
  position: absolute;
  right: 0;
  left: 0;
  margin: 0 auto;
  bottom: 0;
  width: 100%;
  height: 12px;
  background-color: var(--main-color);
  opacity: 0.3;
  z-index: 1;
}

.works-main-header .contact-header-box .line_2 {
  border-radius: 3rem;
  position: absolute;
  right: 0;
  left: 0;
  margin: 0 auto;
  bottom: -4px;
  width: 40%;
  height: 16px;
  background-color: var(--main-color);
  z-index: 1;
}

/* تحسينات إضافية للخطوط */
.works-main-header .contact-header-box .line,
.works-main-header .contact-header-box .line_2 {
  transition: all 0.3s ease;
}

/* استجابة للشاشات الصغيرة */
@media (max-width: 768px) {
  .works-main-header {
    padding: 40px 15px 30px;
  }
  
  .works-main-header .contact-header-box h2 {
    font-size: 28px;
    padding: 0 15px;
  }
  
  .works-main-header .contact-header-box .line_2 {
    width: 50%;
  }
}
</style>
@endpush
