<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Detail layanan - PT Polargate Indonesia Kreasi">
    <title>{{ $layanan->nama_layanan }} - PT Polargate Indonesia Kreasi</title>

    <link rel="icon" type="image/png" href="{{ asset('logo/favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #1e40af;
            --secondary: #3b82f6;
            --accent: #60a5fa;
            --dark: #1e3a8a;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #1f2937;
            background: #f8fafc;
        }

        .navbar {
            background: rgba(30, 64, 175, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .navbar-brand img { height: 55px; }
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem !important;
            position: relative;
            font-weight: 500;
            transition: all 0.3s;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: white;
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        .nav-link:hover::after, .nav-link.active::after { width: 80%; }
        .btn-login {
            background: white;
            color: var(--primary);
            padding: 0.6rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid white;
        }

        .detail-hero {
            padding: 140px 0 40px;
        }

        .detail-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.1);
            overflow: hidden;
        }

        .price-card {
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.12);
        }

        .badge-pill {
            background: #eff6ff;
            color: #2563eb;
            border-radius: 999px;
            padding: 0.4rem 0.9rem;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .footer {
            background: linear-gradient(135deg, var(--dark), var(--primary));
            color: white;
            padding: 4rem 0 2rem;
        }
        .footer h5 { font-weight: 700; margin-bottom: 1.5rem; font-size: 1.3rem; }
        .footer p, .footer a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: all 0.3s;
            line-height: 2.2;
        }
        .footer a:hover { color: white; padding-left: 5px; }
        .footer-social a {
            display: inline-block;
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 45px;
            margin-right: 1rem;
            transition: all 0.3s;
        }
        .footer-social a:hover {
            background: white;
            color: var(--primary) !important;
            transform: translateY(-5px);
            padding-left: 0;
        }

        @media (max-width: 992px) {
            .detail-hero { padding-top: 120px; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('landing') }}">
                <img src="{{ asset('images/logo/polargate-logo.png') }}" alt="Polargate Jasa" height="52">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('landing') }}#services">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#testimonials">Testimoni</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#contact">Kontak</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="detail-hero">
        <div class="container">
            <div class="mb-4">
                <a href="{{ route('landing') }}#services" class="text-decoration-none text-primary fw-semibold">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Layanan
                </a>
            </div>

            <div class="detail-card p-4 p-lg-5">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="rounded-4 overflow-hidden bg-light mb-4 position-relative" style="height: 320px;">
                            <a href="#"
                               class="d-block w-100 h-100"
                               data-bs-toggle="modal"
                               data-bs-target="#detailMediaModal"
                               data-title="{{ $layanan->nama_layanan }}"
                               data-image="{{ $layanan->gambar_url }}"
                               data-video="{{ $layanan->has_video ? ($layanan->youtube_embed_url ?? $layanan->video_url) : '' }}"
                               aria-label="Lihat media {{ $layanan->nama_layanan }}">
                                <img src="{{ $layanan->gambar_url }}" alt="{{ $layanan->nama_layanan }}" class="w-100 h-100" style="object-fit: cover;">
                                @if($layanan->has_video)
                                    <span class="badge bg-dark position-absolute bottom-0 end-0 m-3">
                                        <i class="fas fa-play me-1"></i>Video
                                    </span>
                                @endif
                            </a>
                        </div>
                        <span class="badge-pill">{{ $layanan->kategori }}</span>
                        <h2 class="fw-bold mt-3">{{ $layanan->nama_layanan }}</h2>
                        <p class="text-muted mb-4">{{ $layanan->deskripsi }}</p>

                        @if($layanan->paket->count() > 0)
                            <div class="mb-4">
                                <h5 class="fw-semibold mb-3">Paket Tersedia</h5>
                                <div class="row g-3">
                                    @foreach($layanan->paket as $paket)
                                        <div class="col-md-6">
                                            <div class="border rounded-4 p-3 h-100">
                                                <div class="fw-semibold">{{ $paket->nama_paket }}</div>
                                                <div class="text-muted small">{{ $paket->deskripsi }}</div>
                                                <div class="text-primary fw-semibold mt-2">Rp {{ number_format($paket->harga, 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($layanan->addons->count() > 0)
                            <div>
                                <h5 class="fw-semibold mb-3">Add-on</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($layanan->addons as $addon)
                                        <span class="badge bg-light text-dark border">
                                            {{ $addon->nama_addon }} (Rp {{ number_format($addon->harga, 0, ',', '.') }})
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-4">
                        <div class="price-card bg-white border rounded-4 p-4 mb-4">
                            <div class="text-muted small">Mulai dari</div>
                            <div class="h4 text-primary fw-bold">Rp {{ number_format($layanan->harga_mulai, 0, ',', '.') }}</div>
                            <div class="text-muted small mb-3">Login/daftar hanya saat melakukan pemesanan.</div>
                            <a href="{{ auth()->check() ? route('client.pesanan.create', $layanan) : route('login', ['redirect' => route('client.pesanan.create', $layanan)]) }}" class="btn btn-primary w-100">
                                <i class="fas fa-arrow-right me-2"></i>Pesan Sekarang
                            </a>
                        </div>
                        @if($layananTerkait->count() > 0)
                            <div class="border rounded-4 p-4 bg-white">
                                <h6 class="fw-semibold mb-3">Layanan Terkait</h6>
                                @foreach($layananTerkait as $terkait)
                                    <a href="{{ route('public.layanan.show', $terkait) }}" class="text-decoration-none text-dark">
                                        <div class="border rounded-3 p-3 mb-2 hover-shadow">
                                            <div class="fw-semibold">{{ $terkait->nama_layanan }}</div>
                                            <div class="text-muted small">Mulai dari Rp {{ number_format($terkait->harga_mulai, 0, ',', '.') }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5>PT Polargate Indonesia Kreasi</h5>
                    <p>Solusi terpercaya untuk kebutuhan multimedia dan IT bisnis Anda. Bersama kami, wujudkan transformasi digital perusahaan Anda.</p>
                    <div class="footer-social mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5>Layanan Multimedia</h5>
                    <p><a href="{{ route('landing') }}#services">Animasi 3D</a></p>
                    <p><a href="{{ route('landing') }}#services">Visual Effect</a></p>
                    <p><a href="{{ route('landing') }}#services">Video Company Profile</a></p>
                    <p><a href="{{ route('landing') }}#services">TVC (TV Commercial)</a></p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5>Layanan IT</h5>
                    <p><a href="{{ route('landing') }}#services">Web Developer</a></p>
                    <p><a href="{{ route('landing') }}#services">Apps Developer</a></p>
                    <p><a href="{{ route('login') }}">Login Client</a></p>
                    <p><a href="{{ route('register') }}">Daftar Sekarang</a></p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Kontak</h5>
                    <p><i class="fab fa-whatsapp me-2"></i>+62 812-3456-7890</p>
                    <p><i class="fas fa-envelope me-2"></i>info@polargate.id</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i>Jakarta, Indonesia</p>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.2); margin: 2.5rem 0 1.5rem;">
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} PT Polargate Indonesia Kreasi. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <div class="modal fade" id="detailMediaModal" tabindex="-1" aria-labelledby="detailMediaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailMediaLabel">Media Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="detailMediaContent"></div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const detailMediaModal = document.getElementById('detailMediaModal');
        if (detailMediaModal) {
            detailMediaModal.addEventListener('show.bs.modal', event => {
                const trigger = event.relatedTarget;
                const imageUrl = trigger ? trigger.getAttribute('data-image') : '';
                const videoUrl = trigger ? trigger.getAttribute('data-video') : '';
                const title = trigger ? trigger.getAttribute('data-title') : 'Media Layanan';
                const content = document.getElementById('detailMediaContent');
                const label = document.getElementById('detailMediaLabel');

                if (label) label.textContent = title || 'Media Layanan';
                if (!content) return;

                if (videoUrl) {
                    const src = `${videoUrl}${videoUrl.includes('?') ? '&' : '?'}autoplay=1`;
                    content.innerHTML = `
                        <div class="ratio ratio-16x9">
                            <iframe src="${src}" title="Video layanan" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    `;
                } else if (imageUrl) {
                    content.innerHTML = `
                        <img src="${imageUrl}" alt="${title || 'Gambar layanan'}" class="w-100" style="max-height: 520px; object-fit: contain;">
                    `;
                } else {
                    content.innerHTML = '<div class="p-4 text-center text-muted">Media tidak tersedia.</div>';
                }
            });
            detailMediaModal.addEventListener('hidden.bs.modal', () => {
                const content = document.getElementById('detailMediaContent');
                if (content) content.innerHTML = '';
            });
        }
    </script>
</body>
</html>
