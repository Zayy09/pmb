@extends('layouts.main')

@section('title', 'ITSK – Beranda')

@section('content')

<!-- ====================== HERO FULLSCREEN ====================== -->
<section class="hero-full">
    <div class="hero-overlay"></div>

    <div class="hero-inner container">

        <!-- LEFT TEXT -->
        <div class="hero-left">
            <h1 class="hero-title">
                Selamat Datang di<br>
                <strong>ITSK RS dr. Soepraoen Malang</strong>
            </h1>

            <p class="hero-sub">
                Kampus kesehatan unggulan dengan fasilitas modern, tenaga ahli berpengalaman, 
                program studi terakreditasi, dan lingkungan belajar yang inovatif.
            </p>

            <div class="hero-ctas">
                <a href="#pendaftaran" class="btn btn-primary btn-floating">
                    Daftar Sekarang
                </a>
                <a href="#program" class="btn btn-outline btn-floating">
                    Lihat Program Studi
                </a>
            </div>
        </div>

        <!-- RIGHT CARD -->
        <div class="hero-right">
            <div class="card quick-card">
                <h3>Pendaftaran Dibuka</h3>
                <p>Gelombang 1 – Kuota terbatas, segera daftar.</p>

                <a href="#pendaftaran" class="btn btn-sm btn-primary btn-floating">
                    Mulai Daftar
                </a>
            </div>
        </div>

    </div>
</section>



<!-- ====================== PROGRAM STUDI ====================== -->
<section id="program" class="section">
    <div class="container">
        <h2 class="section-title">Program Studi Unggulan</h2>

        <div class="program-grid">

            <div class="program-card">
                <img src="{{ asset('images/prodi/infor.png') }}" class="prodi-img">
                <h3>Informatika</h3>
                <p>Kurikulum modern dengan fokus pada AI, Big Data, dan teknologi masa depan.</p>
            </div>

            <div class="program-card">
                <img src="{{ asset('images/prodi/farmasi.png') }}" class="prodi-img">
                <h3>Farmasi</h3>
                <p>Farmasi klinis & komunitas dengan praktik nyata dan laboratorium lengkap.</p>
            </div>

            <div class="program-card">
                <img src="{{ asset('images/prodi/perawat.png') }}" class="prodi-img">
                <h3>Keperawatan</h3>
                <p>Disiapkan untuk menjadi tenaga kesehatan profesional dan kompeten.</p>
            </div>

        </div>
    </div>
</section>



<!-- ====================== PENDAFTARAN ====================== -->
<section id="pendaftaran" class="section pendaftaran-section">
    <div class="container">

        <h2 class="form-title animate-fade">Formulir Pendaftaran Mahasiswa Baru</h2>
        <p class="form-sub animate-fade">Silakan isi data dengan lengkap untuk melanjutkan proses pendaftaran.</p>

        <!-- PROGRESS BAR -->
        <div class="progress-container">
            <div class="progress-bar" id="progress-bar"></div>

            <div class="progress-step step-active">1</div>
            <div class="progress-step">2</div>
            <div class="progress-step">3</div>
        </div>

        <!-- FORM -->
        <form id="pmbForm">

            <!-- STEP 1 -->
            <div class="form-step step-active animate-slide">
                <h3>Data Pribadi</h3>

                <input type="text" class="form-input" placeholder="Nama Lengkap" required>
                <input type="text" class="form-input" placeholder="NIK / No. KTP" required>
                <input type="date" class="form-input" required>

                <button type="button" class="btn btn-primary btn-floating next-btn">Lanjut</button>
            </div>

            <!-- STEP 2 -->
            <div class="form-step">
                <h3>Kontak & Alamat</h3>

                <input type="email" class="form-input" placeholder="Email Aktif" required>
                <input type="text" class="form-input" placeholder="Nomor WhatsApp" required>
                <textarea class="form-input" rows="3" placeholder="Alamat Lengkap" required></textarea>

                <div class="step-buttons">
                    <button type="button" class="btn btn-outline btn-floating prev-btn">Kembali</button>
                    <button type="button" class="btn btn-primary btn-floating next-btn">Lanjut</button>
                </div>
            </div>

            <!-- STEP 3 -->
            <div class="form-step">
                <h3>Pilihan Program Studi</h3>

                <select class="form-input" required>
                    <option disabled selected>Pilih Program Studi</option>
                    <option>Informatika</option>
                    <option>Farmasi</option>
                    <option>Keperawatan</option>
                </select>

                <select class="form-input" required>
                    <option disabled selected>Pilih Jalur Pendaftaran</option>
                    <option>Reguler</option>
                    <option>Beasiswa</option>
                    <option>Mandiri</option>
                </select>

                <div class="step-buttons">
                    <button type="button" class="btn btn-outline btn-floating prev-btn">Kembali</button>
                    <button class="btn btn-primary btn-floating">Kirim Pendaftaran</button>
                </div>
            </div>

        </form>

    </div>
</section>



<!-- ====================== BANTUAN ====================== -->
<section id="bantuan" class="section help-section">
    <div class="container help-container">

        <div class="help-text animate-fade">
            <h2 class="help-title">
                Anda Memiliki Kendala?<br>
                <span>Hubungi Kami</span>
            </h2>

            <form class="help-form">
                <input type="text" placeholder="Masukkan Nama Lengkap Anda" required>
                <textarea placeholder="Masukkan Kendala Anda" rows="5" required></textarea>

                <button class="btn btn-primary btn-floating">📩 Kirim Pesan</button>
            </form>
        </div>

        <!-- LOTTIE -->
        <div class="help-image animate-slide">
            <lottie-player
                src="{{ asset('lottie/helpdesk.json') }}"
                background="transparent"
                speed="1"
                style="width: 350px; height: 350px;"
                loop autoplay>
            </lottie-player>
        </div>

    </div>
</section>



<!-- ====================== KONTAK & MAP ====================== -->
<section id="kontak" class="section contact-section">
    <div class="container contact-container">

        <!-- LEFT : CONTACT INFO -->
        <div class="contact-info animate-fade">
            <h2 class="contact-title">Kontak Kampus</h2>

            <ul class="contact-list">
                <li>📍 Jl. S. Supriyadi No. 22 A, Malang, Jawa Timur</li>
                <li>📞 0812-3456-7890 (Admin PMB)</li>
                <li>✉️ pmb@itsk.ac.id</li>
                <li>🌐 www.itsk.ac.id</li>
            </ul>

            <div class="contact-socials">
                <a href="#">📘</a>
                <a href="#">📸</a>
                <a href="#">▶️</a>
                <a href="#">🎵</a>
            </div>
        </div>

        <!-- RIGHT : MAP -->
        <div class="map-container animate-slide">
            <h2 class="map-title">Lokasi Kampus ITSK</h2>

            <div class="map-wrapper">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3251.504960202732!2d112.63029907401048!3d-7.9786932920465174!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6290031cb0253%3A0x759b8a3f310bdde5!2sKampus%203%20Institut%20Teknologi%20Sains%20dan%20Kesehatan%20(ITSK)%20dr.%20Soepraoen!5e1!3m2!1sid!2sid!4v1765297661832!5m2!1sid!2sid"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

    </div>
</section>


@endsection
