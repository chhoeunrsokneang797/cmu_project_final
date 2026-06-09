<?php include 'include/cn.php';

// if (isset($_POST['btnBooking'])) {
//     $name = $_POST['customer_name'];
//     $phone = $_POST['customer_phone'];
//     $date = $_POST['date'];
//     $time = $_POST['time'];
//     $persons = $_POST['persons'];
//     $table_type = $_POST['tableType'];
//     $message = $_POST['message'];

//     $sql = "INSERT INTO Orders (customer_name, customer_phone, date, time, persons, tableType, message) 
//             VALUES ('$name','$phone','$date','$time','$persons','$table_type','$message')";

//     $result = mysqli_query($myCon, $sql);
//     if ($result) {
//         echo "
//             <script>
//                 alert('Booking Successfully');
//                 window.location='packages.php';
//             </script>";
//     } else {
//         echo mysqli_error($myCon);
//     }
// }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'include/head.php'; ?>

</head>

<body>

    <?php include 'include/topbar.php' ?>

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb-packages">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-3">Travel Packages</h1>
            <p class="text-white mb-3 fs-5">Lorem Ipsum is simply dummy text of the printing and typesetting
                industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                1500s,
            </p>
        </div>
    </div>
    <!-- Header End -->

    <!-- Destination Start -->
    <div class="container-fluid destination py-3">
        <div class="container py-3">
            <!-- Title -->
            <div class="mx-auto text-center mb-3" style="max-width: 900px;">
                <h5 class="section-title px-3">Our Menus</h5>
                <h1 class="mb-0">IN ANG KOR SIEM REAP</h1>
            </div>

            <div class="tab-class text-center">

                <!-- Tabs -->
                <ul class="nav nav-pills custom-tabs justify-content-center mb-3">

                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="pill" href="#tab-1">
                            <span>All</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="pill" href="#tab-4">
                            <span>Foods</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="pill" href="#tab-5">
                            <span>Dessert</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="pill" href="#tab-6">
                            <span>Drinks</span>
                        </a>
                    </li>

                </ul>

                <!-- =====================================================
                        TAB CONTENT
                    ===================================================== -->

                <div class="tab-content">

                    <!-- ================= TAB 1 : ALL ================= -->
                    <div id="tab-1" class="tab-pane fade show active">

                        <div class="packages-shell">
                            <div class="packages-items">

                                <!-- Item -->
                                <div class="pkg-item theme-blue">

                                    <div class="pkg-accent"></div>

                                    <div class="pkg-thumb overflow-hidden rounded">
                                        <img src="Images/pumpkin-menu/1.jpg" alt="" class="w-100 h-100 object-fit-cover">
                                    </div>

                                    <div class="pkg-info">
                                        <div class="pkg-name">Fresh Spring Rolls</div>

                                        <div class="pkg-meta">
                                            Golden Pumpkin Restaurant · Siem Reap
                                        </div>

                                        <div class="pkg-tags">
                                            <span class="pkg-tag">
                                                <i class="fa fa-map-marker-alt"></i>
                                                Taphul Road
                                            </span>

                                            <span class="pkg-tag">
                                                <i class="fa fa-clock"></i>
                                                Lunch & Dinner
                                            </span>

                                            <span class="pkg-tag">
                                                <i class="fa fa-user"></i>
                                                Groups
                                            </span>
                                        </div>
                                    </div>

                                    <div class="pkg-right">

                                        <div class="pkg-stars">★★★★★</div>

                                        <div>
                                            <div class="pkg-price">$1.75</div>
                                            <div class="pkg-price-lbl">per package</div>
                                        </div>

                                        <button class="pkg-book-btn" onclick="return confirm('Please register and login to continue!')">
                                            Book Now
                                        </button>

                                    </div>

                                </div>

                                <!-- Item -->
                                <div class="pkg-item theme-green">

                                    <div class="pkg-accent"></div>

                                    <div class="pkg-thumb overflow-hidden rounded">
                                        <img src="Images/pumpkin-menu/5.jpg" alt="" class="w-100 h-100 object-fit-cover">
                                    </div>

                                    <div class="pkg-info">
                                        <div class="pkg-name">
                                            Muesli with yoghurt & fruit salad
                                        </div>

                                        <div class="pkg-meta">
                                            Golden Pumpkin Restaurant · Siem Reap
                                        </div>

                                        <div class="pkg-tags">
                                            <span class="pkg-tag">
                                                <i class="fa fa-map-marker-alt"></i>
                                                Taphul Road
                                            </span>

                                            <span class="pkg-tag">
                                                <i class="fa fa-clock"></i>
                                                Lunch & Dinner
                                            </span>

                                            <span class="pkg-tag">
                                                <i class="fa fa-user"></i>
                                                Groups
                                            </span>
                                        </div>
                                    </div>

                                    <div class="pkg-right">

                                        <div class="pkg-stars">★★★★</div>

                                        <div>
                                            <div class="pkg-price">$3.75</div>
                                            <div class="pkg-price-lbl">per package</div>
                                        </div>

                                        <button class="pkg-book-btn" onclick="return confirm('Please register and login to continue!')">
                                            Book Now
                                        </button>

                                    </div>

                                </div>

                            </div>
                        </div>


                    </div>

                    <!-- ================= TAB 4 : FOODS ================= -->
                    <div id="tab-4" class="tab-pane fade">

                        <div class="packages-shell">
                            <div class="packages-items">

                                <!-- Food -->
                                <div class="pkg-item theme-amber">

                                    <div class="pkg-accent"></div>

                                    <div class="pkg-thumb overflow-hidden rounded">
                                        <img src="Images/pumpkin-menu/14.jpg" alt="" class="w-100 h-100 object-fit-cover">
                                    </div>

                                    <div class="pkg-info">
                                        <div class="pkg-name">
                                            Baguette Tomato Pizza
                                        </div>

                                        <div class="pkg-meta">
                                            Golden Pumpkin Restaurant · Siem Reap
                                        </div>

                                        <div class="pkg-tags">
                                            <span class="pkg-tag">
                                                <i class="fa fa-map-marker-alt"></i>
                                                Taphul Road
                                            </span>

                                            <span class="pkg-tag">
                                                <i class="fa fa-clock"></i>
                                                Lunch & Dinner
                                            </span>

                                            <span class="pkg-tag">
                                                <i class="fa fa-user"></i>
                                                Groups
                                            </span>
                                        </div>
                                    </div>

                                    <div class="pkg-right">

                                        <div class="pkg-stars">★★★★</div>

                                        <div>
                                            <div class="pkg-price">$3.50</div>
                                            <div class="pkg-price-lbl">per package</div>
                                        </div>

                                        <button class="pkg-book-btn" onclick="return confirm('Please register and login to continue!')">
                                            Book Now
                                        </button>

                                    </div>

                                </div>

                                <!-- Food -->
                                <div class="pkg-item theme-amber">

                                    <div class="pkg-accent"></div>

                                    <div class="pkg-thumb overflow-hidden rounded">
                                        <img src="Images/pumpkin-menu/3.webp" alt="" class="w-100 h-100 object-fit-cover">
                                    </div>

                                    <div class="pkg-info">
                                        <div class="pkg-name">
                                            Beef Tenderloin
                                        </div>

                                        <div class="pkg-meta">
                                            Jomno Modern Khmer Cuisine · Siem Reap
                                        </div>

                                        <div class="pkg-tags">
                                            <span class="pkg-tag">
                                                <i class="fa fa-map-marker-alt"></i>
                                                Wat Damnak
                                            </span>

                                            <span class="pkg-tag">
                                                <i class="fa fa-clock"></i>
                                                Lunch & Dinner
                                            </span>

                                            <span class="pkg-tag">
                                                <i class="fa fa-user"></i>
                                                Groups
                                            </span>
                                        </div>
                                    </div>

                                    <div class="pkg-right">

                                        <div class="pkg-stars">★★★★</div>

                                        <div>
                                            <div class="pkg-price">$19.00</div>
                                            <div class="pkg-price-lbl">per package</div>
                                        </div>

                                        <button class="pkg-book-btn" onclick="return confirm('Please register and login to continue!')">
                                            Book Now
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
    <!-- Destination End -->

    <!-- Tour Booking Start -->
    <div class="booking-section mb-4">
        <div class="container">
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
                                    <a href="packages.php" class="btn booking-btn w-100" onclick="return confirm('Please register and login to continue!')"> Reserve Now </a>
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
                        class="btn btn-primary rounded-pill position-absolute top-0 end-0 py-2 px-4 mt-2 me-2">Subscribe
                        Now</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Subscribe End -->

    <?php include 'include/footer.php'; ?>

    <?php include 'include/copyright.php'; ?>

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