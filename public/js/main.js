document.addEventListener("DOMContentLoaded", () => {
  AOS.init();

  gsap.registerPlugin(ScrollTrigger);

  const sections = gsap.utils.toArray(".section");
  const indicator = document.querySelector(".page-indicator");
  const current = indicator.querySelector(".page-current");
  const fill = indicator.querySelector(".progress-fill");
  const total = parseInt(indicator.querySelector(".page-total").textContent);

  // ScrollTrigger untuk setiap section
  sections.forEach((section, i) => {
    ScrollTrigger.create({
      trigger: section,
      start: "top 80%",     // mulai sedikit lebih awal
      end: "bottom 80%",    // berakhir sedikit lebih lambat
      toggleActions: "play reverse play reverse", // penting untuk dua arah
      onEnter: () => updateIndicator(i + 1),
      onEnterBack: () => updateIndicator(i + 1),
    });
  });

  // Fungsi update indikator
  function updateIndicator(index) {
    // animasi angka
    gsap.to(indicator, { opacity: 0.5, duration: 0.2 });
    gsap.delayedCall(0.15, () => {
      current.textContent = index.toString().padStart(2, "0");
      gsap.to(indicator, { opacity: 1, duration: 0.3 });
    });

    // animasi progress bar
    gsap.to(fill, {
      width: `${(index / total) * 100}%`,
      duration: 0.5,
      ease: "power2.out"
    });

    // ubah warna indikator pas section 2 (background putih)
    if (index === 2) {
        indicator.classList.add("dark");
    } else if (index === 4) {
        indicator.classList.add("dark");
    } else if (index === 5) {
        indicator.classList.add("dark");
    } else {
        indicator.classList.remove("dark");
    }
  }
    const popup = document.getElementById("promoPopup");
    popup.classList.add("show");

    document.getElementById("noThanksBtn").onclick = () => {
        const popup = document.getElementById("promoPopup");
        popup.classList.remove("show");
    };

    const simulasiKPRBtn = document.getElementById("simulasiKPR");
    const simulasiKPRAltBtn = document.getElementById("alternateKPR");
    const overlay = document.getElementById("overlay");
    const popupKPR = document.getElementById("popup");
    const closePopupBtn = document.getElementById("closePopup");
    simulasiKPRBtn.onclick = () => {
        popupKPR.style.display = "block";
        overlay.classList.toggle("active");
        popupKPR.classList.toggle("active");
    };
    closePopupBtn.onclick = () => {
        popupKPR.style.display = "none";
        overlay.classList.remove("active");
        popupKPR.classList.remove("active");
    };
    simulasiKPRAltBtn.onclick = () => {
        popupKPR.style.display = "block";
        overlay.classList.toggle("active");
        popupKPR.classList.toggle("active");
    }
});

