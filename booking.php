<?php include 'include/cn.php';

if (isset($_POST['btnReserve'])) {
    $customerName =  mysqli_real_escape_string($myCon, $_POST['CustomerName']);
    $phone          = mysqli_real_escape_string($myCon, $_POST['Phone']);
    $email          = mysqli_real_escape_string($myCon, $_POST['Email']);
    $address        = mysqli_real_escape_string($myCon, $_POST['Address']);

    $bookingDateTime = $_POST['BookingDate'];
    $bookingDate   = date('Y-m-d', strtotime($bookingDateTime));
    $bookingTime   = date('H:i:s', strtotime($bookingDateTime));

    $tableID       = (int)$_POST['TableID'];
    $guests        = (int)$_POST['NumberOfGuests'];
    $note          = mysqli_real_escape_string($myCon, $_POST['Note']);

    /* Check customer */
    $customerQuery = mysqli_query(
        $myCon,
        "SELECT CustomerID
         FROM Customers
         WHERE Phone = '$phone'"
    );

    if (mysqli_num_rows($customerQuery) > 0) {

        $customer = mysqli_fetch_assoc($customerQuery);
        $customerID = $customer['CustomerID'];
    } else {

        mysqli_query(
            $myCon,
            "INSERT INTO Customers
            (
                CustomerName,
                Phone,
                Email,
                Address
            )
            VALUES
            (
                '$customerName',
                '$phone',
                '$email',
                '$address'
            )"
        );

        $customerID = mysqli_insert_id($myCon);
    }

    /* Check if table already booked */
    $checkBooking = mysqli_query(
        $myCon,
        "SELECT *
         FROM TableBookings
         WHERE TableID = '$tableID'
         AND BookingDate = '$bookingDate'
         AND BookingTime = '$bookingTime'
         AND BookingStatus IN ('Pending','Confirmed')"
    );

    if (mysqli_num_rows($checkBooking) > 0) {

        echo "
        <script>
            alert('This table is already booked for the selected date and time.');
        </script>";
    } else {

        /* Insert booking */
        $insertBooking = mysqli_query(
            $myCon,
            "INSERT INTO TableBookings
            (
                CustomerID,
                TableID,
                BookingDate,
                BookingTime,
                NumberOfGuests,
                ContactPhone,
                BookingStatus,
                Note
            )
            VALUES
            (
                '$customerID',
                '$tableID',
                '$bookingDate',
                '$bookingTime',
                '$guests',
                '$phone',
                'Pending',
                '$note'
            )"
        );

        if ($insertBooking) {

            mysqli_query(
                $myCon,
                "UPDATE RestaurantTables
                 SET Status = 'Reserved'
                 WHERE TableID = '$tableID'"
            );

            echo "
            <script>
                alert('Table booked successfully.');
                window.location='booking.php';
            </script>";
        } else {

            echo "
            <script>
                alert('Booking failed: " . mysqli_error($myCon) . "');
            </script>";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'include/head.php'; ?>
    <link rel="stylesheet" href="css/booking.css">

    <style>
        .bg-breadcrumb {
            background: linear-gradient(rgba(19, 53, 123, 0.5), rgba(19, 53, 123, 0.5)), url(Banners/contact-booking.png);
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: scroll;
            /* padding: 150px 0 100px 0; */
            min-height: 70vh;
            display: flex;
            align-items: center;
            padding: 80px 0;
        }
    </style>
</head>



<body>
    <?php include 'include/topbar.php' ?>

    <div class="container-fluid position-relative p-0">
        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">Online Booking</h1>
            </div>
        </div>
        <!-- Header End -->

        <!-- Reservation Start -->
        <div class="contact container-fluid booking-section py-5"> 
            <div class="mx-auto text-center mt-0" style="max-width: 900px;">
                <h5 class="section-title px-3">Booking Now</h5>
            </div>           
            <div class="lattice-overlay"></div>
            <div class="fog-circle one"></div>
            <div class="fog-circle two"></div>
            <div class="container py-3">
                <div class="row g-5 align-items-center">

                    <!-- Left Content -->
                    <div class="col-lg-6">
                        <h5 class="text-warning">Reservation</h5>

                        <h1 class="mb-4">
                            Reserve Your Table Online
                        </h1>

                        <p class="mb-4">
                            Enjoy an unforgettable dining experience at our restaurant.
                            Reserve your table in advance and indulge in authentic Khmer
                            and international cuisine prepared by our talented chefs.
                        </p>

                        <p class="mb-4">
                            Whether you're planning a family dinner, a romantic date,
                            or a special celebration, we are ready to provide exceptional
                            service in a warm and welcoming atmosphere.
                        </p>

                        <a href="menu.php"
                            class="btn btn-light text-primary rounded-pill py-3 px-5 mt-2">
                            View Our Menu
                        </a>
                    </div>

                    <!-- Right Reservation Form -->
                    <div class="col-lg-6">
                        <div class="booking-card">
                            <h2 class="mb-3 text-shadow-blue-900">
                                Book Your Table Today
                            </h2>

                            <p class="mb-4">
                                Reserve your table online and enjoy delicious dishes,
                                outstanding service, and a memorable dining experience.
                            </p>

                            <form method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="name" placeholder="Your Name" name="CustomerName" required>
                                            <label for="name">Your Name</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control" id="phone" placeholder="Phone Number" name="Phone" required>
                                            <label for="phone">Phone Number</label>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email"
                                                class="form-control"
                                                name="Email"
                                                placeholder="Email Address">
                                            <label>Email Address</label>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text"
                                                class="form-control"
                                                name="Address"
                                                placeholder="Address">
                                            <label>Address</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Reservation Date & Time
                                        </label>
                                        <input type="datetime-local" class="form-control" name="BookingDate" id="datetime" required>
                                    </div>

                                    <!-- Table Selection -->
                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Select Table
                                        </label>

                                        <select class="form-select"
                                            name="TableID"
                                            required>

                                            <option value="">
                                                Choose Table
                                            </option>

                                            <?php
                                            $tables = mysqli_query($myCon, "
                                                    SELECT TableID,TableName,Capacity,Location
                                                    FROM restauranttables
                                                    WHERE Status='Available'
                                                    ORDER BY TableName
                                                ");

                                            while ($row = mysqli_fetch_assoc($tables)) {
                                            ?>
                                                <option value="<?= $row['TableID']; ?>">
                                                    <?= $row['TableName']; ?>
                                                    <?= $row['Location']; ?>
                                                    (<?= $row['Capacity']; ?> Persons)
                                                </option>
                                            <?php } ?>

                                        </select>
                                    </div>

                                    <!-- Number of Guests -->
                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Number of Guests
                                        </label>

                                        <input type="number"
                                            class="form-control"
                                            name="NumberOfGuests"
                                            min="1"
                                            required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Occasion
                                        </label>

                                        <select class="form-select"
                                            id="CategoriesSelect">

                                            <option>Birthday Celebration</option>
                                            <option>Family Dinner</option>
                                            <option>Business Meeting</option>
                                            <option>Romantic Dinner</option>

                                        </select>
                                    </div>

                                    <!-- Special Request -->
                                    <div class="col-12">
                                        <div class="form-floating">

                                            <textarea class="form-control"
                                                name="Note"
                                                placeholder="Special Request" style="height:100px"></textarea>

                                            <label>
                                                Special Request
                                            </label>

                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" name="btnReserve" class="col-12 btn btn-primary rounded-pill py-3">
                                            Reserve Now
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>

                    </div>

                </div>
            </div>
        </div>
        <!-- Reservation End -->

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

        <!-- Footer -->
        <?php include 'include/footer.php'; ?>

        <!-- Copyright -->
        <?php include 'include/copyright.php'; ?>

        <!-- Cart Button -->
        <?php include 'include/cart_btn.php'; ?>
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
</body>

</html>