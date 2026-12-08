<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="shortcut icon"
      href="{{ asset('assets/img/logo/logo-icon.png') }}"
      type="image/x-icon"
    />
    <title>AntriSawit - transport & logistics</title>
                <!-- font-awesome/6.2.1 -->
        <!-- font-awesome/6.2.1 -->
    <link
      rel="stylesheet"
      href="https://cloudflare.com"
    />
    <!-- bootstrap@5.0.2 -->
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />

    <!-- Link Swiper's CSS -->
    <link
      rel="stylesheet"
      href="https://jsdelivr.net"
    />


    <!-- animate.css -->
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}" />
    <!-- custome css -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <!-- custome media query -->
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
  </head>

  <body>
    <!-- navbar section start -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
      <div class="container">
        <a href="{{ route('home') }}" style="display: flex; align-items: center; text-decoration: none;">
    <img src="{{ asset('assets/img/logo/logo-icon.png') }}" alt="AntriSawit" style="height: 40px; margin-right: 10px;">
    <span style="font-weight: 700; font-size: 20px; color: #1e293b;">AntriSawit</span>
</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            
    @guest
    <div style="display: flex; align-items: center; gap: 22px;">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('home') }}#about">About Us</a>
        <a href="{{ route('home') }}#contact">Contact</a>
        <a href="#services">Services</a>
        <a href="{{ route('login') }}">Login</a>
    </div>
@endguest
@auth
    @if(Auth::user()->role === 'admin')
        <!-- Hanya muncul saat ADMIN login (tulisan abu-abu otomatis hilang) -->
        <li style="margin-right: 18px;"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('admin.users.index') }}">User</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('admin.sopir.index') }}">Sopir</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('admin.antrean.index') }}">Antrean</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('admin.penimbangan.index') }}">Penimbangan</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('admin.riwayat.index') }}">Riwayat</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('admin.laporan.index') }}">Laporan</a></li>
    @else
        <!-- Hanya muncul saat USER (Pemasok) login -->
        <li style="margin-right: 18px;"><a href="{{ route('user.dashboard') }}">Info Antrean</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('user.pengiriman.create') }}">Daftar Pengiriman</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('user.riwayat') }}">Riwayat</a></li>
        <li style="margin-right: 18px;"><a href="{{ route('user.profil') }}">Profil</a></li>
    @endif

    <li>
        <form action="{{ route('auth.logout') }}" method="POST" style="display: inline; margin: 0;">
            @csrf
            <button type="submit" style="background: none; border: none; color: #dc2626; font-weight: 600; cursor: pointer; padding: 0;">
                Logout
            </button>
        </form>
    </li>
@endauth


          </ul>
        </div>
      </div>
    </nav>
    <!-- navbar section end -->
    <div class="container" style="margin-top: 120px; margin-bottom: 50px;">
    @yield('content')
</div>

    <!-- carousel section start -->

    <div
      id="carouselExampleControls"
      class="carousel slide"
      data-bs-ride="carousel"
    >
      <div class="carousel-inner">
        <!-- single slid section start  -->
        <div class="carousel-item active">
          <div class="carousel-bg"></div>
          <div class="carousel-caption">
            <h2
              class="display-1 fw-bold wow fadeInDown"
              style="visibility: visible; animation-name: fadeInDown"
            >
              Sistem Antrian Pengiriman <br />TBS ke Pabrik Kelapa Sawit
            </h2>
            <p
              class="wow fadeInUp"
              data-wow-delay="300ms"
              style="
                visibility: visible;
                animation-delay: 300ms;
                animation-name: fadeInUp;
              "
            >
              Atur jadwal pengiriman, dapatkan nomor antrian otomatis, dan pantau posisi antrean truk secara real-time untuk mencegah penumpukan kendaraan dan menjaga mutu buah.
            </p>
            <button
              class="btn primary-btn wow fadeInLeft"
              data-wow-delay="600ms"
              style="
                visibility: visible;
                animation-delay: 600ms;
                animation-name: fadeInLeft;
              "
            >
              Discover more
            </button>
          </div>
        </div>
        <!-- single slid section end  -->
        <!-- single slid section start  -->
        <div class="carousel-item">
          <div class="carousel-bg"></div>
          <div class="carousel-caption">
            <h2
              class="display-1 fw-bold wow fadeInDown"
              style="visibility: visible; animation-name: fadeInDown"
            >
              We’re Global <br />Logistics Partners
            </h2>
            <p
              class="wow fadeInUp"
              data-wow-delay="300ms"
              style="
                visibility: visible;
                animation-delay: 300ms;
                animation-name: fadeInUp;
              "
            >
              There are many of passages of lorem Ipsum, but the majori <br />
              have suffered alteration in some form.
            </p>
            <button
              class="btn primary-btn wow fadeInLeft"
              data-wow-delay="600ms"
              style="
                visibility: visible;
                animation-delay: 600ms;
                animation-name: fadeInLeft;
              "
            >
              Discover more
            </button>
          </div>
        </div>
        <!-- single slid section end  -->
        <!-- single slid section start  -->
        <div class="carousel-item">
          <div class="carousel-bg"></div>
          <div class="carousel-caption">
            <h2
              class="display-1 fw-bold wow fadeInDown"
              style="visibility: visible; animation-name: fadeInDown"
            >
              We’re Global <br />Logistics Partners
            </h2>
            <p
              class="wow fadeInUp"
              data-wow-delay="300ms"
              style="
                visibility: visible;
                animation-delay: 300ms;
                animation-name: fadeInUp;
              "
            >
              There are many of passages of lorem Ipsum, but the majori <br />
              have suffered alteration in some form.
            </p>
            <button
              class="btn primary-btn wow fadeInLeft"
              data-wow-delay="600ms"
              style="
                visibility: visible;
                animation-delay: 600ms;
                animation-name: fadeInLeft;
              "
            >
              Discover more
            </button>
          </div>
        </div>
        <!-- single slid section end  -->
      </div>
      <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExampleControls"
        data-bs-slide="prev"
      >
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExampleControls"
        data-bs-slide="next"
      >
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
    <!-- carousel section end -->
    <!-- service section start -->
    <div class="service-section py-5">
      <div class="container py-5">
        <div class="row">
          <div class="col-md-4">
            <!-- single item start  -->
            <div
              class="card my-5 my-md-0 wow fadeInUp"
              style="visibility: visible; animation-name: fadeInUp"
            >
              <div class="card-icon">
                <i class="fa-solid fa-plane"></i>
              </div>
              <div class="card-body">
                <h5 class="card-title fw-bold">Air Freight</h5>
                <p class="card-text mt-4">
                  Lorem ipsum dolor sit amet, consectetur notted adipisicing
                  elit sed do eiusmod.
                </p>
              </div>
              <div class="img-box">
                <img
                  src="{{ asset('assets/img/service/top-service-1.jpg') }}"
                  class="card-img-bottom"
                  alt="..."
                />
              </div>
              <!-- single item end  -->
            </div>
          </div>
          <div class="col-md-4">
            <!-- single item start  -->

            <div
              class="card my-5 my-md-0 mt-md-5 wow fadeInUp"
              data-wow-delay="300ms"
              style="visibility: visible; animation-name: fadeInUp"
            >
              <div class="card-icon">
                <i class="fa-solid fa-ship"></i>
              </div>
              <div class="card-body">
                <h5 class="card-title">Ocean Freight</h5>
                <p class="card-text mt-4">
                  Lorem ipsum dolor sit amet, consectetur notted adipisicing
                  elit sed do eiusmod.
                </p>
              </div>
              <div class="img-box">
                <img
                  src="{{ asset('assets/img/service/top-service-2.jpg') }}"
                  class="card-img-bottom"
                  alt="..."
                />
              </div>
            </div>
            <!-- single item end  -->
          </div>
          <div class="col-md-4">
            <!-- single item start  -->

            <div
              class="card my-5 my-md-0 wow fadeInUp"
              data-wow-delay="600ms"
              style="
                visibility: visible;
                animation-delay: 600ms;
                animation-name: fadeInUp;
              "
            >
              <div class="card-icon">
                <i class="fa-solid fa-truck"></i>
              </div>
              <div class="card-body">
                <h5 class="card-title">Road Transport</h5>
                <p class="card-text mt-4">
                  Lorem ipsum dolor sit amet, consectetur notted adipisicing
                  elit sed do eiusmod.
                </p>
              </div>
              <div class="img-box">
                <img
                  src="{{ asset('assets/img/service/top-service-3.jpg') }}"
                  class="card-img-bottom"
                  alt="..."
                />
              </div>
            </div>
            <!-- single item end  -->
          </div>
        </div>
        <div class="services-text">
          <p class="text-center fw-bold">
            You can also find our
            <strong class="text-white"> Warehousing Solution </strong> to
            logistics around the world
          </p>
        </div>
      </div>
    </div>
    <!-- service section end -->
    <!-- about section start -->
<section id="about" style="scroll-margin-top: 90px;" class="about-section">
      <div class="container">
        <div class="row">
          <div class="col-md-6 order-2">
            <div class="about-content">
              <div class="about-info p-5">
                <div class="sec-title">
                  <h3 class="sub-title">WELCOME TO ANTRISAWIT</h3>
                  <h2>Solusi Digitalisasi Antrean Bongkar Muat PKS</h2>
                </div>

                <p class="mb-3">
                  Menggantikan pencatatan manual di pos pabrik agar urutan bongkar muat lebih adil, transparan, dan mengurangi risiko TBS menginap (restan) yang menurunkan rendemen minyak sawit.
                </p>
                <blockquote class="blockquote mb-4">
                  <p>
                    You can simplifying your freight & logistics needs with a
                    personal approach on AntriSawit company.
                  </p>
                </blockquote>

                <div class="row">
                  <div class="col-12 col-md-7">
                    <ul>
                      <li class="py-3">
                        <i class="fa-solid fa-user-shield"></i> Safety and
                        reliable service
                      </li>
                      <li>
                        <i class="fa-solid fa-calendar-days"></i> On - time
                        delivery service
                      </li>
                    </ul>
                  </div>
                  <div class="col-12 col-md-5">
                    <div class="youtube-btn">
                      <img src="{{ asset('assets/img/about/about-3.jpg') }}" alt="" />
                      <div class="wrapper">
                        <div class="video-main">
                          <div class="promo-video">
                            <div class="waves-block">
                              <div class="waves wave-1"></div>
                              <div class="waves wave-2"></div>
                              <div class="waves wave-3"></div>
                            </div>
                          </div>
                          <a
                            href="https://www.youtube.com/"
                            target="_blank"
                            class="video"
                            ><i class="fa fa-play"></i
                          ></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 order-1">
            <div class="about-banner">
              <div class="about-expert-info text-white px-3">
                <h2 class="fs-1">30</h2>
                <p class="fs-4">Years of work experience</p>
              </div>
              <div class="about-banner-img shadow d-none d-md-block">
                <img
                  class="img-fluid"
                  src="{{ asset('assets/img/about/about-2.jpg') }}"
                  alt=""
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- about section end -->
    <!-- work section start -->
    <section class="work-area pt-5">
      <div class="container">
        <div class="sec-title text-center">
          <h3 class="sub-title">HOW WE WORK</h3>
          <h2>
            Pengiriman TBS ke Pabrik
            <br />
            lebih tertib & transparan
          </h2>
        </div>

        <div class="row">
          <div class="col-md-3">
            <!-- single item start  -->
            <div
              class="work-block wow fadeInUp animated"
              style="visibility: visible; animation-name: fadeInUp"
            >
              <div class="work-card">
                <div class="work-card-body">
                  <div class="work-card-icon">
                    <i class="fa-solid fa-box"></i>
                  </div>
                  <h4>Registrasi & Data Armada</h4>
                  <p>
                    Pemasok mendaftarkan akun beserta data sopir dan nomor polisi kendaraan.
                  </p>
                </div>
                <a href="#" class="work-btn">
                  <span class="count">
                    <span>01</span>
                  </span>
                  <span class="work-btn-title">more detail</span>
                </a>
              </div>
            </div>
            <!-- single item end  -->
          </div>
          <div class="col-md-3">
            <!-- single item start  -->
            <div
              class="work-block wow fadeInUp animated"
              data-wow-delay="300ms"
              style="
                visibility: visible;
                animation-delay: 300ms;
                animation-name: fadeInUp;
              "
            >
              <div class="work-card">
                <div class="work-card-body">
                  <div class="work-card-icon">
                    <i class="fa-solid fa-box"></i>
                  </div>
                  <h4>Ambil Nomor Antrian</h4>
                  <p>
                    Input rencana pengiriman dan perkiraan berat TBS untuk mendapat nomor antrian otomatis.
                  </p>
                </div>
                <a href="#" class="work-btn">
                  <span class="count">
                    <span>02</span>
                  </span>
                  <span class="work-btn-title">more detail</span>
                </a>
              </div>
            </div>
            <!-- single item end  -->
          </div>
          <div class="col-md-3">
            <!-- single item start  -->
            <div
              class="work-block wow fadeInUp animated"
              data-wow-delay="600ms"
              style="
                visibility: visible;
                animation-delay: 600ms;
                animation-name: fadeInUp;
              "
            >
              <div class="work-card">
                <div class="work-card-body">
                  <div class="work-card-icon">
                    <i class="fa-solid fa-box"></i>
                  </div>
                  <h4>Pemanggilan Real-Time</h4>
                  <p>
                    Pantau antrean aktif dengan status jelas (Menunggu, Dipanggil, Diproses).
                  </p>
                </div>
                <a href="#" class="work-btn">
                  <span class="count">
                    <span>03</span>
                  </span>
                  <span class="work-btn-title">more detail</span>
                </a>
              </div>
            </div>
            <!-- single item end  -->
          </div>
          <div class="col-md-3">
            <!-- single item start  -->
            <div
              class="work-block wow fadeInUp animated"
              data-wow-delay="900ms"
              style="
                visibility: visible;
                animation-delay: 900ms;
                animation-name: fadeInUp;
              "
            >
              <div class="work-card">
                <div class="work-card-body">
                  <div class="work-card-icon">
                    <i class="fa-solid fa-box"></i>
                  </div>
                  <h4>Penimbangan & Rekap</h4>
                  <p>
                    Pencatatan berat bermuatan dan berat kosong untuk menghitung berat bersih TBS secara akurat.
                  </p>
                </div>
                <a href="#" class="work-btn">
                  <span class="count">
                    <span>04</span>
                  </span>
                  <span class="work-btn-title">more detail</span>
                </a>
              </div>
            </div>
            <!-- single item end  -->
          </div>
        </div>
      </div>
    </section>
    <!-- work section end -->
    <!-- fun fact section start -->
    <section class="fact-section py-5">
      <div class="bg-image"></div>
      <div class="sec-bg py-5">
        <div class="sec-title text-center mt-5">
          <h2 class="text-white fw-bold">
            Customers
            <br />
            trust our company
          </h2>
          <button class="btn primary-btn mt-5">DAFTAR PENGIRIMAN</button>
        </div>
      </div>
      <div class="container fact-counter">
        <div class="row">
          <div class="row">
    <!-- Kotak 1: Total Akun Pemasok -->
    <div class="col-12 col-md-4">
        <!-- single item start -->
        <div class="fact-card">
            <div class="fact-icon-card">
                <img src="{{ asset('assets/icons/funfact-1.png') }}" alt="">
            </div>
            <div class="fact-card-body">
                <div class="cont-box">
                    <span id="counter">{{ \App\Models\User::where('role', 'user')->count() }}</span>
                </div>
                <h4>Pemasok Terdaftar</h4>
            </div>
        </div>
        <!-- single item end -->
    </div>

    <!-- Kotak 2: Total Data Sopir & Armada -->
    <div class="col-12 col-md-4">
        <!-- single item start -->
        <div class="fact-card">
            <div class="fact-icon-card">
                <img src="{{ asset('assets/icons/funfact-2.png') }}" alt="">
            </div>
            <div class="fact-card-body">
                <div class="cont-box">
                    <span id="counter">{{ \App\Models\Sopir::count() }}</span>
                </div>
                <h4>Sopir & Armada Truk</h4>
            </div>
        </div>
        <!-- single item end -->
    </div>

    <!-- Kotak 3: Total Pengiriman / Antrean Masuk -->
    <div class="col-12 col-md-4">
        <!-- single item start -->
        <div class="fact-card">
            <div class="fact-icon-card">
                <img src="{{ asset('assets/icons/funfact-3.png') }}" alt="">
            </div>
            <div class="fact-card-body">
                <div class="cont-box">
                    <span id="counter">{{ \App\Models\Pengiriman::count() }}</span>
                </div>
                <h4>Total Pengiriman TBS</h4>
            </div>
        </div>
        <!-- single item end -->
    </div>
</div>
            <!-- single item end -->
          </div>
        </div>
      </div>
    </section>
    <!-- fun fact section end -->
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- team Section end -->
    <!-- faqs Section start -->
    <section class="faqs py-5">
      <div class="container py-5">
        <div class="row">
          <div class="col-md-7">
            <div class="faqs-content">
              <div class="faqs-info">
                <div class="sec-title">
                  <h3 class="sub-title">PERTANYAAN UMUM (FAQ)</h3>
                  <h2>Informasi penting seputar
                    <br />antrean pengiriman TBS</h2>
                </div>
                <!-- single faq item start  -->
                <div class="faq-block">
                  <div class="faq-content">
                    <i class="faq-icon fa-solid fa-arrow-right"></i>
                    <h4>Urutan Bongkar Muat Adil</h4>
                    <p>
                      Antrean diproses berurutan sesuai nomor tiket digital yang diterbitkan sistem saat pendaftaran.
                    </p>
                  </div>
                </div>
                <!-- single faq item end  -->
                <!-- single faq item start  -->
                <div class="faq-block">
                  <div class="faq-content">
                    <i class="faq-icon fa-solid fa-arrow-right"></i>
                    <h4>Cegah TBS Menginap (Restan)</h4>
                    <p>
                      Jadwal kedatangan terukur membantu menjaga kesegaran buah dan kualitas rendemen minyak sawit.
                    </p>
                  </div>
                </div>
                <!-- single faq item end  -->
              </div>
            </div>
          </div>
          <div class="col-md-5">
            <div class="faq-box-modern">
    <style>
        .faq-item-native {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 22px;
        }
        .faq-item-native:last-child {
            border-bottom: none;
        }
        .faq-item-native summary {
            font-weight: 700;
            font-size: 16px;
            color: #1e293b;
            cursor: pointer;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .faq-item-native summary::-webkit-details-marker {
            display: none;
        }
        .faq-item-native summary::after {
            content: '+';
            color: #f37021;
            font-size: 22px;
            font-weight: bold;
            margin-left: 15px;
        }
        .faq-item-native[open] summary {
            color: #f37021;
        }
        .faq-item-native[open] summary::after {
            content: '−';
        }
        .faq-item-native p {
            margin-top: 12px;
            margin-bottom: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }
    </style>

    <!-- Pertanyaan 1 -->
    <details class="faq-item-native" open>
        <summary>Bagaimana cara mendapatkan nomor antrian pengiriman TBS?</summary>
        <p>Pemasok cukup melakukan registrasi atau login, lalu mengisi formulir pengiriman (tanggal, nama sopir, nomor polisi, dan perkiraan berat TBS) untuk memperoleh nomor antrian otomatis.</p>
    </details>

    <!-- Pertanyaan 2 -->
    <details class="faq-item-native">
        <summary>Apa saja data yang perlu disiapkan saat mendaftar pengiriman?</summary>
        <p>Siapkan tanggal rencana pengiriman, nama lengkap sopir, nomor polisi kendaraan, jenis truk, serta estimasi berat muatan TBS dalam satuan kilogram (Kg).</p>
    </details>

    <!-- Pertanyaan 3 -->
    <details class="faq-item-native">
        <summary>Bagaimana cara memantau giliran truk saya dipanggil?</summary>
        <p>Anda dapat memantau nomor antrian yang sedang dilayani secara real-time pada halaman Informasi Antrean dengan status Menunggu, Dipanggil, Diproses, hingga Selesai.</p>
    </details>

    <!-- Pertanyaan 4 -->
    <details class="faq-item-native">
        <summary>Bagaimana perhitungan berat bersih TBS dilakukan?</summary>
        <p>Petugas pabrik mencatat berat kendaraan saat bermuatan penuh dan berat kendaraan kosong setelah bongkar muat untuk menghitung berat bersih (netto) TBS secara otomatis dan transparan.</p>
    </details>
</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- faqs Section end -->
    <!-- call-to-action Section start -->
    <section class="call-to-action">
      <div class="container">
        <div class="call-to-action-box p-5">
          <div class="row py-3">
            <div class="col-md-6">
              <h2>Fastest & secure way to transport anything anytime</h2>
            </div>
            <div
              class="col-md-6 d-flex mt-5 mt-md-0 justify-content-sm-center justify-content-md-end align-items-center"
            >
              <div>
                <button class="btn primary-btn">Discover more</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- call-to-action Section end -->
    <!-- footer Section start -->
<footer id="contact" class="footer-section">
      <div class="big-footer">
        <div class="container">
          <div class="row">
            <div class="col-md-4 p-3">
              <img class="img-fluid" src="{{ asset('assets/img/logo/logo-2.png') }}" alt="" />
              <p>
                Sistem digital manajemen antrean dan penimbangan Tandan Buah Segar (TBS) kelapa sawit untuk distribusi yang lebih tertib, cepat, dan transparan.
              </p>
                </div>
              </form>
            </div>
            <div class="col-md-4">
              <h5>Contact</h5>
              <ul class="contact-list">
                <li>
                  <i class="fa-solid fa-square-phone-flip"></i>
                  <strong>Phone</strong>
                  <a href="tel:+6281266648201">+62 812 6664 8201</a>
                  <br> <a href="tel:+6281266648201">+62 812 6664 8201</a>
                </li>
                <li>
                  <i class="fa-solid fa-envelope"></i>
                  <strong>Email</strong>
                  <a href="camelia25ti@mahasiswa.pcr.ac.id">camelia25ti@mahasiswa.pcr.ac.id</a>
                  <br> <a href="suci25ti@mahasiswa.pcr.ac.id">suci25ti@mahasiswa.pcr.ac.id</a>
                </li>
                <li>
                  <i class="fa-solid fa-map-location"></i>
                  <strong>Address</strong>
                  <p>Umban Sari, Rumbai, Riau</p>
                </li>
                <li>
                  <i class="fa-solid fa-clock"></i>
                  <strong>Mon - Sat</strong>
                  <p>8.00am to 9.00pm (Sun: Closed)</p>
                </li>
              </ul>
            </div>
          </div>
          .
        </div>
      </div>
      <div class="footer-bottom text-center">
        <div class="container">
          <div class="copyright-text">
            <p>© Copyright 2026 by <a href="index.html">AntriSawit</a></p>
          </div>
        </div>
      </div>
    </footer>
    <!-- footer Section end -->

    <!-- scroll-to-top  -->
    <a href="" id="scroll-to-top"></a>

               <!-- jQuery js -->
    <script src="https://jquery.com"></script>
    <!-- bootstrap@5.0.2 js -->
    <script src="https://jsdelivr.net"></script>
    <!-- Swiper JS -->
    <script src="https://jsdelivr.net"></script>
    <!-- wow js -->
    <script src="{{ asset('js/wow.min.js') }}"></script>
    <!-- gotop js -->
    <script src="{{ asset('js/illbeback.min.js') }}"></script>
    <script src="{{ asset('js/countMe.min.js') }}"></script>
    <!-- custome js -->
    <script src="{{ asset('js/apps.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<!-- Atau jika file lokal tidak ada, gunakan CDN ini: -->
<script src="https://jsdelivr.net"></script>

  </body>
</html>
