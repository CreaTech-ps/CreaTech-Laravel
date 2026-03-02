  <!-- NAVBAR داخل الكرت -->
  <header class="home-navbar">
<!-- جهة اليمين: شعار + روابط -->
<div class="container-fluid">

  <nav class="navbar navbar-expand-lg   border-x-image">
    <div class="container">

      <div class="logo">
          <a href="https://createch.ps"><img class="img-fluid " src="./assets/img/logo.svg"></a>
      </div>
      <button class="navbar-toggler order-1 order-lg-0 " type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler">
          <svg width="34" height="26" viewBox="0 0 34 26" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11.3479 21.124H0V25.3656H11.3479V21.124Z" fill="#fff" />
            <path d="M22.6738 10.5625H0.148438V14.8041H22.6738V10.5625Z" fill="#fff" />
            <path d="M34 0H0.148438V4.24156H34V0Z" fill="#fff" />
          </svg>

        </span>
      </button>
      <div class="collapse navbar-collapse " id="navbarSupportedContent">
        <ul class="navbar-nav   w-100   ">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('index') }}"> الرئيسية</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="#services">الخدمات</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="{{ route('works') }}">المعرض</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" aria-current="page" href="#faq">الأسئلة الشائعة</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</div>
</header>