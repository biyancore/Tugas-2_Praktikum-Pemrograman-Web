<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sanrio Fanclub</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caprasimo&display=swap" rel="stylesheet">

  <style>
    body {
      background-image: url('wp11298504-pink-sanrio-desktop-wallpapers.jpg');
      background-size: cover;
      background-blend-mode: multiply;
      font-family: 'Caprasimo', sans-serif;
      color: #444;
    }

    .navbar {
      background: linear-gradient(180deg, #ec445e, #f7c2de);
    }

    .judul-text {
      font-family: 'Caprasimo', sans-serif;
      color: #7d9c36;
      font-size: 48px;
      line-height: 1.3;
    }

    .sanrio-text {
      font-family: 'Times New Roman', Times, serif;
      text-align: justify;
      font-size: 18px;
      color: #fb7e7e;
    }

    .img-sanrio {
      max-width: 500px;
      filter: drop-shadow(5px 5px 10px rgba(0, 0, 0, 0.4));
    }

    .card {
      border-radius: 30px;
      background: #fff0f6;
      overflow: hidden;
    }

    section {
      background: #fff;
      border-radius: 20px;
      padding: 30px;
      margin-top: 30px;
      box-shadow: 0px 4px 12px rgba(255, 182, 193, 0.4);
      display: none;
    }

    section.active {
      display: block;
    }

    button,
    .btn {
      background: linear-gradient(90deg, #FFB6C1, #FFD1DC);
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      color: white;
      transition: all 0.3s ease;
    }

    button:hover,
    .btn:hover {
      background: linear-gradient(90deg, #FFC1CC, #FFB6C1);
      transform: translateY(-2px);
    }

    footer {
      background: #f16d81;
      color: white;
      font-size: 14px;
      letter-spacing: 0.5px;
    }

    h1, h2 {
      color: #7d9c36;
    }

    .fade-in {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeIn 1.2s ease-in-out forwards;
    }

    .fade-in-delay {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeIn 1.2s ease-in-out forwards;
      animation-delay: 0.5s;
    }

    .fade-in-slow {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeIn 1.5s ease-in-out forwards;
      animation-delay: 0.8s;
    }

    @keyframes fadeIn {
      0% {
        opacity: 0;
        transform: translateY(20px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg">
    <div class="container-xxl mt-4 mb-3">
      <a class="navbar-brand text-white fw-bold" href="index.php">Sanrio Fanclub</a>
      <div>
        <a class="navbar-brand text-white bi bi-house-door-fill" href="index.php"> Home</a>
        <a class="navbar-brand text-white bi bi-journal-plus" href="form.php"> Form</a>
        <a class="navbar-brand text-white bi bi-table" href="tampil.php"> Data</a>
      </div>
    </div>
  </nav>

  <section id="home" class="active container text-center fade-in">
    <h1 class="mt-4 mb-3 judul-text fade-in">≽^•⩊•^≼ Welcome to Sanrio Fanclub *ੈ✩‧₊˚༺☆༻*ੈ✩‧₊˚</h1>

    <div class="container text-center fade-in-delay">
      <div class="row align-items-start container-xxl">

        <div class="col fade-in">
          <img src="NicePng_hello-kitty-face-png_2813791.png"
               alt="Sanrio Family"
               class="float-start mt-5 img-sanrio img-fluid">
        </div>

        <div class="col fade-in-slow">
          <div class="card shadow-lg border-0 mt-4">
            <div class="card-body sanrio-text" style="background:#FFF0F5; border-radius:30px;">
              <p class="lead">
                Selamat datang di Sanrio Fanclub, komunitas online khusus bagi para penggemar setia karakter-karakter ikonik
                dari Sanrio seperti Hello Kitty, My Melody, Cinnamoroll, dan masih banyak lagi!
                <span id="dots">...</span>
                <span id="more" style="display:none;">
                  Di sini kamu bisa berbagi kecintaan, bertukar cerita, mengakses berita terbaru, dan menemukan berbagai
                  konten eksklusif mulai dari wallpaper, fan art, hingga tips merchandise langka.
                  Bergabunglah dengan ribuan penggemar dari seluruh dunia untuk merayakan dunia penuh warna dan imajinasi
                  dari Sanrio.
                  <br><b>Sanrio Fanclub</b> — Tempat terbaik mengekspresikan cinta kamu pada dunia Sanrio!
                </span>
              </p>
              <a href="#" onclick="readMore(event)" id="myLink"
                 style="color:#7d9c36; font-weight:bold; text-decoration:none;">Read more</a>
            </div>
          </div>

          <div class="mt-4 fade-in-slow">
            <a href="form.php" class="btn">Gabung Sekarang</a>
            <a href="tampil.php" class="btn">Lihat Anggota</a>
            <a href="dataKarakter.php" class="btn">Lihat Karakter</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <footer class="text-center p-4 mt-4 fade-in-delay">
    &copy; 2025 - Made with ♡ by Biyan
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script>
    function readMore(event) {
      event.preventDefault();
      const dots = document.getElementById("dots");
      const moreText = document.getElementById("more");
      const linkText = document.getElementById("myLink");

      if (dots.style.display === "none") {
        dots.style.display = "inline";
        linkText.innerHTML = "Read more";
        moreText.style.display = "none";
      } else {
        dots.style.display = "none";
        linkText.innerHTML = "Read less";
        moreText.style.display = "inline";
      }
    }
  </script>

</body>
</html>
