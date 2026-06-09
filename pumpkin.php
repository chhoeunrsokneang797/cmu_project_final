<?php include 'include/cn.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'include/head.php';?>

</head>

<body>

    <?php include 'include/topbar.php' ?>

        <!-- Header Start -->
        <div class="carousel-header">
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active" style="min-height: 75vh; position: relative;">
                        <img src="Images/sokhakriver-menu/b1.jpg" class="img-fluid" alt="Image">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px;">
                                <h4 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Welcome
                                    To</h4>
                                <h2 class="display-4 text-capitalize text-white mb-4">Sokkhak River Lounge</h2>
                                <p class="mb-5 fs-5">Lorem Ipsum is simply dummy text of the printing and typesetting
                                    industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                                    1500s,
                                </p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="#">Discover
                                        Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item" style="min-height: 75vh; position: relative;">
                        <img src="Images/sokhakriver-menu/b2.jpg" class="img-fluid" alt="Image">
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
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="#">Discover
                                        Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item" style="min-height: 75vh; position: relative;">
                        <img src="Images/sokhakriver-menu/b3.jpg" class="img-fluid" alt="Image">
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
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5" href="#">Discover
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
        <!-- Header End -->

        <!-- Destination Start -->
        <div class="container-fluid destination py-3">
            <div class="container py-3">
                <div class="mx-auto text-center mb-3" style="max-width: 900px;">
                    <h5 class="section-title px-3">Our Menus</h5>
                    <h1 class="mb-0">In Golden Pumpkin Restaurant</h1>
                </div>
                <div class="tab-class text-center">
                    <ul class="nav nav-pills custom-tabs">
                        
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="pill" href="#tab-1">
                                <span>All</span>
                            </a>
                        </li>
                    
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#tab-2">
                                <span>Foods</span>
                            </a>
                        </li>
                    
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#tab-3">
                                <span>Desert</span>
                            </a>
                        </li>
                    
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="pill" href="#tab-4">
                                <span>Drinks</span>
                            </a>
                        </li>
                    
                    </ul>
                    <!-- Tabs Content -->
                    <div class="tab-content">
        
                        <!-- ================= TAB 1 ALL Items ================= -->
                        <div id="tab-1" class="tab-pane fade show active p-2">
                            <div class="destination-grid">
        
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/3.webp');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Local Beef Tenderloin Steak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Fresh Lime Juice</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin2.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Pumpkin Soup</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin3.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 18 Photos
                                        </div>
                                        <a href="img/destination-7.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $399
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Khmer Amork</h4>
                                        <p class="dest-meta">Hollywood, beaches & sunny vibes</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded"
                                        style="background-image: url('Images/pumpkin-menu/3.webp');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                            <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                            <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                            $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Local Beef Tenderloin Steak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                            View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded"
                                        style="background-image: url('Images/pumpkin-menu/pkin1.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                            <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                            <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                            $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Beef Lok Lak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                            View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded"
                                        style="background-image: url('Images/pumpkin-menu/pkin2.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                            <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                            <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                            $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Pumpkin Soup</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                            View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded"
                                        style="background-image: url('Images/pumpkin-menu/pkin3.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                            <i class="fa fa-images"></i> 18 Photos
                                        </div>
                                        <a href="img/destination-7.jpg" data-lightbox="destinations" class="dest-zoom">
                                            <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                            $399
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Khmer Amork</h4>
                                        <p class="dest-meta">Hollywood, beaches & sunny vibes</p>
                                        <a href="#" class="dest-link">
                                            View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
        
                            </div>
                        </div>
        
                        <!-- ================= TAB 2 Foods ================= -->
                        <div id="tab-2" class="tab-pane fade p-2">
                            <div class="destination-grid">
        
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/3.webp');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Local Beef Tenderloin Steak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin1.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Beef Lok Lak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin2.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Pumpkin Soup</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin3.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 18 Photos
                                        </div>
                                        <a href="img/destination-7.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $399
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Khmer Amork</h4>
                                        <p class="dest-meta">Hollywood, beaches & sunny vibes</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded"
                                        style="background-image: url('Images/pumpkin-menu/3.webp');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                            <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                            <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                            $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Local Beef Tenderloin Steak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                            View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded"
                                        style="background-image: url('Images/pumpkin-menu/pkin1.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                            <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                            <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                            $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Beef Lok Lak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                            View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded"
                                        style="background-image: url('Images/pumpkin-menu/pkin2.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                            <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                            <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                            $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Pumpkin Soup</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                            View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded"
                                        style="background-image: url('Images/pumpkin-menu/pkin3.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                            <i class="fa fa-images"></i> 18 Photos
                                        </div>
                                        <a href="img/destination-7.jpg" data-lightbox="destinations" class="dest-zoom">
                                            <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                            $399
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Khmer Amork</h4>
                                        <p class="dest-meta">Hollywood, beaches & sunny vibes</p>
                                        <a href="#" class="dest-link">
                                            View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
        
                            </div>
                        </div>
        
                        <!-- ================= TAB 3 Drinks ================= -->
                        <div id="tab-3" class="tab-pane fade p-2">
                            <div class="destination-grid">
        
                                <!-- Drink Item -->
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Local Beef Tenderloin Steak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Local Beef Tenderloin Steak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
        
                            </div>
                        </div>
        
                    </div>

                    <!-- ================= TAB 3 Drinks ================= -->
                        <div id="tab-4" class="tab-pane fade p-2">
                            <div class="destination-grid">
        
                                <!-- Drink Item -->
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Local Beef Tenderloin Steak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('Images/pumpkin-menu/pkin.jpg');background-size: cover; background-position: center;">
                                        <div class="dest-badge">
                                        <i class="fa fa-images"></i> 15 Photos
                                        </div>
                                        <a href="img/destination-2.jpg" data-lightbox="destinations" class="dest-zoom">
                                        <i class="fa fa-search-plus"></i>
                                        </a>
                                        <div class="dest-price">
                                        $299
                                        </div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title">Local Beef Tenderloin Steak</h4>
                                        <p class="dest-meta">Entertainment capital of the world</p>
                                        <a href="#" class="dest-link">
                                        View all places <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
        
                            </div>
                        </div>
        
                    </div>
        
                </div>
            </div>
        </div>
        <!-- Destination End -->

        <!-- Subscribe Start -->
        <div class="container-fluid subscribe py-5">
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
                            class="btn btn-primary rounded-pill position-absolute top-2 end-0 py-2 px-4 mt-2 me-2">Subscribe
                            Now</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Subscribe End -->

        <?php include 'include/footer.php';?>

        <?php include 'include/copyright.php';?>

    </div>
    <!-- Navbar & Hero End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i
            class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>


    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>