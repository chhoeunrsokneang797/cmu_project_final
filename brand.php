<?php include 'include/cn.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - S.CHEAT Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'include/header.php' ?>

    <!-- Categories Hero Section -->
    <section class="page-hero">
        <div class="container">
            <h1>Product Categories</h1>
            <p>Browse our wide selection of electronics and gadgets by category</p>
        </div>
    </section>

    <!-- Product Categories Section -->
    <section class="categories">
        <div class="container">
            <div class="categories-grid">
            <?php
            $sqlLatest = "SELECT * FROM `tbl_brand` WHERE id IN (SELECT brand FROM tbl_product)";
            $qrLatest = $myCon->query($sqlLatest);

            while($rLatest = $qrLatest->fetch_assoc()){
                $countPro = $myCon->query("SELECT COUNT(*) AS pCount FROM `tbl_product` WHERE `brand`=".$rLatest['id'])->fetch_assoc();
            echo '
            <div class="category-item">

                <div class="category-icon">
                    <img src="brand/'.$rLatest['logo'].'" 
                    alt="'.$rLatest['name'].'">
                </div>

                <h3>'.$rLatest['name'].'</h3>
                <p>'.$countPro['pCount'].'</p>
                <a href="shop.php?brandID='.$rLatest['id'].'"
                class="btn btn-primary">
                BUY
                </a>

            </div>
            ';
            }
            ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-main">
                <div class="footer-col">
                    <div class="footer-logo">
                        <i class="fas fa-mobile-alt"></i>
                        <span>S.CHEAT Store</span>
                    </div>
                    <p class="footer-address">
                        <i class="fas fa-map-marker-alt"></i>
                        123 Street, Russei Keo<br>
                        Cambodia
                    </p>
                    <p class="footer-phone">
                        <i class="fas fa-phone"></i>
                        +855 (16) 367-859
                    </p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Useful Links</h4>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Our Services</a></li>
                        <li><a href="#">Career</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Returns</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Information</h4>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Services</h4>
                    <ul>
                        <li><a href="#">Payment Methods</a></li>
                        <li><a href="#">Money-back Guarantee</a></li>
                        <li><a href="#">Product Returns</a></li>
                        <li><a href="#">Support Center</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 S.CHEAT Store. All rights reserved.</p>
                <div class="payment-methods">
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-apple-pay"></i>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>