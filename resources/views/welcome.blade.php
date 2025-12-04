<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BKK Online - SMK Negeri 1 Surabaya</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @include('style.index')
</head>

<body>

    @include('header')

    <!-- Hero Section -->
    <section class="hero-section" id="beranda">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content">
                    <h1 class="hero-title">Wujudkan Karir Impianmu Bersama BKK SMKN 1 Surabaya</h1>
                    <p class="hero-subtitle">Platform terpercaya yang menghubungkan lulusan terbaik dengan perusahaan
                        berkelas. Raih masa depan cemerlang dengan bimbingan profesional dan akses eksklusif ke ribuan
                        lowongan kerja.</p>
                    <div class="hero-buttons">
                        <a href="#daftar" class="btn btn-light btn-hero">Mulai Sekarang</a>
                        <a href="#layanan" class="btn btn-outline-light btn-hero">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-number">2,500+</div>
                        <div class="stat-label">Alumni Tersalurkan</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-number">350+</div>
                        <div class="stat-label">Perusahaan Partner</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-number">95%</div>
                        <div class="stat-label">Tingkat Penempatan</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-number">4.9/5</div>
                        <div class="stat-label">Rating Kepuasan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="layanan">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Layanan Unggulan Kami</h2>
                <p class="section-subtitle">Solusi komprehensif untuk persiapan karir dan penempatan kerja yang optimal
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h3 class="feature-title">Lowongan Kerja Eksklusif</h3>
                        <p>Akses ribuan lowongan kerja dari perusahaan terkemuka yang hanya tersedia untuk alumni SMKN 1
                            Surabaya. Update setiap hari dengan posisi yang sesuai keahlianmu.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3 class="feature-title">Bimbingan Karir Profesional</h3>
                        <p>Konsultasi langsung dengan career coach berpengalaman untuk membantu merencanakan jalur karir
                            yang tepat dan memaksimalkan potensimu di dunia kerja.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3 class="feature-title">Pelatihan & Workshop</h3>
                        <p>Program pelatihan soft skill dan hard skill secara berkala, termasuk interview preparation,
                            CV writing, dan workshop industri untuk meningkatkan daya saing.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3 class="feature-title">Job Matching Cerdas</h3>
                        <p>Sistem AI yang mencocokkan profilmu dengan lowongan yang paling sesuai, meningkatkan peluang
                            diterima hingga 3x lipat dibanding melamar secara manual.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <h3 class="feature-title">Alumni Network</h3>
                        <p>Bergabung dengan komunitas alumni yang solid, saling berbagi pengalaman, informasi lowongan,
                            dan membangun koneksi profesional yang berharga.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h3 class="feature-title">Sertifikasi Kompetensi</h3>
                        <p>Dapatkan sertifikasi kompetensi yang diakui industri untuk memperkuat CV dan meningkatkan
                            kepercayaan diri saat melamar ke perusahaan impian.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title text-white">Cerita Sukses Alumni</h2>
                <p class="section-subtitle text-white opacity-75">Mereka telah meraih karir impian bersama BKK SMKN 1
                    Surabaya</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <p class="testimonial-text">"BKK SMKN 1 Surabaya benar-benar membantu saya menemukan pekerjaan
                            impian di perusahaan multinasional. Proses bimbingannya sangat profesional dan supportif!"
                        </p>
                        <div class="testimonial-author">Andi Pratama</div>
                        <div class="testimonial-position">Software Engineer - PT Tokopedia</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <p class="testimonial-text">"Workshop dan pelatihan yang diberikan sangat aplikatif. Dalam
                            waktu 2 minggu setelah lulus, saya sudah diterima kerja berkat persiapan dari BKK."</p>
                        <div class="testimonial-author">Siti Nurhaliza</div>
                        <div class="testimonial-position">Graphic Designer - Gojek Indonesia</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <p class="testimonial-text">"Sistem job matching-nya luar biasa! Saya langsung dapat
                            rekomendasi pekerjaan yang sesuai dengan skill dan passion saya. Terima kasih BKK!"</p>
                        <div class="testimonial-author">Rudi Hermawan</div>
                        <div class="testimonial-position">Network Engineer - Telkom Indonesia</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="daftar">
        <div class="container text-center">
            <h2 class="cta-title">Siap Memulai Perjalanan Karirmu?</h2>
            <p class="mb-4" style="font-size: 1.2rem; opacity: 0.9;">
                Bergabunglah dengan ribuan alumni yang telah sukses berkarir. Daftarkan dirimu sekarang dan dapatkan
                akses penuh ke semua layanan BKK.
            </p>

            @php
                $hasApplicant = \App\Models\Applicant::where('user_id', auth()->id())->exists();
            @endphp

            @if ($hasApplicant)
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-hero">Lihat Status Pendaftaran</a>
            @else
                <a href="{{ route('applicants.create') }}" class="btn btn-light btn-hero">Daftar Gratis Sekarang</a>
            @endif

        </div>
    </section>


    <!-- Footer -->
    <footer class="footer" id="kontak">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h4 class="footer-title">BKK SMKN 1 Surabaya</h4>
                    <p style="color: #94a3b8; line-height: 1.8;">Platform Bursa Kerja Khusus yang berkomitmen
                        menghubungkan talenta muda terbaik dengan peluang karir cemerlang di berbagai industri.</p>
                    <div class="mt-3">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h4 class="footer-title">Menu</h4>
                    <a href="#beranda" class="footer-link">Beranda</a>
                    <a href="#layanan" class="footer-link">Layanan</a>
                    <a href="#lowongan" class="footer-link">Lowongan</a>
                    <a href="#tentang" class="footer-link">Tentang Kami</a>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h4 class="footer-title">Layanan</h4>
                    <a href="#" class="footer-link">Konsultasi Karir</a>
                    <a href="#" class="footer-link">Pelatihan & Workshop</a>
                    <a href="#" class="footer-link">Job Matching</a>
                    <a href="#" class="footer-link">Sertifikasi</a>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h4 class="footer-title">Kontak</h4>
                    <a href="#" class="footer-link"><i class="fas fa-map-marker-alt me-2"></i>Jl. Raya Smea
                        No.1, Surabaya</a>
                    <a href="#" class="footer-link"><i class="fas fa-phone me-2"></i>(031) 1234567</a>
                    <a href="#" class="footer-link"><i
                            class="fas fa-envelope me-2"></i>bkk@smkn1surabaya.sch.id</a>
                </div>
            </div>
            <hr style="border-color: rgba(255, 255, 255, 0.1); margin: 2rem 0;">
            <div class="text-center" style="color: #94a3b8;">
                <p>&copy; 2024 BKK SMKN 1 Surabaya. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 5px 30px rgba(0, 0, 0, 0.15)';
            } else {
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            }
        });

        // Animate stats on scroll
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.stat-card, .feature-card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>

</html>
