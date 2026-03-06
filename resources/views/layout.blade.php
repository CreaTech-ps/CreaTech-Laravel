<!DOCTYPE html>
<html class="light dark" dir="rtl" lang="ar">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>@yield('title', $metaTitle ?? 'CreaTech - للحلول الإبداعية الذكية')</title>
  <meta name="description" content="@yield('meta_description', $metaDescription ?? 'نحول الأفكار إلى حلول برمجية وتصميمية مبتكرة. تطوير مواقع وتطبيقات، هوية بصرية، وتصوير احترافي - CreaTech فلسطين.')">
  <meta name="keywords" content="@yield('meta_keywords', $metaKeywords ?? 'CreaTech، تطوير مواقع، هوية بصرية، تصوير، برمجة، فلسطين، createch.ps')">
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="CreaTech">
  <meta property="og:title" content="@yield('title', $metaTitle ?? 'CreaTech - للحلول الإبداعية الذكية')">
  <meta property="og:description" content="@yield('meta_description', $metaDescription ?? 'نحول الأفكار إلى حلول برمجية وتصميمية مبتكرة - CreaTech.')">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="{{ $metaImage ?? asset('assets/img/og-default.jpg') }}">
  <meta property="og:locale" content="ar_PS">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', $metaTitle ?? 'CreaTech')">
  <meta name="twitter:description" content="@yield('meta_description', $metaDescription ?? 'نحول الأفكار إلى حلول برمجية وتصميمية مبتكرة - CreaTech.')">
  <meta name="twitter:image" content="{{ $metaImage ?? asset('assets/img/og-default.jpg') }}">
  <link rel="icon" type="image/x-icon" href="{{ asset('logo_white.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  @stack('meta')
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>

<style>
    [x-cloak] { display: none !important; }
</style>
  <link
    href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&amp;family=Tajawal:wght@300;400;500;700;800&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#3a256d",
            "secondary": "#00bdd6",
            "background-light": "#fcfcfd",
            "background-dark": "#0f0a1d",
            "card-light": "#ffffff",
            "card-dark": "#1a1331",
            "border-light": "#e2e8f0",
            "border-dark": "#2d244d"
          },
          fontFamily: {
            "display": ["Tajawal", "Space Grotesk", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          animation: {
            'blob': 'blob 10s infinite',
            'float': 'float 6s ease-in-out infinite',
            'pulse-slow': 'pulse 8s cubic-bezier(0.4, 0, 0.6, 1) infinite',
          },
          keyframes: {
            blob: {
              '0%': {
                transform: 'translate(0px, 0px) scale(1)'
              },
              '33%': {
                transform: 'translate(40px, -60px) scale(1.1)'
              },
              '66%': {
                transform: 'translate(-30px, 30px) scale(0.95)'
              },
              '100%': {
                transform: 'translate(0px, 0px) scale(1)'
              },
            },
            float: {
              '0%, 100%': {
                transform: 'translateY(0)'
              },
              '50%': {
                transform: 'translateY(-15px)'
              },
            }
          }
        },
      },
    }
  </script>
  <style type="text/tailwindcss">
    body {
            font-family: 'Tajawal', 'Space Grotesk', sans-serif;
            scroll-behavior: smooth;
        }
        /*start scrollbar */
*::-webkit-scrollbar {
    width: 7px;
}
*::-webkit-scrollbar-track {
    background-color: #ebebeb;
}

*::-webkit-scrollbar-thumb {
    background: var(--tow_color);
    border-radius: 20px;
    border-width: 3px;
}
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .faq-item[open] .faq-icon {
            transform: rotate(180deg);
        }
        .portfolio-item {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .portfolio-overlay {
            background: linear-gradient(0deg, rgba(58, 37, 109, 0.9) 0%, rgba(0, 189, 214, 0.2) 100%);
        }
        .bg-mesh {
            background-image: radial-gradient(at 0% 0%, rgba(58, 37, 109, 0.03) 0, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(0, 189, 214, 0.03) 0, transparent 50%);
        }
        /* تأثير الطفو للروبوت */
        @keyframes floatRobot {
         0%, 100% { transform: translateY(0); }
          50% { transform: translateY(-20px); }
        }

        /* تأثير الطفو للأيقونات */
        @keyframes iconFloat {
          0%, 100% { transform: translate(0, 0) rotate(0deg); }
          33% { transform: translate(5px, -10px) rotate(5deg); }
          66% { transform: translate(-5px, 5px) rotate(-5deg); }
        }

        .robot-img {
          animation: floatRobot 4s ease-in-out infinite;
        }

        .floating-icon {
          animation: iconFloat 5s ease-in-out infinite;
        }

        /* تحديد مواقع الأيقونات بدقة حول الروبوت */
        .icon-play { top: 24%; left: -20px; animation-delay: 0s; }
        .icon-settings { top: 65%; right: -30px; animation-delay: 1s; }
        .icon-brush { bottom: 14%; left: 0px; animation-delay: 2s; }
        .icon-drone { top: 6%; right: 10px; animation-delay: 1.5s; }

        .home-image-wrapper {
          position: relative;
          display: inline-block;
        }
    </style>
</head>

<body
  class="bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-100 transition-colors duration-300 bg-mesh selection:bg-secondary selection:text-white">

  <!-- HEADER  -->
  <header
    class="sticky top-0 z-50 w-full border-b border-border-light/50 dark:border-border-dark/50 bg-white/80 dark:bg-background-dark/80 backdrop-blur-md">
    <div class="mx-auto max-w-[1200px] px-6 h-20 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="text-primary dark:text-secondary">
          <a href="https://createch.ps"><img class="img-fluid max-w-[62px]" src="./assets/img/logo.webp"></a>
        </div>
      </div>
      <nav class="hidden md:flex items-center gap-10">
        <a class="text-sm font-semibold hover:text-secondary transition-colors" href="#services">خدماتنا</a>
        <a class="text-sm font-semibold hover:text-secondary transition-colors" href="#work">أعمالنا</a>
        <a class="text-sm font-semibold hover:text-secondary transition-colors" href="#faq">الأسئلة</a>
        <a class="text-sm font-semibold hover:text-secondary transition-colors" href="#contact">اتصل بنا</a>
      </nav>
      <div class="flex items-center gap-4">
        <button
          class="p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-slate-500 dark:text-slate-400"
          onclick="document.documentElement.classList.toggle('dark')">
          <span class="material-symbols-outlined dark:hidden">dark_mode</span>
          <span class="material-symbols-outlined hidden dark:block">light_mode</span>
        </button>
        <button
          class="bg-primary hover:bg-primary/90 text-white px-6 py-2.5 rounded-lg text-sm font-bold transition-all transform hover:scale-105 active:scale-95 shadow-lg shadow-primary/20">
          ابدأ مشروعك
        </button>
      </div>
    </div>
  </header>
  <!-- HEADER end -->
  @yield('content')



  <!-- ================= FOOTER ================= -->

  <footer
    class="relative py-16 border-t border-border-light dark:border-border-dark/50 bg-white dark:bg-background-dark z-20">
    <div class="mx-auto max-w-[1200px] px-6">
      <div class="flex flex-col md:flex-row justify-between items-center gap-10">
        <div class="flex items-center gap-3  max-w-[120px]">
          <a href="https://createch.ps"><img src="assets/img/footer-icon.webp" alt="CreaTech" loading="lazy"></a>
        </div>
        <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">© 2026 Createch. جميع
          الحقوق محفوظة.</p>
        <div class="flex gap-8">
          <a class="text-sm font-bold text-slate-500 hover:text-secondary transition-colors" href="#">سياسة
            الخصوصية</a>
          <a class="text-sm font-bold text-slate-500 hover:text-secondary transition-colors"
            href="#">الشروط</a>
        </div>
      </div>
    </div>
  </footer>
  @stack('scripts')
  @stack('styles')

  <!-- JSON-LD Structured Data -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "CreaTech",
    "url": "{{ config('app.url') }}",
    "logo": "{{ asset('assets/img/logo.webp') }}",
    "description": "{{ $metaDescription ?? 'نحول الأفكار إلى حلول برمجية وتصميمية مبتكرة - CreaTech.' }}",
    "contactPoint": {
      "@type": "ContactPoint",
      "contactType": "customer service",
      "email": "info@createch.ps",
      "availableLanguage": "Arabic"
    }
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "CreaTech",
    "url": "{{ config('app.url') }}",
    "potentialAction": {
      "@type": "SearchAction",
      "target": "{{ url('/') }}",
      "query-input": "required name=q"
    }
  }
  </script>

  <!-- WhatsApp Floating Button -->
  @if(!empty($whatsappNumber ?? null))
  <a href="{{ $whatsappUrl }}"
    target="_blank"
    rel="noopener noreferrer"
    class="whatsapp-float "
    aria-label="تواصل معنا عبر واتساب">
    <i class="fab fa-whatsapp material-symbols-outlined">Call</i>
  </a>
  @endif

  <style>
    /* WhatsApp Floating Button */
    .whatsapp-float {
      position: fixed;
      width: 60px;
      height: 60px;
      bottom: 30px;
      left: 30px;
      background-color: #25d366;
      color: #fff;
      border-radius: 50px;
      text-align: center;
      font-size: 30px;
      box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all 0.3s ease;
      animation: pulse 2s infinite;
    }

    .whatsapp-float:hover {
      background-color: #20ba5a;
      transform: scale(1.1);
      box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
      color: #fff;
      text-decoration: none;
    }

    .whatsapp-float i {
      margin: 0;
    }

    /* Animation for pulse effect */
    @keyframes pulse {
      0% {
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
      }

      50% {
        box-shadow: 0 4px 25px rgba(37, 211, 102, 0.6);
      }

      100% {
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
      }
    }

    /* Responsive for mobile */
    @media (max-width: 768px) {
      .whatsapp-float {
        width: 55px;
        height: 55px;
        bottom: 20px;
        left: 20px;
        font-size: 28px;
      }
    }
  </style>

</body>

</html>