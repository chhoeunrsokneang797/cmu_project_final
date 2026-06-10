<!-- Spinner Start -->
<div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="sr-only">Loading...</span>
    </div>
</div>
<!-- Spinner End -->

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
                <!-- <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle <?= in_array($current_page, ['pumpkin.php', 'Jomno.php', 'malis.php', 'sokkhak.php']) ? 'active' : ''; ?>" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu m-0">
                        <a href="pumpkin.php" class="dropdown-item <?= ($current_page == 'pumpkin.php') ? 'active' : ''; ?>">Golden Pumpkin</a>
                        <a href="Jomno.php" class="dropdown-item <?= ($current_page == 'Jomno.php') ? 'active' : ''; ?>">JomNo Modern</a>
                        <a href="malis.php" class="dropdown-item <?= ($current_page == 'malis.php') ? 'active' : ''; ?>">Malis Siem Reap</a>
                        <a href="sokkhak.php" class="dropdown-item <?= ($current_page == 'sokkhak.php') ? 'active' : ''; ?>">Sokkhak River Lounge</a>
                    </div>
                </div> -->
                <a href="contact.php" class="nav-item nav-link <?= ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
                                
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><small><i class="fa fa-user me-2"></i> Account</small></a>
                    <div class="dropdown-menu rounded" style="cursor: pointer;">
                        <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#registerModal"><i class="fa fa-user me-2"></i>Register</a>    
                        <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="fa fa-sign-in-alt me-2"></i>Login</a>                   
                    </div>                                                            
                </div>                
            </div>
        </div>
    </nav>
</div>
<!-- Navbar End -->