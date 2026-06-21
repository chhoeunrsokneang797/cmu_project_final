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
                window.location='menu.php';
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
    @import url('https://fonts.googleapis.com/css2?family=Battambang:wght@100;300;400;700;900&family=Bayon&family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');

    .product-name {
        font-family: "Kantumruy Pro", sans-serif;
    }
    .bg-breadcrumb-packages {
    background: linear-gradient(rgba(19, 53, 123, 0.5), rgba(19, 53, 123, 0.5)), url(Banners/banner-package.jpg);
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    background-attachment: scroll;
    min-height: 70vh;
    display: flex;
    align-items: center;
    padding: 80px 0;
}

    /* ── Pale Fog Palette ──────────────────────────────────── */
    :root {
        --fog-bg: #F1EFE8;
        --fog-mid: #D3D1C7;
        --fog-deep: #B4B2A9;
        --fog-text: #2C2C2A;
        --fog-text-soft: #5F5E5A;
        --sr-blue-deep: #042C53;
        --sr-blue-base: #0C447C;
        --sr-blue-mid: #185FA5;
        --sr-blue-light: #378ADD;
        --sr-blue-pale: #E6F1FB;
    }

    .booking-section {
        /* font-family: 'Inter', sans-serif; */
        position: relative;
        overflow: hidden;
        padding: 30px 0;
        /* background-color: var(--fog-bg); */
        background-image:
            radial-gradient(ellipse 55% 60% at 5% 95%, rgba(133, 183, 235, 0.45) 0%, transparent 60%),
            radial-gradient(ellipse 40% 40% at 60% 100%, rgba(55, 138, 221, 0.10) 0%, transparent 60%);
    }

    /* Lattice texture overlay (Khmer-pattern feel) */
    .lattice-overlay {
        position: absolute;
        inset: 0;
        opacity: 0.06;
        pointer-events: none;
        background-image: url("data:image/svg+xml,%3Csvg width='50' height='50' viewBox='0 0 84 84' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%230C447C' stroke-width='1'%3E%3Cpath d='M42 0 L84 42 L42 84 L0 42 Z'/%3E%3Ccircle cx='42' cy='42' r='18'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* Soft circle accents */
    .fog-circle {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .fog-circle.one {
        width: 320px;
        height: 320px;
        background: var(--fog-deep);
        opacity: 0.18;
        top: -120px;
        left: -100px;
    }

    .fog-circle.two {
        width: 220px;
        height: 220px;
        background: var(--sr-blue-light);
        opacity: 0.10;
        bottom: -80px;
        right: 8%;
    }

    .btn-outline-secondary {
        border: 1px solid #0C447C;
        color: #0C447C;
    }

    .btn-outline-secondary:hover {
        color: #FFF;
        background: #0C447C;
    }

    .dest-body .dest-title {
        font-family: 'Battambang', system-ui;
        font-size: 18px;
        font-weight: 600;
    }

    #toastContainer {
        position: fixed;
        top: 90px;
        right: 20px;
        z-index: 9999;
    }

    .cart-toast {
        background: linear-gradient(135deg, var(--sr-blue-base), var(--sr-blue-mid));
        color: #fff;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 10px;
        box-shadow: 0 8px 24px rgba(12, 68, 124, 0.35);
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 250px;
        opacity: 0;
        transform: translateX(40px);
        animation: toastIn 0.35s ease forwards, toastOut 0.35s ease forwards 2.3s;
    }

    .cart-toast i {
        font-size: 18px;
        background: rgba(255, 255, 255, 0.18);
        padding: 8px;
        border-radius: 50%;
    }

    @keyframes toastIn {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes toastOut {
        to {
            opacity: 0;
            transform: translateX(40px);
        }
    }


    /* Styling to match provided Pagination image design */
    .pagination-custom .page-link {
        background-color: #f4f6f8;
        color: #495057;
        border: 2px solid transparent;
        padding: 10px 16px;
        font-size: 1rem;
        transition: all 0.2s ease-in-out;
    }

    .pagination-custom .page-link:hover {
        background-color: #e9ecef;
        color: #212529;
    }

    .pagination-custom .page-item.active .page-link {
        border-color: #ffc107 !important;
        /* Gold border outline for selected page */
        background-color: #ffffff !important;
        color: #ffc107 !important;
    }

    .pagination-custom .page-item.disabled .page-link {
        pointer-events: none;
        background-color: #f8f9fa;
    }
</style>

<body>

    <?php include 'include/topbar.php' ?>

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb-packages">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h1 class="text-white display-3 mb-3">AngKor Siemreap Menu</h1>
            <p class="text-white mb-3 fs-5">Lorem Ipsum is simply dummy text of the printing and typesetting
                industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                1500s,
            </p>
        </div>
    </div>
    <!-- Header End -->

    <!-- Destination Start -->
    <?php
    // 1. SET CONFIGURATION
    $itemsPerPage = 12; // Show 12 images/items per page

    // 2. GET CURRENT STATE FROM URL (with fallbacks)
    $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($currentPage < 1) $currentPage = 1;

    $activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'tab-1';
    $offset = ($currentPage - 1) * $itemsPerPage;

    // Helper function to render pagination HTML uniformly across tabs
    function renderPagination($totalItems, $itemsPerPage, $currentPage, $tabId)
    {
        $totalPages = ceil($totalItems / $itemsPerPage);
        if ($totalPages <= 1) return ''; // Don't show pagination if it fits on 1 page

        $html = '<div class="d-flex justify-content-center mt-5">';
        $html .= '<nav aria-label="Page navigation">';
        $html .= '<ul class="pagination pagination-custom gap-2 border-0">';

        // Previous Arrow
        $prevPage = max(1, $currentPage - 1);
        $prevDisabled = ($currentPage == 1) ? 'disabled style="opacity: 0.5;"' : '';
        $html .= '<li class="page-item ' . ($currentPage == 1 ? 'disabled' : '') . '">';
        $html .= '<a class="page-link rounded border-0 text-secondary" href="?tab=' . $tabId . '&page=' . $prevPage . '" ' . $prevDisabled . '><i class="fas fa-chevron-left"></i></a>';
        $html .= '</li>';

        // Numbered Pages
        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i == $currentPage) {
                $html .= '<li class="page-item active"><a class="page-link rounded border-warning bg-transparent fw-bold text-warning px-3" href="#">' . $i . '</a></li>';
            } else {
                $html .= '<li class="page-item"><a class="page-link rounded border-0 text-dark bg-light px-3" href="?tab=' . $tabId . '&page=' . $i . '">' . $i . '</a></li>';
            }
        }

        // Next Arrow
        $nextPage = min($totalPages, $currentPage + 1);
        $nextDisabled = ($currentPage == $totalPages) ? 'disabled style="opacity: 0.5;"' : '';
        $html .= '<li class="page-item ' . ($currentPage == $totalPages ? 'disabled' : '') . '">';
        $html .= '<a class="page-link rounded border-0 text-secondary" href="?tab=' . $tabId . '&page=' . $nextPage . '" ' . $nextDisabled . '><i class="fas fa-chevron-right"></i></a>';
        $html .= '</li>';

        $html .= '</ul>';
        $html .= '</nav>';
        $html .= '</div>';

        return $html;
    }
    ?>

    <div class="container-fluid destination py-3">
        <div class="container py-3">
            <div class="mx-auto text-center mb-3" style="max-width: 900px;">
                <h5 class="section-title px-3">Our Menus</h5>
                <h1 class="mb-0">IN ANGKOR SIEM REAP</h1>
            </div>

            <div class="tab-class text-center">
                <ul class="nav nav-pills custom-tabs justify-content-center mb-3">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($activeTab == 'tab-1') ? 'active' : ''; ?>" data-bs-toggle="pill" href="#tab-1">
                            <span>All</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($activeTab == 'tab-2') ? 'active' : ''; ?>" data-bs-toggle="pill" href="#tab-2">
                            <span>Foods</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($activeTab == 'tab-3') ? 'active' : ''; ?>" data-bs-toggle="pill" href="#tab-3">
                            <span>Dessert</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($activeTab == 'tab-4') ? 'active' : ''; ?>" data-bs-toggle="pill" href="#tab-4">
                            <span>Drinks</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">

                    <div id="tab-1" class="tab-pane fade <?php echo ($activeTab == 'tab-1') ? 'show active' : ''; ?> p-2">
                        <div class="destination-grid">
                            <?php
                            // Get Total Count for Pagination
                            $countSql = "SELECT COUNT(*) as total FROM MenuItems WHERE Status='Available'";
                            $totalAll = $myCon->query($countSql)->fetch_assoc()['total'];

                            // Fetch limited row subset
                            $sql = "SELECT * FROM MenuItems WHERE Status='Available' ORDER BY MenuItemID ASC LIMIT $itemsPerPage OFFSET $offset";
                            $qr = $myCon->query($sql);
                            while ($row = $qr->fetch_assoc()) {
                                $imagePath = 'images/trash/' . $row['Image'];
                            ?>
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('<?php echo $imagePath; ?>'); background-size: cover; background-position: center; min-height: 300px;">
                                        <div class="dest-price">$ <?php echo $row['Price']; ?></div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title"><?php echo $row['ItemName']; ?></h4>
                                        <p class="dest-meta font-kantumruy"><?php echo $row['Description']; ?></p>
                                        <div class="text-center mt-3">
                                            <button class="btn btn-primary w-100 add-to-cart" onclick="addToCart('<?php echo addslashes($row['ItemName']); ?>', <?php echo $row['Price']; ?>); return false;">
                                                <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <?php echo renderPagination($totalAll, $itemsPerPage, $currentPage, 'tab-1'); ?>
                    </div>

                    <div id="tab-2" class="tab-pane fade <?php echo ($activeTab == 'tab-2') ? 'show active' : ''; ?> p-2">
                        <div class="destination-grid">
                            <?php
                            $countSql = "SELECT COUNT(*) as total FROM MenuItems WHERE CategoryID = $foodCatID AND Status='Available'";
                            $totalFoods = $myCon->query($countSql)->fetch_assoc()['total'];

                            $sql = "SELECT * FROM MenuItems WHERE CategoryID = $foodCatID AND Status='Available' ORDER BY MenuItemID ASC LIMIT $itemsPerPage OFFSET $offset";
                            $qr = $myCon->query($sql);
                            while ($row = $qr->fetch_assoc()) {
                                $imagePath = 'images/trash/' . $row['Image'];
                            ?>
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('<?php echo $imagePath; ?>'); background-size: cover; background-position: center; min-height: 300px;">
                                        <div class="dest-price">$ <?php echo $row['Price']; ?></div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title"><?php echo $row['ItemName']; ?></h4>
                                        <p class="dest-meta font-kantumruy"><?php echo $row['Description']; ?></p>
                                        <div class="text-center mt-3">
                                            <button class="btn btn-primary w-100 add-to-cart" onclick="addToCart('<?php echo addslashes($row['ItemName']); ?>', <?php echo $row['Price']; ?>); return false;">
                                                <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <?php echo renderPagination($totalFoods, $itemsPerPage, $currentPage, 'tab-2'); ?>
                    </div>

                    <div id="tab-3" class="tab-pane fade <?php echo ($activeTab == 'tab-3') ? 'show active' : ''; ?> p-2">
                        <div class="destination-grid">
                            <?php
                            $countSql = "SELECT COUNT(*) as total FROM MenuItems WHERE CategoryID = $dessertCatID AND Status='Available'";
                            $totalDessert = $myCon->query($countSql)->fetch_assoc()['total'];

                            $sql = "SELECT * FROM MenuItems WHERE CategoryID = $dessertCatID AND Status='Available' ORDER BY MenuItemID ASC LIMIT $itemsPerPage OFFSET $offset";
                            $qr = $myCon->query($sql);
                            while ($row = $qr->fetch_assoc()) {
                                $imagePath = 'images/trash/' . $row['Image'];
                            ?>
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('<?php echo $imagePath; ?>'); background-size: cover; background-position: center; min-height: 300px;">
                                        <div class="dest-price">$ <?php echo $row['Price']; ?></div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title"><?php echo $row['ItemName']; ?></h4>
                                        <p class="dest-meta font-kantumruy"><?php echo $row['Description']; ?></p>
                                        <div class="text-center mt-3">
                                            <button class="btn btn-primary w-100 add-to-cart" onclick="addToCart('<?php echo addslashes($row['ItemName']); ?>', <?php echo $row['Price']; ?>); return false;">
                                                <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <?php echo renderPagination($totalDessert, $itemsPerPage, $currentPage, 'tab-3'); ?>
                    </div>

                    <div id="tab-4" class="tab-pane fade <?php echo ($activeTab == 'tab-4') ? 'show active' : ''; ?> p-2">
                        <div class="destination-grid">
                            <?php
                            $countSql = "SELECT COUNT(*) as total FROM MenuItems WHERE CategoryID = $drinkCatID AND Status='Available'";
                            $totalDrinks = $myCon->query($countSql)->fetch_assoc()['total'];

                            $sql = "SELECT * FROM MenuItems WHERE CategoryID = $drinkCatID AND Status='Available' ORDER BY MenuItemID ASC LIMIT $itemsPerPage OFFSET $offset";
                            $qr = $myCon->query($sql);
                            while ($row = $qr->fetch_assoc()) {
                                $imagePath = 'images/trash/' . $row['Image'];
                            ?>
                                <div class="dest-item">
                                    <div class="dest-img position-relative overflow-hidden rounded" style="background-image: url('<?php echo $imagePath; ?>'); background-size: cover; background-position: center; min-height: 300px;">
                                        <div class="dest-price">$ <?php echo $row['Price']; ?></div>
                                    </div>
                                    <div class="dest-body">
                                        <h4 class="dest-title"><?php echo $row['ItemName']; ?></h4>
                                        <p class="dest-meta font-kantumruy"><?php echo $row['Description']; ?></p>
                                        <div class="text-center mt-3">
                                            <button class="btn btn-primary w-100 add-to-cart" onclick="addToCart('<?php echo addslashes($row['ItemName']); ?>', <?php echo $row['Price']; ?>); return false;">
                                                <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <?php echo renderPagination($totalDrinks, $itemsPerPage, $currentPage, 'tab-4'); ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <?php include 'include/cart_btn.php'; ?>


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
        // Load the cart from localStorage, or initialize an empty array
        let cart = [];
        try {
            cart = JSON.parse(localStorage.getItem('cart')) || [];
        } catch (e) {
            cart = [];
        }

        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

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
            saveCart();
            showCartToast(name);
            updateCartUI();
        }

        function updateCartUI() {
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            const cartTax = document.getElementById('cartTax');
            const grandTotal = document.getElementById('grandTotal');

            let subtotal = 0;

            if (cartItems) {
                cartItems.innerHTML = '';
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
                            <button class="btn btn-sm btn-outline-secondary px-1 py-0" onclick="changeQty(${i}, 1)">+</button>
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
            } else {
                subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
            }

            const tax = subtotal * 0.10;
            if (cartTotal) cartTotal.textContent = subtotal.toFixed(2);
            if (cartTax) cartTax.textContent = tax.toFixed(2);
            if (grandTotal) grandTotal.textContent = (subtotal + tax).toFixed(2);

            const totalQty = cart.reduce((a, i) => a + i.qty, 0);
            document.querySelectorAll('#cartCount').forEach(el => {
                el.textContent = totalQty;
            });
        }

        function changeQty(index, delta) {
            cart[index].qty += delta;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            saveCart();
            updateCartUI();
            updateOrderItemsSummary();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            saveCart();
            updateCartUI();
            updateOrderItemsSummary();
        }

        // Alert add to cart
        function showCartToast(name) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = 'cart-toast';
            toast.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Added to cart</strong><br>
                <small class="product-name">${name}</small>
            </div>`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 2700);
        }

        // Fallback toggle function if it's missing elsewhere in your scripts
        function toggleBookingTable() {
            const orderTypeEl = document.getElementById('orderType');
            const bookingSection = document.getElementById('bookingSection'); // Adjust ID if needed
            if (orderTypeEl && bookingSection) {
                if (orderTypeEl.value === 'Dine In') {
                    bookingSection.classList.remove('d-none');
                } else {
                    bookingSection.classList.add('d-none');
                }
            }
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
                        saveCart();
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

        function updateCustomerSummary() {
            // Use optional chaining or fallbacks to prevent errors if elements don't exist
            const name = document.getElementById('customerName')?.value || '';
            const phone = document.getElementById('phoneNumber')?.value || '';
            const email = document.getElementById('email')?.value || '';
            const orderType = document.getElementById('orderType')?.value || '';
            const customerType = document.getElementById('customerType')?.value || '';

            const tableNumber = document.getElementById('tableNumber')?.value || '';
            const reservationDate = document.getElementById('reservationDate')?.value || '';
            const reservationTime = document.getElementById('reservationTime')?.value || '';
            const tableRequests = document.getElementById('tableRequests')?.value || '';

            // Safely update DOM text
            if (document.getElementById('summaryName')) document.getElementById('summaryName').textContent = name || '-';
            if (document.getElementById('summaryPhone')) document.getElementById('summaryPhone').textContent = phone || '-';
            if (document.getElementById('summaryEmail')) document.getElementById('summaryEmail').textContent = email || '-';
            if (document.getElementById('summaryOrderType')) document.getElementById('summaryOrderType').textContent = orderType || '-';
            if (document.getElementById('summaryCustomerType')) document.getElementById('summaryCustomerType').textContent = customerType || '-';

            if (document.getElementById('summaryTable')) document.getElementById('summaryTable').textContent = tableNumber || '-';
            if (document.getElementById('summaryDate')) document.getElementById('summaryDate').textContent = reservationDate || '-';
            if (document.getElementById('summaryTime')) document.getElementById('summaryTime').textContent = reservationTime || '-';
            if (document.getElementById('summaryRequests')) document.getElementById('summaryRequests').textContent = tableRequests || '-';
        }

        function updateOrderItemsSummary() {
            const summaryOrderItems = document.getElementById('summaryOrderItems');
            if (!summaryOrderItems) return;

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

        // Single DOMContentLoaded handler
        document.addEventListener('DOMContentLoaded', function() {
            // Attach listener safely if elements exist
            if (document.getElementById('customerName')) document.getElementById('customerName').addEventListener('input', updateCustomerSummary);
            if (document.getElementById('phoneNumber')) document.getElementById('phoneNumber').addEventListener('input', updateCustomerSummary);
            if (document.getElementById('email')) document.getElementById('email').addEventListener('input', updateCustomerSummary);
            if (document.getElementById('customerType')) document.getElementById('customerType').addEventListener('change', updateCustomerSummary);

            if (document.getElementById('orderType')) {
                document.getElementById('orderType').addEventListener('change', function() {
                    toggleBookingTable();
                    updateCustomerSummary();
                });
            }

            if (document.getElementById('tableNumber')) document.getElementById('tableNumber').addEventListener('change', updateCustomerSummary);
            if (document.getElementById('reservationDate')) document.getElementById('reservationDate').addEventListener('input', updateCustomerSummary);
            if (document.getElementById('reservationTime')) document.getElementById('reservationTime').addEventListener('input', updateCustomerSummary);
            if (document.getElementById('tableRequests')) document.getElementById('tableRequests').addEventListener('input', updateCustomerSummary);

            // Run setup functions
            toggleBookingTable();
            updateCustomerSummary();
            updateOrderItemsSummary();
            updateCartUI();
        });

        function showPaymentSection() {
            document.getElementById("paymentSection").classList.remove("d-none");
            document.getElementById("paymentSection").scrollIntoView({
                behavior: "smooth"
            });
            document.getElementById("proceedBtn").classList.add("d-none");
            document.getElementById("confirmBtn").classList.remove("d-none");

            let total = document.getElementById("grandTotal").innerText;
            document.getElementById("payTotal").value = total;
        }

        if (document.getElementById('cartModal')) {
            document.getElementById('cartModal').addEventListener('show.bs.modal', function(e) {
                const btn = e.relatedTarget;
                const id = btn?.getAttribute('data-orderid');
                const total = parseFloat(btn?.getAttribute('data-total'));
                if (!isNaN(total)) {
                    document.getElementById('payOrderID').value = id;
                    document.getElementById('payTotal').value = total;
                    document.getElementById('summaryTotal').textContent = '$' + total.toFixed(2);
                    document.getElementById('qrAmountDisplay').textContent = '$' + total.toFixed(2);
                    document.getElementById('bankAmtDisplay').textContent = '$' + total.toFixed(2);
                }
            });
        }

        function switchPayTab(method, el) {
            document.querySelectorAll('.pay-panel').forEach(p => p.classList.add('d-none'));
            document.querySelectorAll('.pay-tab-btn').forEach(b => b.classList.remove('active', 'btn-primary'));
            document.getElementById('panel-' + method).classList.remove('d-none');
            if (el) el.classList.add('active');
            document.getElementById('payMethodInput').value = method;
        }

        function calcChange() {
            const total = parseFloat(document.getElementById('payTotal').value) || 0;
            const recv = parseFloat(document.getElementById('cashReceived').value) || 0;
            const ch = recv - total;
            const el = document.getElementById('changeAmt');
            el.textContent = '$' + Math.max(ch, 0).toFixed(2);
            document.getElementById('payAmountInput').value = recv;
        }

        function copyText(id, btn) {
            navigator.clipboard.writeText(document.getElementById(id).value)
                .then(() => {
                    btn.textContent = 'Copied!';
                    setTimeout(() => {
                        btn.textContent = 'Copy';
                    }, 1500);
                });
        }

        function fmtCard() {
            let v = document.getElementById('cardNum').value.replace(/\D/g, '').substring(0, 16);
            document.getElementById('cardNum').value = v.replace(/(.{4})/g, '$1 ').trim();
        }
    </script>
</body>

</html>