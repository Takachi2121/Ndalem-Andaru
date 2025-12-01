document.addEventListener('DOMContentLoaded', () => {
  const title = document.querySelector('.title');
  const subtitle = document.querySelector('.subtitle');
  const desc = document.querySelector('.desc');
  const infoGrid = document.querySelector('.info-grid');
  const slider = document.querySelector('.slider');
  const dotsContainer = document.querySelector('.slider-dots');
  const prevBtn = document.querySelector('.prev');
  const nextBtn = document.querySelector('.next');
  const thumbs = document.querySelectorAll('.thumb');
  const waButton = document.querySelector('#waButton');

  const whatsappBase = 'https://api.whatsapp.com/send?phone=62895359048761&text=';

  const typeData = {
    lotus: {
      title: 'A - LOTUS',
      subtitle: 'Kompak dan Nyaman untuk Keluarga Muda',
      desc: 'Hunian modern dengan desain elegan yang mengutamakan kenyamanan dan fungsionalitas. Rumah tipe Lotus dirancang untuk memberikan suasana hangat bagi keluarga, dengan pencahayaan alami yang optimal, tata ruang efisien, serta lingkungan yang asri dan tenang.',
      info: [
        'Luas Tanah 235 m²',
        '3 Kamar Tidur + 1 Kamar Tidur ART',
        'Carport untuk 2 Mobil',
        '4 Kamar Mandi + 1 Kamar Mandi ART',
      ],
      images: [
        '/img/Item/Lotus/View Lotus A4.png',
        '/img/Item/Lotus/Tipe Lotus A4 pt1.png',
        '/img/Item/Lotus/Tipe Lotus A4 pt2.png',
      ],
      message: 'Halo kak, saya tertarik dengan rumah tipe Lotus...',
    },
    orchid: {
      title: 'B - ORCHID',
      subtitle: 'Ruang Lega untuk Hidup yang Berkualitas',
      desc: 'Rumah ini menghadirkan keseimbangan antara keindahan dan kenyamanan melalui desain modern yang berpadu dengan nuansa alami. Setiap ruang terasa lapang dan dipenuhi cahaya, menciptakan suasana tenang yang menenangkan hati. Dari tata ruang yang efisien hingga area keluarga yang hangat, setiap detail dirancang agar setiap momen terasa lebih dekat dan bermakna. Inilah tempat di mana kebersamaan tumbuh, tawa mengisi hari, dan kebahagiaan keluarga menemukan rumahnya.',
      info: [
        'Luas Tanah 280 m²',
        '4 Kamar Tidur + 1 Kamar ART',
        'Carport untuk 3 Mobil',
        '5 Kamar Mandi',
      ],
      images: [
        '/img/Item/Orchid/View Orchid.png',
        '/img/Item/Orchid/Tipe B Orchid pt1.png',
        '/img/Item/Orchid/Tipe B Orchid pt2.png',
      ],
      message: 'Halo kak, saya melihat rumah tipe Orchid...',
    },
    sakura: {
      title: 'C - SAKURA',
      subtitle: 'Elegan dan Sederhana untuk Hidup Harmonis',
      desc: 'Rumah tipe Sakura dirancang dengan sentuhan minimalis modern yang memadukan keindahan dan fungsionalitas dalam setiap sudutnya. Setiap ruang dibuat efisien namun tetap terasa lapang, menghadirkan suasana tenang dan hangat untuk keluarga yang menghargai kesederhanaan penuh makna. Dengan pencahayaan alami, tata ruang yang tertata rapi, serta nuansa elegan yang menyatu dengan lingkungan sekitar, rumah ini menjadi tempat yang sempurna untuk memulai kisah baru. Temukan kenyamanan yang tulus dan mulailah langkah kecil menuju kehidupan yang lebih harmonis bersama keluarga Anda.',
      info: [
        'Luas Tanah 180 m²',
        '3 Kamar Tidur',
        'Carport untuk 2 Mobil',
        '3 Kamar Mandi',
      ],
      images: [
        '/img/Item/Sakura/View Sakura.png',
        '/img/Item/Sakura/Tipe H1 Sakura pt1.png',
        '/img/Item/Sakura/Tipe H1 Sakura pt2.png',
        '/img/Item/Sakura/Tipe H2 Sakura pt1.png',
        '/img/Item/Sakura/Tipe H2 Sakura pt2.png',
      ],
      message: 'Halo kak, saya tertarik dengan rumah tipe Sakura...',
    },
  };

  let index = 0;
  let currentType = 'lotus';
  let slides = [];
  let dots = [];

  function updateWAButton(typeKey) {
    const msg = encodeURIComponent(typeData[typeKey].message);
    waButton.href = `${whatsappBase}${msg}`;
  }

  function buildSlider(typeKey) {
    const imgs = typeData[typeKey].images;

    // Build slides
    slider.innerHTML = imgs.map((src, i) => `
      <div class="slide ${i === 0 ? "active" : ""}">
        <img src="${src}" alt="${typeKey} ${i}">
      </div>
    `).join("");

    // Build dots
    dotsContainer.innerHTML = imgs.map((_, i) => `
      <span class="dot ${i === 0 ? "active" : ""}"></span>
    `).join("");

    slides = document.querySelectorAll('.slide');
    dots = document.querySelectorAll('.dot');

    // Rebind dot clicks
    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        index = i;
        showSlide(i);
      });
    });
  }

  function showSlide(i) {
    slides.forEach((s, idx) => {
      s.classList.toggle('active', idx === i);
      s.style.opacity = idx === i ? 1 : 0;
      s.style.transition = 'opacity 0.6s ease';
    });
    dots.forEach((d, idx) => d.classList.toggle('active', idx === i));
  }

  prevBtn.addEventListener('click', () => {
    index = (index - 1 + slides.length) % slides.length;
    showSlide(index);
  });

  nextBtn.addEventListener('click', () => {
    index = (index + 1) % slides.length;
    showSlide(index);
  });

  thumbs.forEach((thumb) => {
    thumb.addEventListener('click', () => {
      thumbs.forEach(t => t.classList.remove('active'));
      thumb.classList.add('active');

      const type = thumb.dataset.type;
      const data = typeData[type];
      currentType = type;
      index = 0;

      title.classList.add('fade');
      subtitle.classList.add('fade');
      desc.classList.add('fade');
      infoGrid.classList.add('fade');
      slider.classList.add('fade');

      setTimeout(() => {
        title.textContent = data.title;
        subtitle.textContent = data.subtitle;
        desc.textContent = data.desc;

        infoGrid.innerHTML = `
          <div class="info-item"><i class="fa-solid fa-ruler-combined"></i> ${data.info[0]}</div>
          <div class="info-item"><i class="fa-solid fa-bed me-2"></i> ${data.info[1]}</div>
          <div class="info-item"><i class="fa-solid fa-car"></i> ${data.info[2]}</div>
          <div class="info-item"><i class="fa-solid fa-bath me-3"></i>${data.info[3]}</div>
        `;

        buildSlider(type);
        showSlide(0);
        updateWAButton(type);

        title.classList.remove('fade');
        subtitle.classList.remove('fade');
        desc.classList.remove('fade');
        infoGrid.classList.remove('fade');
        slider.classList.remove('fade');
      }, 250);
    });
  });

  buildSlider(currentType);
  showSlide(0);
  updateWAButton(currentType);
});
