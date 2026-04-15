<main class="container-fluid p-0">

    <!-- SLIDER -->
    <div id="clinicCarousel"
         class="carousel slide carousel-fade"
         data-bs-ride="carousel"
         data-bs-pause="hover">

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="/images/home/1.jpeg" class="d-block w-100" alt="Ventudi 1">
            </div>

            <div class="carousel-item">
                <img src="/images/home/2.jpeg" class="d-block w-100" alt="Ventudi 2">
            </div>

            <div class="carousel-item">
                <img src="/images/home/3.jpeg" class="d-block w-100" alt="Ventudi 3">
            </div>

            <div class="carousel-item">
                <img src="/images/home/4.jpeg" class="d-block w-100" alt="Ventudi 4">
            </div>

            <div class="carousel-item">
                <img src="/images/home/5.jpeg" class="d-block w-100" alt="Ventudi 5">
            </div>

        </div>

        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#clinicCarousel"
                data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next"
                type="button"
                data-bs-target="#clinicCarousel"
                data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- İÇERİK KUTULARI -->
    <section class="container my-5">
        <div class="row g-4">

            <div class="col-md-6">
                <div class="content-box p-4 shadow-sm h-100">
                    <h3>Ürün Seçimi Önemli Bir Aşamadır</h3>
                    <p>Size en uygun ürünü birlikte tasarlayalım.</p>
                    <a href="?page=contact" class="btn btn-primary">
                        Teklif Al
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="content-box p-4 shadow-sm h-100">
                    <h3>Hizmetlerimiz</h3>
                    <p>Modern ekipmanlarla kaliteli üretim.</p>
                    <a href="?page=treatments" class="btn btn-outline-primary">
                        Ürünleri Gör
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- İLETİŞİM FORMU (CARD) -->
    <section class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <h3 class="text-center mb-2">Bize Yazın</h3>
                        <p class="text-center text-muted mb-4">
                            Bizimle iletişime geçin, size en kısa sürede dönüş yapalım.
                        </p>

                        <form method="post" action="?page=contact/send">

                            <div class="mb-3">
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       placeholder="İsim"
                                       required>
                            </div>

                            <div class="mb-3">
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="Email"
                                       required>
                            </div>

                            <div class="mb-3">
                                <input type="tel"
                                       name="phone"
                                       class="form-control"
                                       placeholder="Telefon">
                            </div>

                            <div class="mb-3">
                                <textarea name="message"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Mesajınız"
                                          required></textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    Gönder
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<script>
    // Carousel otomatik kaydırma ayarları
    var clinicCarousel = document.getElementById('clinicCarousel');
    var carousel = new bootstrap.Carousel(clinicCarousel, {
        interval: 2000,
        pause: 'hover'
    });
<?php include 'app/Views/layouts/footer.php'; ?>