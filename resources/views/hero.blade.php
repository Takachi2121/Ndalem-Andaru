<link rel="stylesheet" href="{{ asset('css/hero.css') }}">

<section class="hero-section section" id="hero" data-index="1">

  <!-- NAV TOP -->
  <header class="hero-header">
    <div class="menu-left me-5" data-aos="fade-down-right" data-aos-duration="1000" data-aos-once="true">
      <button id="menuToggle" class="menu-btn fs-5">
        <i class="fa-solid fa-bars me-2"></i>Menu
      </button>
    </div>
    <div class="logo" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
      <img src="{{ asset('img/logo-white.png') }}" alt="Logo">
    </div>
    <div class="contact-right fs-5" data-aos="fade-down-left" data-aos-duration="1000" data-aos-once="true">
        <a href="https://wa.me/62895359048761?text=Halo%20Admin%2C%20saya%20tertarik%20dengan%20informasi%20perumahan%20ini.%20Mohon%20informasi%20harga%2C%20ketersediaan%20unit%2C%20dan%20jadwal%20kunjungan.%20Terima%20kasih."
        target="_blank"
        rel="noopener" class="text-white fs-5 text-decoration-none menu-btn align-items-center">
            Hubungi Kami<i class="fa-brands fa-whatsapp ms-2"></i>
        </a>
    </div>
  </header>

  <!-- HERO CONTENT -->
  <div class="hero-content">
    <h1 style="font-size: 3rem">
      Setiap rumah adalah tempat<br><strong>kebahagiaan</strong> keluarga tumbuh.
    </h1>
    <p class="fs-5">Hunian nyaman dan aman, untuk setiap momen berharga bersama orang tersayang.</p>
    <p class="fs-6">(Nomor yang tertera adalah nomor seseorang yang saya bantu.)</p>
    <a href="#" class="cta-btn2" id="simulasiKPR"><i class="fa-solid fa-house-chimney me-2"></i>Mulai Simulasi KPR</a>
  </div>

  <!-- SOCIALS BOTTOM RIGHT -->
  <div class="hero-socials mb-3 gap-3" data-aos="fade-up-left" data-aos-duration="1000" data-aos-once="true" data-aos-offset="0">
    <a href="#" class="fs-5"><i class="fa-brands fa-facebook-f"></i></a>
    <a href="#" class="fs-5"><i class="fa-brands fa-twitter"></i></a>
    <a href="#" class="fs-5"><i class="fa-brands fa-instagram"></i></a>
  </div>
</section>

<!-- SIDEBAR MENU -->
<aside id="sidebarMenu" class="sidebar">
  <button class="close-btn"><i class="fa-solid fa-xmark"></i></button>
  <nav class="sidebar-nav">
    <a href="#hero">Beranda</a>
    <a href="#about">Tentang Kami</a>
    <a href="#type">Tipe Rumah</a>
    <a href="#facility">Fasilitas Kami</a>
    <a href="#map">Lokasi Kami</a>
  </nav>
</aside>

<!-- FIXED PAGE INDICATOR -->
<div class="page-indicator">
    <span class="page-current">01</span>
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>
    <span class="page-total">05</span>
</div>

<script>
  const sidebar = document.getElementById('sidebarMenu');
  const menuToggle = document.getElementById('menuToggle');
  const closeBtn = document.querySelector('.close-btn');

  menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('active');
  });

  closeBtn.addEventListener('click', () => {
    sidebar.classList.remove('active');
  });
</script>
