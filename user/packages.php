<?php include 'include/cn.php';

$catResult = $myCon->query("SELECT CategoryID, CategoryName FROM Categories");
while ($row = $catResult->fetch_assoc()) {
    if ($row['CategoryName'] == 'Food') {
        $foodCatID = $row['CategoryID'];
    } elseif ($row['CategoryName'] == 'Dessert') {
        $dessertCatID = $row['CategoryID'];
    } elseif ($row['CategoryName'] == 'Drink') {
        $drinkCatID = $row['CategoryID'];
    }
}

if (isset($_POST['btnBooking'])) {
    $name = $_POST['customer_name'];
    $phone = $_POST['customer_phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $persons = $_POST['persons'];
    $table_type = $_POST['tableType'];
    $message = $_POST['message'];

    $sql = "INSERT INTO Orders (customer_name, customer_phone, date, time, persons, tableType, message) 
            VALUES ('$name','$phone','$date','$time','$persons','$table_type','$message')";

    $result = mysqli_query($myCon, $sql);
    if ($result) {
        echo "
            <script>
                alert('Booking Successfully');
                window.location='packages.php';
            </script>";
    } else {
        echo mysqli_error($myCon);
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'include/head.php'; ?>

</head>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Battambang:wght@100;300;400;700;900&family=Bayon&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');

    .btn-outline-secondary {
        border: 1px solid #0C447C;
        color: #0C447C;
    }

    .btn-outline-secondary:hover {
        color: #FFF;
        background: #0C447C;
    }
    /* Add Font Bayon to Item Name */
    .pkg-name {
        font-family: 'Battambang', system-ui;
        font-size: 18px;
        font-weight: 600;
    }
    
    /* Or target specifically */
    .packages-items .pkg-name {
        font-family: 'Battambang', system-ui;
    }
</style>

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
                        <a class="nav-link" data-bs-toggle="pill" href="#tab-2">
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

                <!-- =====================================================
                        TAB CONTENT
                    ===================================================== -->

                <div class="tab-content">
                    <!-- ================= TAB 1 : ALL ================= -->
                    <div id="tab-1" class="tab-pane fade show active">
                        <div class="packages-shell">
                            <div class="packages-items">
                                <?php
                                $sql = "SELECT * FROM MenuItems WHERE Status='Available' ORDER BY MenuItemID ASC";
                                $qr = $myCon->query($sql);
                                while ($row = $qr->fetch_assoc()) {
                                    echo '
                                    <div class="pkg-item theme-blue">
                                        <div class="pkg-accent"></div>
                                        
                                        <div class="pkg-thumb overflow-hidden rounded">
                                            <img src="images/trash/' . $row['Image'] . '"
                                            alt="' . $row['ItemName'] . '" 
                                            class="w-100 h-100 object-fit-cover">
                                        </div>
                                        
                                        <div class="pkg-info">
                                        <div class="pkg-name">' . $row['ItemName'] . '</div>
                                            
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
                                            <div class="pkg-price">$' . $row['Price'] . '</div>
                                            <div class="pkg-price-lbl">per package</div>
                                        </div>
                                            
                                        <button class="pkg-book-btn" onclick="addToCart(\'' . addslashes($row['ItemName']) . '\', ' . $row['Price'] . ')">
                                            Add to cart
                                        </button>
                                    </div>
                                    </div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- ================= TAB 2 : FOODS ================= -->
                    <div id="tab-2" class="tab-pane fade">
                        <div class="packages-shell">
                            <div class="packages-items">
                                <?php
                                $sql = "SELECT * FROM MenuItems WHERE CategoryID = $foodCatID AND Status='Available' ORDER BY MenuItemID ASC";
                                $qr = $myCon->query($sql);
                                if ($qr->num_rows > 0) {
                                    while ($row = $qr->fetch_assoc()) {
                                        echo '
                                        <div class="pkg-item theme-green">
                                            <div class="pkg-accent"></div>
                                            
                                            <div class="pkg-thumb overflow-hidden rounded">
                                                <img src="images/trash/' . $row['Image'] . '"
                                                alt="' . $row['ItemName'] . '" 
                                                class="w-100 h-100 object-fit-cover">
                                            </div>
                                            
                                            <div class="pkg-info">
                                            <div class="pkg-name">' . $row['ItemName'] . '</div>
                                                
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
                                                    <div class="pkg-price">$' . $row['Price'] . '</div>
                                                    <div class="pkg-price-lbl">per package</div>
                                                </div>
                                                
                                                <button class="pkg-book-btn" onclick="addToCart(\'' . addslashes($row['ItemName']) . '\', ' . $row['Price'] . ')">
                                                    Add to cart
                                                </button>
                                            </div>
                                        </div>';
                                    }
                                } else {
                                    echo '<div class="text-center text-muted py-5">
                                        <i class="fa fa-utensils fa-3x mb-3"></i>
                                        <p>No food items available</p>
                                    </div>';
                                }
                                ?>
                            </div>
                        </div>

                    </div>

                    <!-- ================= TAB 3 : DESSERT ================= -->
                    <div id="tab-3" class="tab-pane fade">
                        <div class="packages-shell">
                            <div class="packages-items">
                                <?php
                                $sql = "SELECT * FROM MenuItems WHERE CategoryID = $dessertCatID AND Status='Available' ORDER BY MenuItemID ASC";
                                $qr = $myCon->query($sql);
                                if ($qr->num_rows > 0) {
                                    while ($row = $qr->fetch_assoc()) {
                                        echo '
                                        <div class="pkg-item theme-blue">
                                            <div class="pkg-accent"></div>
                                            
                                            <div class="pkg-thumb overflow-hidden rounded">
                                                <img src="images/trash/' . $row['Image'] . '"
                                                alt="' . $row['ItemName'] . '" 
                                                class="w-100 h-100 object-fit-cover">
                                            </div>
                                            
                                            <div class="pkg-info">
                                            <div class="pkg-name">' . $row['ItemName'] . '</div>
                                                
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
                                                        Snack Time
                                                    </span>
                                                </div>
                                            </div>
                                                
                                            <div class="pkg-right">
                                                <div class="pkg-stars">★★★★</div>
                                                <div>
                                                    <div class="pkg-price">$' . $row['Price'] . '</div>
                                                    <div class="pkg-price-lbl">per package</div>
                                                </div>
                                                
                                                <button class="pkg-book-btn" onclick="addToCart(\'' . addslashes($row['ItemName']) . '\', ' . $row['Price'] . ')">
                                                    Add to cart
                                                </button>
                                            </div>
                                        </div>';
                                    }
                                } else {
                                    echo '<div class="text-center text-muted py-5">
                                        <i class="fa fa-birthday-cake fa-3x mb-3"></i>
                                        <p>No dessert items available</p>
                                    </div>';
                                }
                                ?>

                            </div>
                        </div>
                    </div>

                    <!-- ================= TAB 4 : DRINKS ================= -->
                    <div id="tab-4" class="tab-pane fade">
                        <div class="packages-shell">
                            <div class="packages-items">
                                <?php
                                $sql = "SELECT * FROM MenuItems WHERE CategoryID = $drinkCatID  AND Status='Available' ORDER BY MenuItemID ASC";
                                $qr = $myCon->query($sql);
                                if ($qr->num_rows > 0) {
                                    while ($row = $qr->fetch_assoc()) {
                                        echo '
                                        <div class="pkg-item theme-green">
                                            <div class="pkg-accent"></div>
                                            
                                            <div class="pkg-thumb overflow-hidden rounded">
                                                <img src="images/trash/' . $row['Image'] . '"
                                                alt="' . $row['ItemName'] . '" 
                                                class="w-100 h-100 object-fit-cover">
                                            </div>
                                            
                                            <div class="pkg-info">
                                            <div class="pkg-name">' . $row['ItemName'] . '</div>
                                                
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
                                                        All Day
                                                    </span>
                                                </div>
                                            </div>
                                                
                                            <div class="pkg-right">
                                                <div class="pkg-stars">★★★★</div>
                                                <div>
                                                    <div class="pkg-price">$' . $row['Price'] . '</div>
                                                    <div class="pkg-price-lbl">per package</div>
                                                </div>
                                                
                                                <button class="pkg-book-btn" onclick="addToCart(\'' . addslashes($row['ItemName']) . '\', ' . $row['Price'] . ')">
                                                    Add to cart
                                                </button>
                                            </div>
                                        </div>';
                                    }
                                } else {
                                    echo '<div class="text-center text-muted py-5">
                                        <i class="fa fa-coffee fa-3x mb-3"></i>
                                        <p>No drink items available</p>
                                    </div>';
                                }
                                ?>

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
                                        <button class="btn booking-btn w-100" type="submit" name="btnBooking">Reserve Now</button>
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