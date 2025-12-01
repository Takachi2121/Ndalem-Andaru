<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ndalem Andaru Banteng</title>

    <link rel="icon" href="{{ asset('img/logo.png') }}">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer"/>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- POPUP PROMO -->
    <div id="promoPopup" class="popup-overlay">
        <div class="popup-content">
            <div class="bg-dark">
                <h5 class="py-3 my-0 text-white text-uppercase fw-semibold">Promo Spesial Bulan Ini 🎉</h5>
            </div>
            <img src="{{ asset('img/Promo.png') }}" class="promo-img" alt="Promo Perumahan">
            <p class="px-2 mt-2 mb-1">Dapatkan <b>Kitchen Set dan AC 1 PK</b> untuk unit terbatas!</p>
            <p class="px-2 mb-2 mt-1 text-muted fst-italic">*Syarat dan ketentuan berlaku.</p>

            <div class="btn-row">
                <button class="btn-cancel" id="noThanksBtn">Tidak, Terima Kasih</button>
                <a class="cta-wa" href="https://wa.me/62895359048761?text=Halo%2C%20saya%20tertarik%20dengan%20promo%20perumahan.%20Mohon%20info%20lebih%20lanjut."
                    target="_blank">Klaim Promo</a>
            </div>
        </div>
    </div>


    @include('hero')

    @include('simulation')

    @include('about')

    @include('type')

    @include('facility')

    @include('map')

    <footer class="d-flex flex-column justify-content-center align-items-center py-4 bg-dark text-white text-center">
        <img src="{{ asset('img/Footer.png') }}" alt="footer img" class="img-fluid logo-footer mb-3">

        <ul class="list-unstyled d-flex flex-wrap justify-content-center gap-3 mb-3">
            <li><a href="#hero" class="text-decoration-none text-white">Home</a></li>
            <li><a href="#about" class="text-decoration-none text-white">Tentang Kami</a></li>
            <li><a href="#type" class="text-decoration-none text-white">Tipe Rumah</a></li>
            <li><a href="#map" class="text-decoration-none text-white">Lokasi Kami</a></li>
        </ul>

        <button class="btn btn-outline-light fw-semibold px-4 py-2" id="alternateKPR" style="color:#f35b1f; cursor:pointer;">
            Mulai Simulasi KPR
        </button>
    </footer>


    <div class="copyright bg-dark text-center text-white py-3 pt-4">
        <p>Copyright © PT. Trah Propertindo {{ date('Y') }}. All Rights Reserved</p>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
    <!-- ScrollSmoother requires ScrollTrigger -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollSmoother.min.js"></script>

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
