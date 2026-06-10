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

<style>
    @import url('https://fonts.googleapis.com/css2?family=Battambang:wght@100;300;400;700;900&family=Bayon&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');

    .dest-body .dest-title {
        font-family: 'Battambang', system-ui;
        font-size: 18px;
        font-weight: 600;
    }
</style>

<head>
    <?php include 'include/head.php'; ?>

</head>

<body>

    <?php include 'include/topbar.php' ?>

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb-packages">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-3">Packages</h1>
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
                <h1 class="mb-0">IN ANGKOR SIEM REAP</h1>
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
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/LokLak.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ឡុកឡាក់សាច់គោ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/rice-noodles.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">គុយទាវ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/PrahokKtiss.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ប្រហុកខ្ទិះ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/BawBaw.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">បបរគ្រឿង</h4>
                                    <p class="dest-meta">Hollywood, beaches & sunny vibes</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/Amok.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">អាមុកខ្មែរ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/Tik-Kroeung.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ទឹកគ្រឿង</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a href="#" class="dest-link">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/Mju-Kroeung.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">សម្លម្ជូរគ្រឿងសាច់គោ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/Bay-Cha-sach-ko.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">បាយឆាសាច់គោ</h4>
                                    <p class="dest-meta">Hollywood, beaches & sunny vibes</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ================= TAB 2 Foods ================= -->
                    <div id="tab-2" class="tab-pane fade p-2">
                        <div class="destination-grid">

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/LokLak.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ឡុកឡាក់សាច់គោ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/rice-noodles.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">គុយទាវ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/PrahokKtiss.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ប្រហុកខ្ទិះ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/BawBaw.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">បបរគ្រឿង</h4>
                                    <p class="dest-meta">Hollywood, beaches & sunny vibes</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/Amok.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">អាមុកខ្មែរ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/Tik-Kroeung.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ទឹកគ្រឿង</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a href="#" class="dest-link">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/Mju-Kroeung.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">សម្លម្ជូរគ្រឿងសាច់គោ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/foodsMenu/Bay-Cha-sach-ko.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 2.50
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">បាយឆាសាច់គោ</h4>
                                    <p class="dest-meta">Hollywood, beaches & sunny vibes</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ================= TAB 3 Desserts ================= -->
                    <div id="tab-3" class="tab-pane fade p-2">
                        <div class="destination-grid">

                            <!-- Desserts Item -->
                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/dessertsMenu/Banh_Ja-neuk.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">បាញ់ចានឿក</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/dessertsMenu/NomLort.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">លឺត</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/dessertsMenu/Num_Ansom_Chek.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">នំអន្សមចេក</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/dessertsMenu/Tub_Tim_Grob.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">គ្រាប់ទទឹម</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/dessertsMenu/Sankhya_Lapov.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">សង់ខ្យាល្ពៅ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/dessertsMenu/Khmer-Banana-Dessert.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ចេកខ្ទិះ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/dessertsMenu/Bay-Domnerb-Song-Chja.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">បាយដំណើបសង់ខ្យា</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/dessertsMenu/BorBor-Thnort.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">បបរត្នោត</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ================= TAB 3 Drinks ================= -->
                    <div id="tab-4" class="tab-pane fade p-2">
                        <div class="destination-grid">

                            <!-- Drink Item -->
                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/DrinkMenu/Cambodia-Water.png');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.25
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ទឹកសុទ្ធកម្ពុជា</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/DrinkMenu/ទឹកអំពៅ.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.75
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ទឹកអំពៅ</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/DrinkMenu/vigor-cambodia.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">Vigor Drink</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/DrinkMenu/champion-drink.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">Champion Drink</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/DrinkMenu/red-sting.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">Red Sting</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/DrinkMenu/yellow-sting.jpg');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">Yellow Sting</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/DrinkMenu/blue-sting.webp');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">Blue Sting</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="dest-item">
                                <div class="dest-img position-relative overflow-hidden rounded"
                                    style="background-image: url('images/DrinkMenu/provida-water.png');background-size: cover; background-position: center; min-height: 300px;">

                                    <a class="dest-zoom" onclick="return confirm('Please register and login to continue!')">
                                        <i class=" fas fa-shopping-cart"></i>
                                    </a>
                                    <div class="dest-price">
                                        $ 0.99
                                    </div>
                                </div>
                                <div class="dest-body">
                                    <h4 class="dest-title">ទឹកសុទ្ធប្រូវីដា</h4>
                                    <p class="dest-meta">Entertainment capital of the world</p>
                                    <a class="dest-link" onclick="return confirm('Please register and login to continue!')">
                                        Add To Cart <i class="fa fa-arrow-right"></i>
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