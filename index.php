<?php
include "koneksi.php";

// Ambil data dari tabel grafik
$labels = [];
$values = [];

$result = mysqli_query($conn, "SELECT bulan, jumlah FROM grafik ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($result)) {
  $labels[] = $row['bulan'];
  $values[] = (int)$row['jumlah'];
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
  <title>Our Profile Company</title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap 4.6.2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome (ikon) -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f8f9fa, #eef4ff);
      color: #222;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* Navbar */
    .navbar-custom {
      background: rgba(15, 32, 39, 0.8);
      backdrop-filter: blur(8px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .navbar-custom .navbar-brand {
      font-family: 'Orbitron', sans-serif;
      font-size: 1.6rem;
      font-weight: 700;
      color: #ffffff !important;
      letter-spacing: 1px;
      display: flex;
      align-items: center;
    }

    .rpl-logo {
      background-color: red;
      padding: 5px;
      border-radius: 8px;
      margin-right: 8px;
    }

    .navbar-custom .nav-link {
      color: #e0e0e0 !important;
      transition: 0.3s;
      font-weight: 500;
    }

    .navbar-custom .nav-link:hover {
      color: #00e5ff !important;
    }

    .navbar-custom .nav-link.active {
      color: #00e5ff !important;
      font-weight: 700;
    }

    /* Hero Carousel */
    .carousel-item img {
      height: 90vh;
      object-fit: cover;
      filter: brightness(70%);
    }

    .carousel-caption p {
      font-size: 2rem;
      font-weight: 700;
      font-family: 'Orbitron', sans-serif;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
      animation: fadeInUp 1.5s ease;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Services */
    .services-section {
      padding: 80px 20px;
      background: linear-gradient(135deg, #f8f9fa, #e6f7ff);
    }

    .services-title {
      font-size: 2rem;
      font-weight: 700;
      font-family: 'Orbitron', sans-serif;
      background: linear-gradient(90deg, #007bff, #00c6ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .card {
      border-radius: 20px;
      backdrop-filter: blur(6px);
      background: rgba(255, 255, 255, 0.8);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      transition: transform 0.4s, box-shadow 0.4s;
    }

    .card:hover {
      transform: translateY(-12px) scale(1.03);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .card-body i {
      font-size: 2.5rem;
      margin-bottom: 15px;
      color: #007bff;
      transition: color 0.3s;
    }

    .card:hover i {
      color: #6610f2;
    }

    .service-img {
      max-width: 90px;
      height: auto;
      margin-bottom: 15px;
    }

    /* About */
    .promo-section {
      background: linear-gradient(135deg, #203a43, #2c5364, #0f2027);
      color: #fff;
      padding: 70px 20px;
    }

    .about-title {
      font-size: 2rem;
      font-family: 'Orbitron', sans-serif;
      margin-bottom: 20px;
      color: #00e5ff;
    }

    .promo-section h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
    }

    /* Contact */
    .contact-section {
      background: linear-gradient(90deg, #ff4b2b, #ff416c);
      color: #fff;
      padding: 60px 20px;
    }

    .contact-section h4 {
      font-family: 'Orbitron', sans-serif;
      font-size: 1.8rem;
      margin-bottom: 20px;
    }

    .contact-section a {
      color: #fff;
      font-weight: 600;
      transition: 0.3s;
    }

    .contact-section a:hover {
      color: #000;
    }

    /* Footer */
    footer {
      background: #0f2027;
      color: #fff;
      text-align: center;
      padding: 15px;
      font-size: 0.9rem;
    }

    /* Hamburger icon hitam */
    .navbar-toggler {
      border-color: #000;
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='black' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
    }
  </style>
</head>

<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
      <a class="navbar-brand" href="#">
        <img src="img/y.png" class="rpl-logo" alt="Logo" width="60" /> BOOO GARAGE
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup"
        aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a class="nav-link active" href="#">Home</a>
          <a class="nav-link" href="#services">Services</a>
          <a class="nav-link" href="#about">About</a>
          <a class="nav-link" href="#contact">Contact</a>
        </div>
      </div>
    </nav>
  </header>

  <!-- Carousel -->
  <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="img/rrrrr.png" class="d-block w-100" alt="..." />
        <div class="carousel-caption">
          <p>BOOO GARAGE!!!</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/ppppp.png" class="d-block w-100" alt="..." />
        <div class="carousel-caption">
          <p>BOOO GARAGE!!!</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/aaaaa.png" class="d-block w-100" alt="..." />
        <div class="carousel-caption">
          <p>BOOO GARAGE!!!</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Services -->
  <section id="services" class="services-section text-center">
    <div class="container">
      <div class="mb-5">
        <span class="services-title">Services</span>
      </div>
      <div class="row">
        <!-- Service 1 -->
        <div class="col-md-4 mb-4">
          <div class="card h-100 p-4">
            <div class="card-body">
              <i class="fas fa-car-side"></i>
              <h4 class="card-title mt-3">Bodykit & Eksterior</h4>
              <p class="card-text">Modifikasi bodykit custom untuk tampilan mobil yang lebih sporty dan unik.</p>
            </div>
          </div>
        </div>

        <!-- Service 2 -->
        <div class="col-md-4 mb-4">
          <div class="card h-100 p-4">
            <div class="card-body">
              <i class="fas fa-circle-notch"></i>
              <h4 class="card-title mt-3">Velg & Lampu</h4>
              <p class="card-text">Kami menyediakan pilihan velg premium dan lampu custom yang bikin beda.</p>
            </div>
          </div>
        </div>

        <!-- Service 3 -->
        <div class="col-md-4 mb-4">
          <div class="card h-100 p-4">
            <div class="card-body">
              <i class="fas fa-bolt"></i>
              <h4 class="card-title mt-3">Tuning Performa</h4>
              <p class="card-text">Dari remap ECU hingga upgrade mesin, kami siap tingkatkan performa mobilmu.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="promo-section text-center">
    <div class="container">
      <div class="about-title">About BOOO GARAGE</div>
      <p>BOOO GARAGE adalah bengkel otomotif yang hadir untuk memberikan solusi perawatan, perbaikan, dan modifikasi kendaraan dengan standar profesional. Kami percaya bahwa setiap kendaraan bukan hanya alat transportasi, tetapi juga bagian dari gaya hidup dan identitas pemiliknya.</p>
      <p>Dengan tim mekanik berpengalaman serta peralatan modern, BOOO GARAGE siap menangani berbagai kebutuhan mulai dari servis ringan, servis berat, perawatan rutin, body repair, detailing, hingga modifikasi custom sesuai keinginan pelanggan.</p>
      <p>Kami berkomitmen untuk memberikan:</p>
      <p>1. Pelayanan terbaik dengan hasil kerja yang rapi dan memuaskan.</p>
      <p>2. Harga transparan tanpa biaya tersembunyi.</p>
      <p>3. Kenyamanan pelanggan melalui layanan ramah dan profesional.</p>
      <p>4. Inovasi berkelanjutan dalam dunia otomotif, baik dari segi teknologi maupun tren modifikasi.</p>
      <p>📍 <strong>Di BOOO GARAGE, kepuasan pelanggan adalah prioritas utama kami.</strong></p>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="contact-section text-center">
    <div class="container">
      <h4>Contact</h4>
      <p>Email: <a href="mailto:contact@garasibooo.com">contact@garasibooo.com</a></p>
      <p>Phone: <a href="tel:+628123456789">+62 812 3456 789</a></p>
      <p>Address: Jl. Modifikasi No.123, Solo, Indonesia</p>

     <!-- Form Komentar -->
<div class="mt-4">
  <h5>Komentar</h5>
  <form id="commentForm" class="text-left" method="POST" action="simpan_komentar.php">
    <div class="form-group">
      <label for="name">Nama:</label>
      <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama Anda" required>
    </div>
    <div class="form-group">
      <label for="comment">Komentar:</label>
      <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Tulis komentar Anda..." required></textarea>
    </div>
    <button type="submit" class="btn btn-dark">Kirim</button>
  </form>

  <div id="commentList" class="mt-4 text-left">
    <?php
    include "koneksi.php";
    $result = mysqli_query($conn, "SELECT * FROM komentar ORDER BY tanggal DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='border p-2 rounded mb-2'>";
        echo "<strong>" . htmlspecialchars($row['nama']) . "</strong><br>";
        echo nl2br(htmlspecialchars($row['komentar']));
        echo "<br><small><i>" . $row['tanggal'] . "</i></small>";
        echo "</div>";
    }
    ?>
  </div>
</div>
</div>

  </section>

  <!-- Footer -->
  <footer>
    &copy; 2025 GARASI BOOO. All rights reserved.
  </footer>

  <!-- Tambahan Javascript untuk Latihan -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Menu aktif sesuai klik
    $(".nav-link").on("click", function () {
      $(".nav-link").removeClass("active");
      $(this).addClass("active");
    });

    // Smooth scroll (autoscroll)
    $(".nav-link").on("click", function (e) {
      if (this.hash !== "") {
        e.preventDefault();
        const target = this.hash;
        $("html, body").animate({
          scrollTop: $(target).offset().top - 70
        }, 600);
      }
    });

    // ChartJS di section About
   // Data dari PHP → JSON
const labels = <?php echo json_encode($labels); ?>;
const values = <?php echo json_encode($values); ?>;

// ChartJS
const ctx = document.createElement("canvas");
ctx.id = "myChart";
document.querySelector("#about .container").appendChild(ctx);

new Chart(ctx, {
  type: "bar",
  data: {
    labels: labels,
    datasets: [{
      label: "Jumlah Proyek",
      data: values,
      backgroundColor: "rgba(0, 229, 255, 0.7)"
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: { beginAtZero: true }
    }
  }
});


    // Simpan komentar sederhana
    $("#commentForm").on("submit", function (e) {
  e.preventDefault();
  $.ajax({
    url: "simpan_komentar.php",
    type: "POST",
    data: $(this).serialize(),
    success: function (res) {
      location.reload(); // refresh halaman biar komentar baru tampil
    }
  });
});

  </script>
</body>
</html>
