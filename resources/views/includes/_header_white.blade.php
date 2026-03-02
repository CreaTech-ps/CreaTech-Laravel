  <!-- NAVBAR للخلفية البيضاء -->
  <header class="home-navbar header-white py-3">

<!-- جهة اليمين: شعار + روابط -->
<div class="container-fluid">

  <nav class="navbar navbar-expand-lg border-x-image">
    <div class="container">

      <div class="logo">
          <a href="https://createch.ps"><img class="img-fluid" src="{{ asset('logo_white.svg') }}"></a>
      </div>
      <button class="navbar-toggler order-1 order-lg-0" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContentWhite" aria-controls="navbarSupportedContentWhite" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler">
          <svg width="34" height="26" viewBox="0 0 34 26" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11.3479 21.124H0V25.3656H11.3479V21.124Z" fill="#3A256D" />
            <path d="M22.6738 10.5625H0.148438V14.8041H22.6738V10.5625Z" fill="#3A256D" />
            <path d="M34 0H0.148438V4.24156H34V0Z" fill="#3A256D" />
          </svg>
        </span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContentWhite">
        <ul class="navbar-nav w-100">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('index') }}"> الرئيسية</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="{{ route('index') }}#services">الخدمات</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="{{ route('works') }}">المعرض</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="{{ route('index') }}#faq">الأسئلة الشائعة</a>
          </li>
        </ul>
      </div>

    </div>
  </nav>

</div>

</header>

<style>
/* تنسيق الهيدر للخلفية البيضاء */
.header-white .nav-item a {
  color: var(--main-color) !important;
}

.header-white .nav-item a:hover {
  color: var(--tow_color) !important;
  transition: all 0.4s ease-in-out;
}

.header-white .nav-item a::before {
  background-color: var(--tow_color);
}

.header-white .navbar-toggler {
  border: none;
  outline: none;
}

.header-white .navbar-toggler:focus,
.header-white .navbar-toggler:focus-visible {
  outline: none;
  border: none;
  box-shadow: none;
}
</style>

