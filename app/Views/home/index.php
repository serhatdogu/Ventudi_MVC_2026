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



    <!-- KELİME TAHMİN OYUNU -->
    <section class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="content-box p-4 shadow-sm h-100">
                    <h3>Kelime Tahmin Oyunu</h3>
                    <p>Harf seçerek kelimeyi tahmin edin. Her yanlış tahmin bir hakkınızı azaltır.</p>

                    <div class="mb-3">
                        <div id="guessWord" class="d-flex flex-wrap gap-2"></div>
                    </div>

                    <div class="mb-3">
                        <div id="gameMessage" class="text-muted"></div>
                    </div>

                    <div class="mb-3">
                        <div id="letterButtons" class="d-flex flex-wrap gap-2"></div>
                    </div>

                    <div class="mb-3">
                        <span>Hakkınız: </span><strong id="remainingChances">6</strong>
                    </div>

                    <button id="resetGame" type="button" class="btn btn-outline-primary">
                        Yeni Oyun
                    </button>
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

    var words = ['VENTUDI', 'YAZILIM', 'TASARIM', 'MVC', 'KODLAMA', 'TURKIYE'];
    var selectedWord = '';
    var guessedLetters = [];
    var remainingChances = 6;
    var gameOver = false;

    function setMessage(text) {
        document.getElementById('gameMessage').textContent = text;
    }

    function updateGuessWord() {
        var display = selectedWord.split('').map(function (letter) {
            return guessedLetters.includes(letter) ? letter : '_';
        });

        document.getElementById('guessWord').innerHTML = display.map(function (letter) {
            return '<div class="border rounded px-3 py-2 text-center fw-bold bg-light">' + letter + '</div>';
        }).join('');

        document.getElementById('remainingChances').textContent = remainingChances;

        if (display.indexOf('_') === -1) {
            setMessage('Tebrikler! Kelimeyi doğru bildiniz.');
            gameOver = true;
            disableLetterButtons();
        } else if (remainingChances <= 0) {
            setMessage('Hakkınız bitti. Doğru kelime: ' + selectedWord);
            gameOver = true;
            disableLetterButtons();
        }
    }

    function disableLetterButtons() {
        document.querySelectorAll('#letterButtons button').forEach(function (button) {
            button.disabled = true;
            button.classList.add('disabled');
        });
    }

    function chooseLetter(letter) {
        if (gameOver) {
            return;
        }

        var button = document.querySelector('#letterButtons button[data-letter="' + letter + '"]');
        if (button) {
            button.disabled = true;
            button.classList.add('disabled');
        }

        if (selectedWord.indexOf(letter) !== -1) {
            guessedLetters.push(letter);
            setMessage('Doğru! "' + letter + '" harfi kelimede var.');
        } else {
            remainingChances -= 1;
            setMessage('Yanlış! "' + letter + '" harfi kelimede yok.');
        }

        updateGuessWord();
    }

    function renderLetterButtons() {
        var letters = 'ABCÇDEFGĞHIİJKLMNOÖPRSŞTUÜVYZ'.split('');
        var container = document.getElementById('letterButtons');
        container.innerHTML = '';

        letters.forEach(function (letter) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-secondary btn-sm';
            button.style.minWidth = '42px';
            button.textContent = letter;
            button.dataset.letter = letter;
            button.addEventListener('click', function () {
                chooseLetter(letter);
            });
            container.appendChild(button);
        });
    }

    function resetGame() {
        selectedWord = words[Math.floor(Math.random() * words.length)];
        guessedLetters = [];
        remainingChances = 6;
        gameOver = false;
        renderLetterButtons();
        updateGuessWord();
        setMessage('Harf seçerek kelimeyi tahmin edin.');
    }

    document.getElementById('resetGame').addEventListener('click', resetGame);
    resetGame();
</script>
<?php include 'app/Views/layouts/footer.php'; ?>