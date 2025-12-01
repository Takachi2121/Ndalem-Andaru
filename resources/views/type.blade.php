<link rel="stylesheet" href="{{ asset('css/type.css') }}">
<script src="https://kit.fontawesome.com/a2e0a5a4b1.js" crossorigin="anonymous"></script>

<section class="type-section section" data-index="3" id="type">
  <div class="container">
    <p class="section-title" data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">TIPE RUMAH YANG KAMI TAWARKAN</p>

    <div class="type-wrapper">
      <!-- LEFT: SLIDER -->
      <div class="slider-container" data-aos="fade-down" data-aos-duration="800" data-aos-once="true" data-aos-delay="200">
        <div class="slider">
          <div class="slide active">
            <img src="{{ asset('img/Item/Lotus/View Lotus A4.png') }}" alt="Lotus 1">
          </div>
          <div class="slide">
            <img src="{{ asset('img/Item/Lotus/Tipe Lotus A4 pt1.png') }}" alt="Lotus 2">
          </div>
          <div class="slide">
            <img src="{{ asset('img/Item/Lotus/Tipe Lotus A4 pt2.png') }}" alt="Lotus 3">
          </div>
        </div>

        <!-- Arrow Buttons -->
        <button class="slider-btn prev">&#10094;</button>
        <button class="slider-btn next">&#10095;</button>

        <!-- Dots -->
        <div class="slider-dots">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
      </div>

      <!-- RIGHT: DETAIL BOX -->
      <div class="detail-container">
        <div class="detail-content" data-aos="fade-down" data-aos-duration="800" data-aos-once="true" data-aos-delay="400">
          <p class="subtitle fs-6">Kompak dan Nyaman untuk Keluarga Muda</p>
          <h1 class="title fw-bolder" style="font-size: 5rem">A - LOTUS</h1>

          <div class="info-grid">
            <div class="info-item">
              <i class="fa-solid fa-ruler-combined"></i> Luas Tanah 235 m²
            </div>
            <div class="info-item">
              <i class="fa-solid fa-bed me-2"></i> 3 Kamar Tidur + 1 Kamar Tidur ART
            </div>
            <div class="info-item">
              <i class="fa-solid fa-car"></i> Carport untuk 2 Mobil
            </div>
            <div class="info-item">
              <i class="fa-solid fa-bath me-3"></i>4 Kamar Mandi + 1 Kamar Mandi ART
            </div>
          </div>

          <hr class="divider">
          <p class="desc-title fs-6 fw-lighter">DESKRIPSI SINGKAT</p>
          <p class="desc fs-6 fw-light">
            Hunian modern dengan desain elegan yang mengutamakan kenyamanan dan fungsionalitas.
            Rumah tipe Lotus dirancang untuk memberikan suasana hangat bagi keluarga, dengan pencahayaan alami yang optimal,
            tata ruang efisien, serta lingkungan yang asri dan tenang.
          </p>

          <div class="d-flex justify-content-end">
              <a href="#" class="cta-btn align-items-center" id="waButton" target="_blank">
                  Pesan Sekarang<i class="fa-brands fa-whatsapp ms-3"></i>
                </a>
            </div>
        </div>

        <!-- BOTTOM THUMBNAILS -->
        <div class="type-thumbnails">
          <img src="{{ asset('img/Item/Lotus/View Lotus A4.png') }}" class="thumb active" data-type="lotus" alt="Lotus" data-aos="fade-left" data-aos-duration="800" data-aos-once="true" data-aos-delay="0" data-aos-offset="0">
          <img src="{{ asset('img/Item/Orchid/View Orchid.png') }}" class="thumb" data-type="orchid" alt="Orchid" data-aos="fade-left" data-aos-duration="800" data-aos-once="true" data-aos-delay="200" data-aos-offset="0">
          <img src="{{ asset('img/Item/Sakura/View Sakura.png') }}" class="thumb" data-type="sakura" alt="Sakura" data-aos="fade-left" data-aos-duration="800" data-aos-once="true" data-aos-delay="400" data-aos-offset="0">
        </div>
      </div>
    </div>
  </div>
</section>

<script src="{{ asset('js/type.js') }}"></script>
