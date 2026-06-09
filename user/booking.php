<?php include 'include/cn.php';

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
                window.location='booking.php';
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
    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Outfit', sans-serif;
        background: #ffffff;
    }

    /* ─────────────────────────────────────
       VARIABLES
───────────────────────────────────── */
    :root {
        --navy: #13357B;
        --dark: #0d1b3e;
        --blue: #0d6efd;
        --white: #ffffff;
        --cream: #f8f9fe;
        --light: #eef2ff;
        --muted: #6b7280;
        --border: rgba(19, 53, 123, 0.10);
    }

    /* ─────────────────────────────────────
       SECTION
    ───────────────────────────────────── */
    .services-section {
        padding: 100px 0 110px;
        background: var(--white);
        position: relative;
        overflow: hidden;
    }

    /* subtle background geometry top-right */
    .services-section::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -100px;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        border: 60px solid rgba(19, 53, 123, 0.04);
        pointer-events: none;
    }

    .services-section::after {
        content: "";
        position: absolute;
        bottom: -60px;
        left: -60px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        border: 40px solid rgba(13, 110, 253, 0.04);
        pointer-events: none;
    }

    .services-container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 40px;
        position: relative;
        z-index: 1;
    }

    /* ─────────────────────────────────────
       SECTION HEADER
    ───────────────────────────────────── */
    .services-header {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: end;
        margin-bottom: 60px;
    }

    .header-left .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .eyebrow-line {
        width: 36px;
        height: 2px;
        background: var(--navy);
        border-radius: 2px;
    }

    .eyebrow-text {
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 3.5px;
        text-transform: uppercase;
        color: var(--navy);
    }

    .services-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 3vw, 44px);
        font-weight: 700;
        color: var(--dark);
        line-height: 1.15;
    }

    .services-title em {
        font-style: italic;
        color: var(--navy);
    }

    .header-right {
        padding-bottom: 6px;
    }

    .header-right p {
        font-size: 15px;
        color: var(--muted);
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .btn-all-services {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--navy);
        color: var(--white);
        font-family: 'Outfit', sans-serif;
        font-size: 13.5px;
        font-weight: 500;
        padding: 12px 26px;
        border-radius: 50px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
    }

    .btn-all-services:hover {
        background: var(--dark);
        color: var(--white);
        transform: translateY(-2px);
    }

    .btn-all-services i {
        font-size: 11px;
    }

    /* ─────────────────────────────────────
       CARDS GRID — 4 columns top row
       then a wide feature card + 2 cards
    ───────────────────────────────────── */

    /* ROW 1: 4 equal cards */
    .cards-row-1 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 18px;
    }

    /* ROW 2: 1 wide + 2 normal */
    .cards-row-2 {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 18px;
    }

    /* ── Base card ── */
    .svc-card {
        background: var(--cream);
        border-radius: 18px;
        padding: 30px 26px;
        border: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        transition: border-color 0.3s, transform 0.3s, background 0.3s;
        cursor: default;
        animation: cardFadeUp 0.5s ease both;
    }

    .svc-card:nth-child(1) {
        animation-delay: 0.05s;
    }

    .svc-card:nth-child(2) {
        animation-delay: 0.12s;
    }

    .svc-card:nth-child(3) {
        animation-delay: 0.19s;
    }

    .svc-card:nth-child(4) {
        animation-delay: 0.26s;
    }

    @keyframes cardFadeUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .svc-card:hover {
        border-color: var(--navy);
        transform: translateY(-5px);
        background: var(--white);
    }

    /* ── Filled navy variant ── */
    .svc-card.navy {
        background: var(--navy);
        border-color: var(--navy);
    }

    .svc-card.navy .card-icon-wrap {
        background: rgba(255, 255, 255, 0.12);
    }

    .svc-card.navy .card-icon-wrap i {
        color: #fff;
    }

    .svc-card.navy .svc-title {
        color: #fff;
    }

    .svc-card.navy .svc-desc {
        color: rgba(255, 255, 255, 0.65);
    }

    .svc-card.navy .svc-link {
        color: rgba(255, 255, 255, 0.8);
    }

    .svc-card.navy:hover {
        background: #0f2860;
        border-color: #0f2860;
    }

    .svc-card.navy .card-number {
        color: rgba(255, 255, 255, 0.06);
    }

    /* ── Wide feature card (row 2, col 1) ── */
    .svc-card.wide {
        flex-direction: row;
        align-items: center;
        gap: 28px;
        padding: 32px 36px;
    }

    .svc-card.wide .card-icon-wrap {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        flex-shrink: 0;
    }

    .svc-card.wide .card-icon-wrap i {
        font-size: 24px;
    }

    .svc-card.wide .card-body {
        flex: 1;
    }

    .svc-card.wide .card-number {
        font-size: 100px;
        bottom: -20px;
        right: 24px;
    }

    /* ghost number */
    .card-number {
        position: absolute;
        bottom: -8px;
        right: 16px;
        font-family: 'Playfair Display', serif;
        font-size: 72px;
        font-weight: 700;
        line-height: 1;
        color: rgba(19, 53, 123, 0.05);
        user-select: none;
        pointer-events: none;
    }

    /* icon circle */
    .card-icon-wrap {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: var(--light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        flex-shrink: 0;
        transition: background 0.3s;
    }

    .card-icon-wrap i {
        font-size: 20px;
        color: var(--navy);
        transition: color 0.3s, transform 0.3s;
    }

    .svc-card:not(.navy):hover .card-icon-wrap {
        background: var(--navy);
    }

    .svc-card:not(.navy):hover .card-icon-wrap i {
        color: var(--white);
        transform: scale(1.1);
    }

    .svc-title {
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 500;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .svc-desc {
        font-size: 13px;
        color: var(--muted);
        line-height: 1.75;
        flex: 1;
        margin-bottom: 18px;
    }

    .svc-card.wide .svc-desc {
        margin-bottom: 0;
    }

    .svc-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--navy);
        text-decoration: none;
        transition: gap 0.2s, color 0.2s;
    }

    .svc-link:hover {
        gap: 10px;
        color: var(--blue);
    }

    .svc-link i {
        font-size: 10px;
    }

    /* ── Tag badge on card ── */
    .svc-badge {
        display: inline-block;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 3px 10px;
        border-radius: 50px;
        background: var(--light);
        color: var(--navy);
        margin-bottom: 14px;
        align-self: flex-start;
    }

    .svc-card.navy .svc-badge {
        background: rgba(255, 255, 255, 0.15);
        color: rgba(255, 255, 255, 0.85);
    }

    /* ─────────────────────────────────────
       STATS STRIP
    ───────────────────────────────────── */
    .stats-strip {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0;
        margin-top: 56px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--border);
    }

    .stat-item {
        padding: 28px 24px;
        text-align: center;
        background: var(--white);
        border-right: 1px solid var(--border);
        transition: background 0.3s;
    }

    .stat-item:last-child {
        border-right: none;
    }

    .stat-item:first-child {
        background: var(--navy);
    }

    .stat-item:first-child .stat-num {
        color: #fff;
    }

    .stat-item:first-child .stat-label {
        color: rgba(255, 255, 255, 0.6);
    }

    .stat-item:hover:not(:first-child) {
        background: var(--light);
    }

    .stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        font-weight: 700;
        color: var(--navy);
        line-height: 1;
        margin-bottom: 6px;
    }

    .stat-label {
        font-size: 12px;
        color: var(--muted);
        letter-spacing: 0.3px;
    }

    /* ─────────────────────────────────────
       RESPONSIVE
    ───────────────────────────────────── */
    @media (max-width: 1024px) {
        .cards-row-1 {
            grid-template-columns: repeat(2, 1fr);
        }

        .cards-row-2 {
            grid-template-columns: 1fr 1fr;
        }

        .svc-card.wide {
            grid-column: span 2;
        }
    }

    @media (max-width: 768px) {
        .services-header {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .cards-row-1 {
            grid-template-columns: repeat(2, 1fr);
        }

        .cards-row-2 {
            grid-template-columns: 1fr;
        }

        .svc-card.wide {
            grid-column: span 1;
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .stats-strip {
            grid-template-columns: repeat(2, 1fr);
        }

        .stat-item:nth-child(2) {
            border-right: none;
        }

        .stat-item:nth-child(3) {
            border-top: 1px solid var(--border);
        }

        .stat-item:nth-child(4) {
            border-top: 1px solid var(--border);
            border-right: none;
        }
    }

    @media (max-width: 540px) {
        .services-section {
            padding: 60px 0;
        }

        .services-container {
            padding: 0 20px;
        }

        .cards-row-1 {
            grid-template-columns: 1fr;
        }

        .cards-row-2 {
            grid-template-columns: 1fr;
        }

        .svc-card.wide {
            grid-column: span 1;
        }

        .stats-strip {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>

<body>
    <?php include 'include/topbar.php' ?>

    <div class="container-fluid position-relative p-0">
        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">Online Booking</h1>
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="">Pages</a></li>
                        <li class="breadcrumb-item text-white">Online Booking</li>
                    </ol>
            </div>
        </div>
        <!-- Header End -->

        <!-- Tour Booking Start -->
        <div class="container-fluid booking bg-light py-5">
            <div class="mx-auto text-center mb-3" style="max-width: 900px;">
                <h5 class="section-title px-3">Online Booking</h5>
            </div>
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <h5 class="section-booking-title text-primary pe-3">Booking</h5>
                        <h1 class="mb-4">Online Booking</h1>
                        <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur maxime ullam esse fuga blanditiis accusantium pariatur quis sapiente, veniam doloribus praesentium? Repudiandae iste voluptatem fugiat doloribus quasi quo iure officia.
                        </p>
                        <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur maxime ullam esse fuga blanditiis accusantium pariatur quis sapiente, veniam doloribus praesentium? Repudiandae iste voluptatem fugiat doloribus quasi quo iure officia.
                        </p>
                        <a href="#" class="btn btn-primary text-white rounded-pill py-3 px-5 mt-2">Read More</a>
                    </div>
                    <div class="col-lg-6">
                        <h1 class="mb-3">Book A Tour Deals</h1>
                        <p class="mb-4">Get <span class="text-warning">50% Off</span> On Your First Adventure Trip With Travela. Get More Deal Offers Here.</p>
                        <form action="booking.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-white border-0" name="customer_name" id="customer_name" placeholder="Your Name">
                                        <label for="name">Your Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-white border-0" name="customer_phone" id="customer_phone" placeholder="Your Phone Number">
                                        <label for="phone">Your Phone Number</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating date" id="date" data-target-input="nearest">
                                        <input type="date" class="form-control bg-white border-0" name="date" id="date" placeholder="Date" data-target="#date" data-toggle="datetimepicker" />
                                        <label for="date">Date</label>
                                    </div>
                                </div>
                                <!-- <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select bg-white border-0" id="select1">
                                            <option value="1">Destination 1</option>
                                            <option value="2">Destination 2</option>
                                            <option value="3">Destination 3</option>
                                        </select>
                                        <label for="select1">Destination</label>
                                    </div>
                                </div> -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="time" class="form-control bg-white border-0" name="time" id="time" placeholder="Time" />
                                        <label for="time">Time</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select bg-white border-0" name="persons" id="persons" placeholder="Number of People">
                                            <option value="1 នាក់">1 Person</option>
                                            <option value="2 នាក់">2 Person</option>
                                            <option value="3 នាក់ឡើង">3+ Person</option>
                                        </select>
                                        <label for="persons">Number of People</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select bg-white border-0" name="tableType" id="tableType">
                                            <option value="Indoor">Indoor</option>
                                            <option value="Outdoor">Outdoor</option>
                                        </select>
                                        <label for="tableType">Indoor / Outdoor</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control bg-white border-0" placeholder="Special Request" name="message" id="message" style="height: 100px"></textarea>
                                        <label for="message">Special Request</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary text-white w-100 py-3" type="submit" name="btnBooking">Book Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Tour Booking End -->

        <!-- Subscribe Start -->
        <div class="container-fluid subscribe py-5">
            <div class="container text-center py-5">
                <div class="mx-auto text-center" style="max-width: 900px;">
                    <h5 class="subscribe-title px-3">Subscribe</h5>
                    <h1 class="text-white mb-4">Our Newsletter</h1>
                    <p class="text-white mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum tempore nam, architecto doloremque velit explicabo? Voluptate sunt eveniet fuga eligendi! Expedita laudantium fugiat corrupti eum cum repellat a laborum quasi.
                    </p>
                    <div class="position-relative mx-auto">
                        <input class="form-control border-primary rounded-pill w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary rounded-pill position-absolute top-0 end-0 py-2 px-4 mt-2 me-2">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Subscribe End -->

        <?php include 'include/footer.php'; ?>

        <?php include 'include/copyright.php'; ?>
    </div>
    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>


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