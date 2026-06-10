<?php include 'include/cn.php';

if (!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Customer') {
    header("Location: ../index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'include/head.php' ?>
</head>

<body>

    <?php include 'include/topbar.php' ?>

    <!-- Navbar & Hero Start -->
    <div class="container-fluid position-relative p-0">

        <!-- Carousel Start -->
        <div class="carousel-header">
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img src="Banners/hotel.png" class="img-fluid" alt="Image">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px;">
                                <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Welcome
                                    To</h4>
                                <h2 class="display-4 text-capitalize text-white mb-4">Grand Hotel D'Angkor</h2>
                                <p class="mb-5 fs-5">Lorem Ipsum is simply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                                    1500s,
                                </p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5"
                                        href="#">Discover
                                        Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="Banners/bannerSR.avif" class="img-fluid" alt="Image">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px;">
                                <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Welcome
                                    To</h4>
                                <h2 class="display-4 text-capitalize text-white mb-4">ANG KOR SIEM REAP</h2>
                                <p class="mb-5 fs-5">Lorem Ipsum is simply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                                    1500s,
                                </p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5"
                                        href="#">Discover
                                        Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="Banners/templebayon.webp" class="img-fluid" alt="Image">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px;">
                                <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Welcome
                                    To</h4>
                                <h1 class="display-2 text-capitalize text-white mb-4">Bayon Temple</h1>
                                <p class="mb-5 fs-5">Lorem Ipsum is simply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                                    1500s,
                                </p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5"
                                        href="#">Discover
                                        Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon btn bg-primary" aria-hidden="false"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                    <span class="carousel-control-next-icon btn bg-primary" aria-hidden="false"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <!-- Carousel End -->

        <!-- About Start -->
        <section class="about-section py-3">
            <div class="about-container">

                <!-- eyebrow label -->
                <div class="about-eyebrow">
                    <span class="eyebrow-line"></span>
                    <span class="eyebrow-text">About Us</span>
                    <span class="eyebrow-line"></span>
                </div>

                <!-- layout -->
                <div class="about-layout">

                    <!-- LEFT: main image + two thumbnails below -->
                    <div class="about-images">
                        <div style="position:relative;">
                            <img src="Banners/BannerAboutUs1.png" alt="ANG KOR SIEM REAP" class="about-img-main">
                        </div>

                        <div class="about-img-row">
                            <img src="Images/about.jpg" alt="Restaurant interior" class="about-img-secondary">
                            <!-- navy tile with years stat -->
                            <div class="years-card">
                                <span class="years-number">10+</span>
                                <span class="years-label">Years</span>
                            </div>
                            <!-- <div style=" background: var(--navy); border-radius: 12px; height: 140px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px;">
                                <span style="font-family:'Playfair Display',serif;font-size:30px;font-weight:600;color:#fff;line-height:1;">10+</span>
                                <span style="font-size:11px;color:rgba(255,255,255,0.65);letter-spacing:1.5px;text-transform:uppercase;">Years</span>
                            </div> -->
                        </div>
                    </div>

                    <!-- RIGHT: overlapping white card -->
                    <div class="about-card">

                        <h2>Welcome to <em>ANGKOR<br>SIEM REAP</em></h2>
                        <div class="about-divider"></div>

                        <p>Seamless reservations, authentic Khmer cuisine, unforgettable dining moments. We connect you
                            with
                            top restaurants so every visit becomes a lasting memory.</p>

                        <!-- 3 stat boxes -->
                        <div class="about-stats">
                            <div class="stat-box filled">
                                <div class="stat-num">500+</div>
                                <div class="stat-lbl">Restaurants</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-num">20K+</div>
                                <div class="stat-lbl">Happy Guests</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-num">98%</div>
                                <div class="stat-lbl">Satisfaction</div>
                            </div>
                        </div>

                        <!-- feature checklist 2-col grid -->
                        <ul class="about-features">
                            <li>
                                <span class="feat-dot"><i class="fa fa-check" style="font-size:8px;"></i></span>
                                Easy Table Reservations
                            </li>
                            <li>
                                <span class="feat-dot"><i class="fa fa-check" style="font-size:8px;"></i></span>
                                Top Restaurant Partners
                            </li>
                            <li>
                                <span class="feat-dot"><i class="fa fa-check" style="font-size:8px;"></i></span>
                                Instant Confirmation
                            </li>
                            <li>
                                <span class="feat-dot"><i class="fa fa-check" style="font-size:8px;"></i></span>
                                Flexible Booking Options
                            </li>
                            <li>
                                <span class="feat-dot"><i class="fa fa-check" style="font-size:8px;"></i></span>
                                User-Friendly Interface
                            </li>
                            <li>
                                <span class="feat-dot"><i class="fa fa-check" style="font-size:8px;"></i></span>
                                24/7 Customer Support
                            </li>
                        </ul>

                        <!-- CTA buttons -->
                        <div class="about-cta">
                            <a href="#" class="btn-primary-c">
                                Read More <i class="fa fa-arrow-right" style="font-size:11px;"></i>
                            </a>
                            <a href="contact.html" class="btn-ghost-c">
                                <i class="fa fa-phone" style="font-size:11px;"></i> Contact Us
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </section>
        <!-- About End -->

        <!-- Services Start -->
        <div class="container-fluid service py-0">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Searvices</h5>
                    <h1 class="mb-0">Our Services</h1>
                </div>
                <!-- ROW 1: 4 equal icon cards -->
                <div class="cards-row-1">

                    <!-- Card: Quality Foods -->
                    <div class="svc-card">
                        <span class="card-number">01</span>
                        <div class="card-icon-wrap">
                            <i class="fa fa-utensils"></i>
                        </div>
                        <span class="svc-badge">Cuisine</span>
                        <h4 class="svc-title">Quality Foods</h4>
                        <p class="svc-desc">Farm-fresh ingredients sourced daily. Authentic Khmer recipes perfected over
                            generations, served with modern elegance.</p>
                        <a href="#" class="svc-link">Learn more <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="svc-card">
                        <span class="card-number">02</span>
                        <div class="card-icon-wrap">
                            <i class="fa fa-calendar-check"></i>
                        </div>
                        <span class="svc-badge">Booking</span>
                        <h4 class="svc-title">Table Booking</h4>
                        <p class="svc-desc">Reserve your perfect table in seconds — choose your date, time, and seating
                            preference with instant confirmation.</p>
                        <a href="#" class="svc-link">Learn more <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <!-- Card: Hotel Reservation -->
                    <div class="svc-card">
                        <span class="card-number">03</span>
                        <div class="card-icon-wrap">
                            <i class="fa fa-hotel"></i>
                        </div>
                        <span class="svc-badge">Stay</span>
                        <h4 class="svc-title">Hotel Reservation</h4>
                        <p class="svc-desc">From boutique guesthouses to 5-star resorts — handpicked accommodations
                            bookable
                            in just a few clicks.</p>
                        <a href="#" class="svc-link">Learn more <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <!-- Card: 24/7 Support -->
                    <div class="svc-card">
                        <span class="card-number">04</span>
                        <div class="card-icon-wrap">
                            <i class="fa fa-headset"></i>
                        </div>
                        <span class="svc-badge">Support</span>
                        <h4 class="svc-title">24/7 Support</h4>
                        <p class="svc-desc">Our dedicated team is always here — day or night — to assist with changes,
                            special requests, or any questions.</p>
                        <a href="#" class="svc-link">Learn more <i class="fa fa-arrow-right"></i></a>
                    </div>

                </div>
            </div>
        </div>
        <!-- Services End -->

        <!-- Destination Start -->
        <div class="container-fluid destination py-3">
            <div class="container py-3">
                <div class="mx-auto text-center mb-3" style="max-width: 900px;">
                    <h5 class="section-title px-3">AngKor</h5>
                    <h1 class="mb-0">SIEM REAB</h1>
                </div>
                <div class="tab-class text-center">

                    <ul class="nav nav-pills custom-tabs">

                        <!-- <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="pill" href="#tab-1">
                                <span>All</span>
                            </a>
                        </li> -->

                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="pill" href="#tab-2">
                                <span>Foods</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#tab-3">
                                <span>Dessert</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#tab-4">
                                <span>Drinks</span>
                            </a>
                        </li>

                    </ul>
                    <div class="tab-content">
                        <!-- <div id="tab-1" class="tab-pane fade show p-0 active">
                            <div class="container-fluid packages py-0">
                                <div class="container py-3">
                                    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                                        <h5 class="section-title px-3">AngKor</h5>
                                        <h1 class="mb-0">SIEM REAB MENUS</h1>
                                    </div>
                                    <div class="packages-carousel owl-carousel">
                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/Prahok.webp" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5 class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Prahok</h5>
                                                        <div class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold ms-auto">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart()" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/LokLak.webp" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Lok Lak</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold ms-auto">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart()" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/Amok.webp" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Amok Fish</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart()" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/PrahokKtiss.webp" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Prahok Ktiss</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart()" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- Foods Items -->
                        <div id="tab-2" class="tab-pane fade show p-0 active">
                            <!-- <div class="row g-4 "> -->
                            <div class="container-fluid packages py-2">
                                <div class="container py-3">
                                    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                                        <h5 class="section-title px-3">AngKor</h5>
                                        <h1 class="mb-0">SIEM REAB MENUS</h1>
                                    </div>
                                    <div class="packages-carousel owl-carousel">
                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded" src="images/foodsMenu/Pork-rice.jpg"
                                                        alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Pork Rice</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Pork Rice', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="images/foodsMenu/Red-curry.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Khmer red Curry</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Red Curry', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/Sour-soup.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Sour Soup</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Sour Soup', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/rice-noodles.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Rice Noodles</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Rice Noodles', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dessert Items -->
                        <div id="tab-3" class="tab-pane fade show p-0">
                            <!-- <div class="row g-4 "> -->
                            <div class="container-fluid packages py-2">
                                <div class="container py-3">
                                    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                                        <h5 class="section-title px-3">AngKor</h5>
                                        <h1 class="mb-0">SIEM REAB MENUS</h1>
                                    </div>
                                    <div class="packages-carousel owl-carousel">
                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Sankhya_Lapov.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Sankhya Lapov</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Sankhya Lapov', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/NomLort.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Nom Lort</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Nom Lort', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Tub_Tim_Grob.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Tub Tim Grob</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Tub Tim Grob', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Banh_Janeuk.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Banh Ja'neuk</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Banh Janeuk', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Drinks Items -->
                        <div id="tab-4" class="tab-pane fade show p-0">
                            <!-- <div class="row g-4 "> -->
                            <div class="container-fluid packages py-2">
                                <div class="container py-3">
                                    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                                        <h5 class="section-title px-3">AngKor</h5>
                                        <h1 class="mb-0">SIEM REAB MENUS</h1>
                                    </div>
                                    <div class="packages-carousel owl-carousel">
                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Sankhya_Lapov.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Sankhya Lapov</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Sankhya Lapov', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/NomLort.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Nom Lort</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Nom Lort', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Tub_Tim_Grob.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Tub Tim Grob</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Tub Tim Grob', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="images/DessertsMenu/Banh_Ja-neuk.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Banh Ja'neuk</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Banh Janeuk', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content">
                        <!-- All Items -->
                        <!-- <div id="tab-1" class="tab-pane fade show p-0 active">
                            <div class="container-fluid packages py-0">
                                <div class="container py-3">
                                    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                                        <h5 class="section-title px-3">AngKor</h5>
                                        <h1 class="mb-0">SIEM REAB MENUS</h1>
                                    </div>
                                    <div class="packages-carousel owl-carousel">
                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/Prahok.webp" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5 class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Prahok</h5>
                                                        <div class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold ms-auto">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Prahok', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/LokLak.webp" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Lok Lak</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold ms-auto">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Lok Lak', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/Amok.webp" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Amok Fish</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Amok', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/PrahokKtiss.webp" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Prahok Ktiss</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Prahok Ktiss', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- Foods Items -->
                        <div id="tab-2" class="tab-pane fade show active p-0">
                            <!-- <div class="row g-4 "> -->
                            <div class="container-fluid packages py-2">
                                <div class="container py-3">
                                    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                                        <h5 class="section-title px-3">AngKor</h5>
                                        <h1 class="mb-0">SIEM REAB MENUS</h1>
                                    </div>
                                    <div class="packages-carousel owl-carousel">
                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded" src="Images/foodsMenu/Pork-rice.jpg"
                                                        alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Pork Rice</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Pork Rice', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/Red-curry.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Khmer red Curry</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Red Curry', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/Sour-soup.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Sour Soup</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Sour Soup', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/foodsMenu/rice-noodles.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Rice Noodles</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Rice Noodles', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dessert Items -->
                        <div id="tab-3" class="tab-pane fade show p-0">
                            <!-- <div class="row g-4 "> -->
                            <div class="container-fluid packages py-2">
                                <div class="container py-3">
                                    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                                        <h5 class="section-title px-3">AngKor</h5>
                                        <h1 class="mb-0">SIEM REAB MENUS</h1>
                                    </div>
                                    <div class="packages-carousel owl-carousel">
                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Sankhya_Lapov.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Sankhya Lapov</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Sankhya Lapov', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/NomLort.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Nom Lort</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Nom Lort', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Tub_Tim_Grob.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Tub Tim Grob</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Tub Tim Grob', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Banh_Ja'neuk.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Banh Ja'neuk</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Banh Janeuk', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Drinks Items -->
                        <div id="tab-4" class="tab-pane fade show p-0">
                            <!-- <div class="row g-4 "> -->
                            <div class="container-fluid packages py-2">
                                <div class="container py-3">
                                    <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                                        <h5 class="section-title px-3">AngKor</h5>
                                        <h1 class="mb-0">SIEM REAB MENUS</h1>
                                    </div>
                                    <div class="packages-carousel owl-carousel">
                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Sankhya_Lapov.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Sankhya Lapov</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Sankhya Lapov', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/NomLort.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Nom Lort</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Nom Lort', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="Images/DessertsMenu/Tub_Tim_Grob.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Tub Tim Grob</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Tub Tim Grob', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-12">
                                                <div class="destination-img">
                                                    <img class="img-fluid rounded w-100"
                                                        src="images/DessertsMenu/Banh_Janeuk.jpg" alt="">
                                                    <div class="destination-overlay p-2">
                                                        <h5
                                                            class="btn btn-primary text-white rounded-pill border py-2 px-4">
                                                            Banh Ja'neuk</h5>
                                                        <div
                                                            class="d-flex align-items-center justify-content-between w-100">
                                                            <h5 class="text-white mb-0">ANGKOR FOOD</h5>
                                                            <span class="text-warning fw-bold">$4.00</span>
                                                        </div>
                                                    </div>
                                                    <div class="search-icon position-absolute top-3 end-3">
                                                        <button onclick="addToCart('Banh Janeuk', 4.00)" class="btn btn-light text-primary rounded-circle">
                                                            <i class="fas fa-shopping-cart fa-1x"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-class text-center">
                <ul class="nav nav-pills custom-tabs">
                    <li class="nav-item">
                        <a class="nav-link dest-link" href="packages.php">
                            <span> View More </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Destination End -->

        <!-- Packages Start -->
        <!-- <div class="container-fluid packages py-0">
            <div class="container py-0">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Featured Dishes</h5>
                    <h1 class="mb-0">ANG KOR SIEM REAP</h1>
                </div>
                <div class="packages-carousel owl-carousel">
                    
                    <div class="packages-item">
                        <div class="packages-img">
                            <img src="Images/ALLRestaurants/Golden-Pumpkin-Restaurant-Front-View.jpg"
                                class="img-fluid w-100 rounded-top" alt="Image" style="height: 250px;">
                            <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute"
                                style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                <small class="flex-fill text-center border-end py-2"><i
                                        class="fa fa-map-marker-alt me-2"></i>Siem Reap</small>
                                <small class="flex-fill text-center border-end py-2"><i
                                        class="fa fa-calendar-alt me-2"></i>Monday - Sunday</small>
                            </div>
                        </div>
                        <div class="packages-content bg-light">
                            <div class="p-4 pb-0">
                                <h5 class="mb-0">Golden Pumpkin Restaurant</h5>
                                <small class="text-uppercase">Restaurant</small>
                                <div class="mb-3">
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                </div>
                                <p class="mb-4" style="font-size: small;">Pumpkin is a nutrient-rich vegetable packed
                                    with vitamins and minerals that support heart health and may help lower cholesterol.
                                    A longtime favorite in Cambodian sweet desserts, Golden Pumpkin also creatively uses
                                    it in savory dishes.</p>
                            </div>
                            <div class="row bg-primary rounded-bottom mx-0">
                                <div class="col-6 text-start px-0">
                                    <a href="#" class="btn-hover btn text-white py-2 px-4">Read More</a>
                                </div>
                                <div class="col-6 text-end px-0">
                                    <a href="#" class="btn-hover btn text-white py-2 px-4">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="packages-item">
                        <div class="packages-img">
                            <img src="Images/ALLRestaurants/JomNo.webp" class="img-fluid w-100 rounded-top" alt="Image"
                                style="height: 250px;">
                            <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute"
                                style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                <small class="flex-fill text-center border-end py-2"><i
                                        class="fa fa-map-marker-alt me-2"></i>Siem Reap</small>
                                <small class="flex-fill text-center border-end py-2"><i
                                        class="fa fa-calendar-alt me-2"></i>Monday - Friday</small>
                            </div>

                        </div>
                        <div class="packages-content bg-light">
                            <div class="p-4 pb-0">
                                <h5 class="mb-0">JOMNO Modern Khmer Cuisine</h5>
                                <small class="text-uppercase">Restaurant</small>
                                <div class="mb-3">
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                </div>
                                <p class="mb-4" style="font-size: small;">Welcome to Jomno, a unique Siem Reap
                                    restaurant that reimagines the spirit of Cambodia through an unforgettable culinary
                                    journey, honoring tradition while celebrating the present.</p>
                            </div>
                            <div class="row bg-primary rounded-bottom mx-0">
                                <div class="col-6 text-start px-0">
                                    <a href="#" class="btn-hover btn text-white py-2 px-4">Read More</a>
                                </div>
                                <div class="col-6 text-end px-0">
                                    <a href="#" class="btn-hover btn text-white py-2 px-4">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="packages-item">
                        <div class="packages-img">
                            <img src="Images/ALLRestaurants/b4.jpg" class="img-fluid w-100 rounded-top" alt="Image"
                                style="height: 250px;">
                            <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute"
                                style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                <small class="flex-fill text-center border-end py-2"><i
                                        class="fa fa-map-marker-alt me-2"></i>Siem Reap</small>
                                <small class="flex-fill text-center border-end py-2"><i
                                        class="fa fa-calendar-alt me-2"></i>Monday - Sunday</small>
                            </div>

                        </div>
                        <div class="packages-content bg-light">
                            <div class="p-4 pb-0">
                                <h5 class="mb-0">Sokkhak River Lounge</h5>
                                <small class="text-uppercase">Restaurant</small>
                                <div class="mb-3">
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                </div>
                                <p class="mb-4" style="font-size: small;">This stunning, three-story building includes a
                                    café on the ground floor, an impressive wine bar on the middle level and the crown
                                    jewel
                                    – a lush, stylish and spacious rooftop cocktail bar with sweeping views of Siem Reap
                                    River.</p>
                            </div>
                            <div class="row bg-primary rounded-bottom mx-0">
                                <div class="col-6 text-start px-0">
                                    <a href="#" class="btn-hover btn text-white py-2 px-4">Read More</a>
                                </div>
                                <div class="col-6 text-end px-0">
                                    <a href="#" class="btn-hover btn text-white py-2 px-4">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="packages-item">
                        <div class="packages-img">
                            <img src="Images/ALLRestaurants/Malis.jpg" class="img-fluid w-100 rounded-top" alt="Image"
                                style="height: 250px;">
                            <div class="packages-info d-flex border border-start-0 border-end-0 position-absolute"
                                style="width: 100%; bottom: 0; left: 0; z-index: 5;">
                                <small class="flex-fill text-center border-end py-2"><i
                                        class="fa fa-map-marker-alt me-2"></i>Siem Reap</small>
                                <small class="flex-fill text-center border-end py-2"><i
                                        class="fa fa-calendar-alt me-2"></i>Monday - Sunday</small>
                            </div>

                        </div>
                        <div class="packages-content bg-light">
                            <div class="p-4 pb-0">
                                <h5 class="mb-0">Thayland Trip</h5>
                                <small class="text-uppercase">Restaurant</small>
                                <div class="mb-3">
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                    <small class="fa fa-star text-primary"></small>
                                </div>
                                <p class="mb-4" style="font-size: small;">The restaurant features a main dining area bar
                                    and lounge downstairs with private dining rooms available Upstairs is suitable for
                                    private functions gala dinners banquets and culinary cooking workshops.</p>
                            </div>
                            <div class="row bg-primary rounded-bottom mx-0">
                                <div class="col-6 text-start px-0">
                                    <a href="#" class="btn-hover btn text-white py-2 px-4">Read More</a>
                                </div>
                                <div class="col-6 text-end px-0">
                                    <a href="#" class="btn-hover btn text-white py-2 px-4">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- Packages End -->

        <!-- Travel Guide Start -->
        <div class="container-fluid bg-light guide py-3">
            <div class="container py-5">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">Team behind the flavor</h5>
                    <h1 class="mb-0">Our Chefs & Partners</h1>
                </div>
                <div class="row g-4 row-cols-1 row-cols-md-3 row-cols-lg-5">

                    <!-- Card 1 -->
                    <div class="col">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="Images/NameClient/Rith.png" class="img-fluid w-100 rounded-top"
                                        alt="Chef Marcus" style="height: 220px; object-fit: cover;">
                                </div>
                                <div class="guide-icon rounded-pill p-1">
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-facebook-f" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-twitter" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-instagram" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-linkedin-in" style="font-size: 10px;"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <span class="role-badge">Executive Chef</span>
                                    <h4 class="mt-2" style="font-size: 15px;">Chef San Sovannarith</h4>
                                    <div class="divider-line mx-auto my-2"></div>
                                    <p class="mb-0" style="font-size: 13px;">20 years of culinary mastery</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="Images/NameClient/Lay.jpg" class="img-fluid w-100 rounded-top"
                                        alt="Chef Marcus" style="height: 220px; object-fit: cover;">
                                </div>
                                <div class="guide-icon rounded-pill p-1">
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-facebook-f" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-twitter" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-instagram" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-linkedin-in" style="font-size: 10px;"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <span class="role-badge">Pastry Chef</span>
                                    <h4 class="mt-2" style="font-size: 15px;">Tang KimLay</h4>
                                    <div class="divider-line mx-auto my-2"></div>
                                    <p class="mb-0" style="font-size: 13px;">Cambodian-inspired desserts</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="Images/NameClient/Mey.JPG" class="img-fluid w-100 rounded-top"
                                        alt="Chef Marcus" style="height: 220px; object-fit: cover;">
                                </div>
                                <div class="guide-icon rounded-pill p-1">
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-facebook-f" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-twitter" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-instagram" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-linkedin-in" style="font-size: 10px;"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <span class="role-badge">Executive Chef</span>
                                    <h4 class="mt-2" style="font-size: 15px;">Chef Yong LeapMey</h4>
                                    <div class="divider-line mx-auto my-2"></div>
                                    <p class="mb-0" style="font-size: 13px;">20 years of culinary mastery</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="col">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="Images/NameClient/Sokneang.jpg" class="img-fluid w-100 rounded-top"
                                        alt="Chef Marcus" style="height: 220px; object-fit: cover;">
                                </div>
                                <div class="guide-icon rounded-pill p-1">
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-facebook-f" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-twitter" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-instagram" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-linkedin-in" style="font-size: 10px;"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <span class="role-badge">Executive Chef</span>
                                    <h4 class="mt-2" style="font-size: 15px;">Chhoeunr Sokneang</h4>
                                    <div class="divider-line mx-auto my-2"></div>
                                    <p class="mb-0" style="font-size: 13px;">20 years of culinary mastery</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="col">
                        <div class="guide-item">
                            <div class="guide-img">
                                <div class="guide-img-efects">
                                    <img src="Images/NameClient/HongMeng.jpg" class="img-fluid w-100 rounded-top"
                                        alt="Chef Marcus" style="height: 220px; object-fit: cover;">
                                </div>
                                <div class="guide-icon rounded-pill p-1">
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-facebook-f" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-twitter" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-instagram" style="font-size: 10px;"></i>
                                    </a>
                                    <a class="btn btn-square btn-primary rounded-circle mx-0"
                                        style="height: 24px; width: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                        href="">
                                        <i class="fab fa-linkedin-in" style="font-size: 10px;"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="guide-title text-center rounded-bottom p-4">
                                <div class="guide-title-inner">
                                    <span class="role-badge">Executive Chef</span>
                                    <h4 class="mt-2" style="font-size: 15px;">Chef Chhun HongMeng</h4>
                                    <div class="divider-line mx-auto my-2"></div>
                                    <p class="mb-0" style="font-size: 13px;">20 years of culinary mastery</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Travel Guide End -->

        <!-- Tour Booking Start -->
        <div class="booking-section mb-4">
            <div class="container">
                <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                    <h5 class="section-title px-3">ANGKOR</h5>
                    <h1 class="mb-0">SIEM REAB</h1>
                </div>
                <div class="row align-items-center g-5">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-6 text-white">
                        <h5 class="booking-subtitle py-2" style="color: #0C447C;">Reserve Table</h5>
                        <h1 class="booking-title">Enjoy Dining in Siem Reap 🍽️</h1>
                        <p class="booking-desc" style="color: #9CA3AF;">
                            Book your table in seconds. Experience the best Khmer and international cuisine with a cozy
                            atmosphere.
                        </p>

                        <div class="booking-features">
                            <div>✔ Instant Confirmation</div>
                            <div>✔ Best Price Guarantee</div>
                            <div>✔ Free Cancellation</div>
                        </div>
                    </div>

                    <!-- RIGHT FORM -->
                    <div class="col-lg-6">
                        <div class="booking-card">

                            <h3 class="mb-4 text-center" style="color:#0C447C;">Book Your Table</h3>

                            <form action="packages.php" method="POST">
                                <div class="row g-3">

                                    <div class="col-6">
                                        <input type="text" name="customer_name" id="customer_name" class="form-control custom-input" placeholder="Your Name">
                                    </div>

                                    <div class="col-6">
                                        <input type="text" name="customer_phone" id="customer_phone" class="form-control custom-input" placeholder="Phone">
                                    </div>

                                    <div class="col-6">
                                        <input type="date" name="date" id="date" class="form-control custom-input">
                                    </div>

                                    <div class="col-6">
                                        <input type="time" name="time" id="time" class="form-control custom-input">
                                    </div>

                                    <div class="col-6">
                                        <select name="persons" id="persons" class="form-select custom-input" placeholder="Number of People">
                                            <option value="1 នាក់">1 Person</option>
                                            <option value="2 នាក់">2 Person</option>
                                            <option value="3 នាក់ឡើង">3+ Person</option>
                                        </select>
                                    </div>

                                    <div class="col-6">
                                        <select name="tableType" id="tableType" class="form-select custom-input" placeholder="Indoor / Outdoor">
                                            <option value="Indoor">Indoor</option>
                                            <option value="Outdoor">Outdoor</option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <textarea class="form-control custom-input" rows="3" name="message" id="message"
                                            placeholder="Special Request"></textarea>
                                    </div>

                                    <div class="col-12">
                                        <a class="btn booking-btn w-100" data-bs-toggle="modal" data-bs-target="#cartModal"> Reserve Now </a>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Tour Booking End -->

        <!-- Subscribe Start -->
        <div class="container-fluid subscribe bg-light py-5">
            <div class="container text-center py-5">
                <div class="mx-auto text-center" style="max-width: 900px;">
                    <h5 class="subscribe-title px-3">Stay Connected</h5>
                    <h1 class="text-white mb-4">Join Our Foodie Newsletter</h1>
                    <p class="text-white mb-5">Be the first to know about our seasonal menus, exclusive chef's table
                        events,
                        special offers, and behind-the-scenes stories from our kitchen.
                        Subscribe and let us bring the flavors straight to your inbox.
                    </p>
                    <div class="position-relative mx-auto">
                        <input class="form-control border-primary rounded-pill w-100 py-3 ps-4 pe-5" type="text"
                            placeholder="Your email">
                        <button type="button"
                            class="btn btn-primary rounded-pill position-absolute top-0 end-0 py-2 px-4 mt-2 me-2">Subscribe
                            Now</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Subscribe End -->

        <!-- Footer Start -->
        <?php include 'include/footer.php'; ?>
        <!-- Footer End -->

        <!-- Copyright Start -->
        <?php include 'include/copyright.php'; ?>
        <!-- Copyright End -->
    </div>

    <!-- Back to Top -->
    <button type="button" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top" data-bs-toggle="modal" data-bs-target="#cartModal">
        <i class="fa fa-shopping-cart"></i>
        <span id="cartCount"
            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            0
        </span>
    </button>

    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen-md-down modal-xl modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4">

                <!-- Header -->
                <div class="modal-header bg-primary">
                    <h4 class="modal-title fw-bold text-white">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Checkout Order
                    </h4>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body bg-light">
                    <div class="row g-3">
                        <!-- LEFT -->
                        <div class="col-12 col-lg-7">
                            <!-- Customer -->
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user-circle me-2 text-primary"></i>
                                        Customer Information
                                    </h5>
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Customer Name</label>
                                            <input type="text" id="customerName" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Phone Number</label>
                                            <input type="text" id="phoneNumber" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" id="email" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Customer Type</label>
                                            <select id="customerType" class="form-select" onchange="updateCustomerSummary()">
                                                <option value="Regular">Regular</option>
                                                <option value="VIP">VIP</option>
                                            </select>
                                        </div>

                                        <div class="col-12 mb-3">
                                            <label class="form-label">Address</label>
                                            <textarea id="address" class="form-control" rows="3"></textarea>
                                        </div>

                                        <div class="col-6 mb-3">
                                            <label class="form-label">Order Type</label>
                                            <select id="orderType" class="form-select" onchange="toggleBookingTable(); updateCustomerSummary()">
                                                <option value="Dine In">Dine In</option>
                                                <option value="Take Away">Take Away</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Booking Table Form (Shows only for Dine In) -->
                            <div id="bookingTableSection" class="card border-0 shadow-sm mt-3 d-none">
                                <div class="card-header bg-white">
                                    <h5 class="mb-0 text-dark">
                                        <i class="fas fa-chair me-2 text-primary"></i>
                                        Book a Table
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Select Table</label>
                                            <select id="tableNumber" class="form-select">
                                                <option value="">-- Select Table --</option>
                                                <option value="Table 1">Table 1 (2 Seats)</option>
                                                <option value="Table 2">Table 2 (2 Seats)</option>
                                                <option value="Table 3">Table 3 (4 Seats)</option>
                                                <option value="Table 4">Table 4 (4 Seats)</option>
                                                <option value="Table 5">Table 5 (6 Seats)</option>
                                                <option value="VIP Room">VIP Room (10 Seats)</option>
                                            </select>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Reservation Date</label>
                                            <input type="date" id="reservationDate" class="form-control">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Reservation Time</label>
                                            <input type="time" id="reservationTime" class="form-control">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Special Requests</label>
                                            <textarea id="tableRequests" class="form-control" rows="2" placeholder="e.g., Near window, extra napkins..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT -->
                        <div class="col-12 col-lg-5">
                            <!-- CART ITEMS -->
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-utensils me-2 text-success"></i>
                                        Order Items
                                    </h5>
                                </div>

                                <div class="card-body">
                                    <div id="cartItems"></div>
                                </div>
                            </div>

                            <!-- Order Summary -->
                            <div id="orderSummary" class="card border-0 shadow-sm">
                                <div class="card-header bg-primary">
                                    <h5 class="mb-0 text-white">
                                        <i class="fas fa-receipt me-2"></i>
                                        Order Summary
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <!-- Customer Info Display -->
                                    <div id="customerInfoDisplay" class="mb-3 p-2 bg-light rounded">
                                        <h6 class="text-primary mb-2">
                                            <i class="fas fa-user me-1"></i> Customer Details
                                        </h6>
                                        <p class="mb-1"><strong>Name:</strong> <span id="summaryName" class="text-muted">-</span></p>
                                        <p class="mb-1"><strong>Phone:</strong> <span id="summaryPhone" class="text-muted">-</span></p>
                                        <p class="mb-1"><strong>Email:</strong> <span id="summaryEmail" class="text-muted">-</span></p>
                                        <p class="mb-1"><strong>Order Type:</strong> <span id="summaryOrderType" class="text-muted">-</span></p>
                                        <p class="mb-1"><strong>Customer Type:</strong> <span id="summaryCustomerType" class="text-muted">-</span></p>
                                    </div>

                                    <!-- Booking Details (Show only for Dine In) -->
                                    <div id="bookingDetails" class="mb-3 p-2 bg-light rounded d-none">
                                        <h6 class="text-primary mb-2">
                                            <i class="fas fa-chair me-1"></i> Table Booking Details
                                        </h6>
                                        <p class="mb-1"><strong>Table:</strong> <span id="summaryTable" class="text-dark">-</span></p>
                                        <p class="mb-1"><strong>Date:</strong> <span id="summaryDate" class="text-dark">-</span></p>
                                        <p class="mb-1"><strong>Time:</strong> <span id="summaryTime" class="text-dark">-</span></p>
                                        <p class="mb-1"><strong>Requests:</strong> <span id="summaryRequests" class="text-dark">-</span></p>
                                    </div>

                                    <!-- Order Items (Food Details) -->
                                    <div id="orderItemsDetails" class="mb-3 p-2 bg-white rounded border">
                                        <h6 class="text-success mb-2">
                                            <i class="fas fa-utensils me-1"></i> Order Items
                                        </h6>
                                        <div id="summaryOrderItems">
                                            <p class="text-muted mb-0">No items in cart</p>
                                        </div>
                                    </div>

                                    <hr>

                                    <!-- Cart Items -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal</span>
                                        <strong>$<span id="cartTotal">0.00</span></strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax (10%)</span>
                                        <strong>$<span id="cartTax">0.00</span></strong>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-3">
                                        <h5>Total</h5>
                                        <h5 class="text-primary">$<span id="grandTotal">0.00</span></h5>
                                    </div>

                                    <button class="btn btn-success w-100 py-2" onclick="placeOrder()">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Confirm Order
                                    </button>

                                    <!-- <div class="d-flex justify-content-between mb-2">
                                        <p class="mb-1"><strong>Name:</strong> <span id="summaryName">-</span></p>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <p class="mb-1"><strong>Phone:</strong> <span id="summaryPhone">-</span></p>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <p class="mb-1"><strong>Email:</strong> <span id="summaryEmail">-</span></p>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <p class="mb-1"><strong>Type:</strong> <span id="summaryOrderType">-</span></p>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal</span>
                                        <strong>$<span id="cartTotal">0.00</span></strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax (10%)</span>
                                        <strong>$<span id="cartTax">0.00</span></strong>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-3">
                                        <h5>Total</h5>
                                        <h5 class="text-primary">$<span id="grandTotal">0.00</span></h5>
                                    </div>

                                    <button class="btn btn-success w-100 py-2" onclick="placeOrder()">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Confirm Order
                                    </button> -->
                                    <button class="btn btn-outline-secondary w-100 mt-2" data-bs-dismiss="modal">
                                        Continue Shopping
                                    </button>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>


    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <!-- JavaScript -->
    <script>
        let cart = [];

        function addToCart(name, price) {
            const existing = cart.find(i => i.name === name);
            if (existing) {
                existing.qty++;
            } else {
                cart.push({
                    name,
                    price,
                    qty: 1
                });
            }
            updateCartUI();
            updateOrderItemsSummary();
        }

        function updateCartUI() {
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            const cartTax = document.getElementById('cartTax');
            const grandTotal = document.getElementById('grandTotal');
            const cartCount = document.getElementById('cartCount');

            cartItems.innerHTML = '';
            let subtotal = 0;

            cart.forEach((item, i) => {
                subtotal += item.price * item.qty;
                cartItems.innerHTML += `
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
            <div>
                <strong>${item.name}</strong><br>
                <small class="text-muted">
                    $${item.price.toFixed(2)} ×
                    <button class="btn btn-sm btn-outline-secondary px-1 py-0" onclick="changeQty(${i}, -1)">−</button>
                    ${item.qty}
                    <button class="btn btn-sm btn-outline-secondary px-1 py-0" onclick="changeQty(${i},  1)">+</button>
                </small>
            </div>
            <div>
                <strong>$${(item.price * item.qty).toFixed(2)}</strong>
                <button class="btn btn-sm btn-danger ms-2" onclick="removeItem(${i})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>`;
            });

            const tax = subtotal * 0.10;
            cartTotal.textContent = subtotal.toFixed(2);
            cartTax.textContent = tax.toFixed(2);
            grandTotal.textContent = (subtotal + tax).toFixed(2);
            cartCount.textContent = cart.reduce((a, i) => a + i.qty, 0);
        }

        function changeQty(index, delta) {
            cart[index].qty += delta;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            updateCartUI();
            updateOrderItemsSummary();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            updateCartUI();
            updateOrderItemsSummary();
        }

        function placeOrder() {
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }

            const customerName = document.getElementById('customerName').value.trim();
            const phone = document.getElementById('phoneNumber').value.trim();
            const email = document.getElementById('email').value.trim();
            const address = document.getElementById('address').value.trim();
            const orderType = document.getElementById('orderType').value;
            const customerType = document.getElementById('customerType').value;

            if (!customerName || !phone) {
                alert('Please fill in Customer Name and Phone Number.');
                return;
            }

            const payload = {
                customerName,
                phone,
                email,
                address,
                customerType,
                orderType,
                items: cart
            };

            fetch('place_order.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Order #' + data.orderID + ' placed successfully!');
                        cart = [];
                        updateCartUI();
                        bootstrap.Modal.getInstance(document.getElementById('cartModal')).hide();
                    } else {
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(err => {
                    alert('❌ Network error: ' + err);
                });
        }

        // Function to Toggle Booking Table Form
        function toggleBookingTable() {
            const orderType = document.getElementById('orderType').value;
            const bookingSection = document.getElementById('bookingTableSection');

            console.log("Selected Order Type:", orderType); // Debugging

            if (orderType === 'Dine In') {
                // Show Booking Form
                bookingSection.style.display = 'block';
            } else {
                // Hide Booking Form
                bookingSection.style.display = 'none';

                // Clear inputs
                document.getElementById('tableNumber').value = "";
                document.getElementById('reservationDate').value = "";
                document.getElementById('reservationTime').value = "";
                document.getElementById('tableRequests').value = "";
            }
        }

        // Function to Update Customer Info in Order Summary (Real-time)
        function updateCustomerSummary() {
            const name = document.getElementById('customerName').value;
            const phone = document.getElementById('phoneNumber').value;
            const email = document.getElementById('email').value;
            const orderType = document.getElementById('orderType').value;
            const customerType = document.getElementById('customerType').value;

            const tableNumber = document.getElementById('tableNumber').value;
            const reservationDate = document.getElementById('reservationDate').value;
            const reservationTime = document.getElementById('reservationTime').value;
            const tableRequests = document.getElementById('tableRequests').value;

            // Customer Details
            document.getElementById('summaryName').textContent = name || '-';
            document.getElementById('summaryPhone').textContent = phone || '-';
            document.getElementById('summaryEmail').textContent = email || '-';
            document.getElementById('summaryOrderType').textContent = orderType || '-';
            document.getElementById('summaryCustomerType').textContent = customerType || '-';

            // Booking details
            document.getElementById('summaryTable').textContent = tableNumber || '-';
            document.getElementById('summaryDate').textContent = reservationDate || '-';
            document.getElementById('summaryTime').textContent = reservationTime || '-';
            document.getElementById('summaryRequests').textContent = tableRequests || '-';
        }

        // Function to Toggle Booking Table Form
        function toggleBookingTable() {
            const orderType = document.getElementById('orderType').value;
            const bookingSection = document.getElementById('bookingTableSection');
            const bookingDetails = document.getElementById('bookingDetails');

            if (orderType === 'Dine In') {
                // Show Book a Table form
                bookingSection.classList.remove('d-none');
                // Show booking details in Order Summary
                bookingDetails.classList.remove('d-none');
                bookingDetails.classList.add('d-block');
            } else {
                // Hide Book a Table form
                bookingSection.classList.add('d-none');
                // Hide booking details in Order Summary
                bookingDetails.classList.remove('d-block');
                bookingDetails.classList.add('d-none');

                // Clear inputs
                document.getElementById('tableNumber').value = "";
                document.getElementById('reservationDate').value = "";
                document.getElementById('reservationTime').value = "";
                document.getElementById('tableRequests').value = "";
            }

            updateCustomerSummary();
        }

        // ✅ Update Order Items in Order Summary
        function updateOrderItemsSummary() {
            const summaryOrderItems = document.getElementById('summaryOrderItems');

            if (cart.length === 0) {
                summaryOrderItems.innerHTML = '<p class="text-muted mb-0">No items in cart</p>';
                return;
            }

            let html = '';
            cart.forEach((item, i) => {
                const itemTotal = item.price * item.qty;
                html += `
            <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                <div class="flex-grow-1">
                    <span>${item.name}</span>
                    <small class="text-muted">($${item.price.toFixed(2)} × ${item.qty})</small>
                </div>
                <strong>$${itemTotal.toFixed(2)}</strong>
            </div>`;
            });

            summaryOrderItems.innerHTML = html;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Text inputs - use 'input' event for real-time typing
            document.getElementById('customerName').addEventListener('input', updateCustomerSummary);
            document.getElementById('phoneNumber').addEventListener('input', updateCustomerSummary);
            document.getElementById('email').addEventListener('input', updateCustomerSummary);

            // Select dropdowns - use 'change' event
            document.getElementById('customerType').addEventListener('change', updateCustomerSummary);
            document.getElementById('orderType').addEventListener('change', function() {
                toggleBookingTable();
            });

            // Booking table inputs - real-time updates
            document.getElementById('tableNumber').addEventListener('change', updateCustomerSummary);
            document.getElementById('reservationDate').addEventListener('input', updateCustomerSummary);
            document.getElementById('reservationTime').addEventListener('input', updateCustomerSummary);
            document.getElementById('tableRequests').addEventListener('input', updateCustomerSummary);

            // Call updateCustomerSummary on page load to set initial values
            updateCustomerSummary();
            updateOrderItemsSummary();

            // Hide booking table initially if Take Away is selected
            const currentOrderType = document.getElementById('orderType').value;
            if (currentOrderType !== 'Dine In') {
                document.getElementById('bookingTableSection').classList.add('d-none');
                document.getElementById('bookingDetails').classList.add('d-none');
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Set default visibility (Dine In selected by default)
            toggleBookingTable();
        });
    </script>
</body>

</html>