<!-- Spinner Start -->
<div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="sr-only">Loading...</span>
    </div>
</div>
<!-- Spinner End -->

<!-- Topbar Start -->
<div class="container-fluid bg-primary px-5 d-none d-lg-block ">
    <div class="row gx-0">
        <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
            <!-- <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i
                        class="fab fa-telegram fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i
                        class="fab fa-facebook-f fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i
                        class="fab fa-instagram fw-normal"></i></a>
            </div> -->
        </div>
        <div class="col-lg-4 text-center text-lg-end">
            <div class="d-inline-flex align-items-center" style="height: 45px;">`
                <div class="text-light"  data-bs-toggle="modal" data-bs-target="#cartModal">
                    <a type="button"><small class="me-3 text-light"><i class="fas fa-shopping-cart me-2"></i>Cart</small></a>
                </div>

                <div class="dropdown">
                    <a href="#" class="dropdown-toggle text-light" data-bs-toggle="dropdown"><small><i class="fa fa-user me-2"></i> My Profile</small></a>
                    <div class="dropdown-menu rounded">
                        <!-- <a href="dashboard.php" class="dropdown-item"><i class="fas fa-user-alt me-2"></i> Dashboard</a> -->
                        <a href="#" class="dropdown-item"><i class="fas fa-user-alt me-2"></i> <?php echo $_SESSION['FullName']; ?> </a>
                        <a href="logout.php" class="dropdown-item"><i class="fas fa-power-off me-2"></i> Log Out </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->
<!-- Navbar & Hero Start -->

<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="container-fluid position-relative p-0">

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
        <a href="" class="navbar-brand p-0">
            <h3 class="m-0 logo-title">
                <img src="Images/logo-ang.svg" class=" me-2 logo-img" alt="Logo">
                ANGKOR SIEM REAP
            </h3>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="index.php" class="nav-item nav-link <?= ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
                <a href="about.php" class="nav-item nav-link <?= ($current_page == 'about.php') ? 'active' : ''; ?>">About</a>
                <a href="services.php" class="nav-item nav-link <?= ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a>
                <a href="packages.php" class="nav-item nav-link <?= ($current_page == 'packages.php') ? 'active' : ''; ?>">Packages</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle <?= in_array($current_page, ['pumpkin.php', 'Jomno.php', 'malis.php', 'sokkhak.php']) ? 'active' : ''; ?>" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu m-0">
                        <a href="pumpkin.php" class="dropdown-item <?= ($current_page == 'pumpkin.php') ? 'active' : ''; ?>">Golden Pumpkin</a>
                        <a href="Jomno.php" class="dropdown-item <?= ($current_page == 'Jomno.php') ? 'active' : ''; ?>">JomNo Modern</a>
                        <a href="malis.php" class="dropdown-item <?= ($current_page == 'malis.php') ? 'active' : ''; ?>">Malis Siem Reap</a>
                        <a href="sokkhak.php" class="dropdown-item <?= ($current_page == 'sokkhak.php') ? 'active' : ''; ?>">Sokkhak River Lounge</a>
                    </div>
                </div>
                <a href="contact.php" class="nav-item nav-link <?= ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
            </div>
            <a href="booking.php" class="btn btn-primary rounded-pill py-2 px-4 ms-lg-4">Book Now</a>
        </div>
    </nav>
</div>
<!-- Navbar End -->