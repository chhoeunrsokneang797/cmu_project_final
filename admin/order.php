<?php include 'include/cn.php';

if (isset($_POST['accept_order'])) {
    $success_message = "Accept Success!";
}


if (isset($_POST['reject_order'])) {
    $reject_success_message = "Reject Success!";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Admin</title>
    <link rel="icon" type="image/png" href="../img/logo-ang.png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://fonts.googleapis.com/css2?family=Bayon&family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>

<style>
    body {
        background: #f5f7fb;
        font-family: 'Segoe UI', sans-serif;
    }

    .page-title {
        background: #fff;
        border-radius: 16px;
        padding: 14px 20px;
        text-align: center;
        font-size: 30px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }

    .card-custom {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .table thead {
        background: #f1f5f9;
    }

    .table thead th {
        text-align: center;
        color: #6b7280;
        padding: 12px 10px;
        font-size: 13px;
        white-space: nowrap;
        /* keep headers on one line */
    }

    .table tbody td {
        text-align: center;
        vertical-align: middle;
        padding: 10px 8px;
        font-size: 12px;
        white-space: nowrap;
        /* NO wrapping — let table scroll instead */
    }

    .table tbody tr:hover {
        background: #f9fafb;
        transition: .3s;
    }

    .create-btn {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 16px;
        transition: .3s;
    }

    .create-btn:hover {
        background: #1d4ed8;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
        overflow: hidden;
    }

    .modal-header {
        background: #1565ED;
        color: #fff;
    }

    .btn-save {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
    }

    .btn-back {
        background: #6b7280;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
    }

    .btn-update {
        background: #f59e0b;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
    }

    .font-bayon {
        font-family: 'Bayon', sans-serif;
    }

    .font-kantumruy {
        font-family: 'Kantumruy Pro', sans-serif;
    }

    /* ✅ THIS IS THE KEY FIX */
    .custom-table-scroll {
        width: 100%;
        max-height: 400px;
        overflow-x: auto;
        /* scroll left-right */
        overflow-y: auto;
        /* scroll up-down */
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        background: #fff;
    }

    .custom-table-scroll table {
        width: max-content;
        /* ✅ table grows as wide as content needs */
        min-width: 100%;
        margin: 0;
    }

    .custom-table-scroll thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #f8fafc;
    }

    /* SCROLLBAR */
    .custom-table-scroll::-webkit-scrollbar {
        height: 6px;
        width: 6px;
    }

    .custom-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .custom-table-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    @media(max-width:768px) {

        .page-title {
            font-size: 22px;
        }

        .card-custom {
            padding: 18px;
        }

        /* .table {
                    min-width: 700px;
                } */
        .custom-table-scroll {
            max-height: 350px;
        }

        .custom-table-scroll table {
            min-width: 900px;
        }

    }

    /* ===== ADDED: Status Badge Styles ===== */
    .badge-pending {
        background: #f59e0b;
        color: #fff;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
    }

    .badge-accepted {
        background: #10b981;
        color: #fff;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
    }

    .badge-rejected {
        background: #ef4444;
        color: #fff;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
    }

    /* ===== ADDED: Action Buttons ===== */
    .btn-accept {
        background: #10b981;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
    }

    .btn-reject {
        background: #ef4444;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
    }

    .action-buttons {
        display: flex;
        gap: 5px;
        justify-content: center;
    }

    /* Smooth Alert Animation */
    .smooth-alert {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 280px;
        animation: slideIn 0.4s ease-out forwards;
    }

    .smooth-alert.fade-in {
        animation: slideIn 0.4s ease-out forwards, slideOut 0.4s ease-in 1s forwards;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    .cart-alert {
        padding: 16px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
</style>

<body>
    <?php include 'include/adminsbd.php'; ?>
    <?php include 'include/adminhd.php'; ?>

    <!-- My PAGE CONTENT -->
    <div class="container py-3">

        <!-- Title -->
        <div class="page-title font-bayon">
            បញ្ជីកម្មង់
        </div>

        <!-- Table Card -->
        <div class="card-custom">

            <!-- Top Controls -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4 mb-4">
                <div style="max-width:260px; position: relative;">

                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#888;"></i>

                    <input type="text" id="searchInput" class="form-control" placeholder="Search Name..." style="padding-left:35px;">
                </div>

            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert-container position-fixed top-0 end-0 p-4" style="z-index: 9999;">
                    <div class="alert alert-success shadow-lg rounded-4 border-0 smooth-alert fade-in" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fa-2x text-success me-3 flex-shrink-0"></i>
                            <div>
                                <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($success_message); ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($reject_success_message)): ?>
                <div class="alert-container position-fixed top-0 end-0 p-4" style="z-index: 9999;">
                    <div class="alert alert-success shadow-lg rounded-4 border-0 smooth-alert fade-in" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fa-2x text-success me-3 flex-shrink-0"></i>
                            <div>
                                <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($reject_success_message); ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="custom-table-scroll">

                <table class="table align-middle">
                    <thead class="font-bayon">
                        <tr>
                            <th>លេខសម្គាល់</th>
                            <th>ឈ្មោះអតិថិជន</th>
                            <th>លេខទូរស័ព្ទ</th>
                            <th>ថ្ងៃកក់</th>
                            <th>ម៉ោង</th>
                            <th>ចំនួនមនុស្ស</th>
                            <th>ប្រភេទតុ</th>
                            <th>សារ</th>
                            <th>ស្ថានភាព</th>
                            <th>ផ្សេងៗ</th>
                        </tr>
                    </thead>

                    <tbody class="font-kantumruy">

                        <?php
                        // Only show orders from last 24 hours
                        $sql = "SELECT * FROM orders WHERE OrderDate >= DATE_SUB(NOW(), INTERVAL 24 HOUR) ORDER BY OrderID ASC";

                        $result = mysqli_query($myCon, $sql);
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?= $i;
                                    $i++; ?></td>
                                <td><?= $row['customer_name']; ?></td>
                                <td><?= $row['customer_phone']; ?></td>
                                <td><?= $row['date']; ?></td>
                                <td><?= $row['time']; ?></td>
                                <td><?= $row['persons']; ?></td>
                                <td><?= $row['tableType']; ?></td>
                                <td><?= $row['message']; ?></td>
                                <!-- STATUS  -->
                                <td>
                                    <?php
                                    $status = $row['OrderStatus'];
                                    if ($status == 'Pending' || $status == '') {
                                        echo '<span class="badge-pending">Pending</span>';
                                    } elseif ($status == 'Accept') {
                                        echo '<span class="badge-accepted">Accept</span>';
                                    } elseif ($status == 'Reject') {
                                        echo '<span class="badge-rejected">Reject</span>';
                                    }
                                    ?>
                                </td>

                                <!-- ACTION BUTTONS -->
                                <td>
                                    <?php if ($row['OrderStatus'] == 'Pending' || $row['OrderStatus'] == '') { ?>
                                        <div class="action-buttons">
                                            <button class="btn-accept btn-success btn-sm" data-bs-toggle='modal' data-bs-target='#acceptModal' onclick="openAcceptModal(<?= $row['OrderID'] ?>, 'Accept')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn-reject btn-danger btn-sm" data-bs-toggle='modal' data-bs-target='#rejectModal' onclick="openRejectModal(<?= $row['OrderID'] ?>, 'Reject')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    <?php } else { ?>
                                        <span style="color: #9ca3af;">-</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Accept Order Modal -->
    <div class="modal fade" id="acceptModal" tabindex="-1" aria-labelledby="acceptModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="acceptModalLabel">✅ Accept Order</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="order_id" id="accept_order_id">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Do you want to accept this order?</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="accept_order" class="btn btn-success" onclick="return confirmAccept()">
                            <i class="fas fa-times me-1"></i>Confirm Accept
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Order Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="rejectModalLabel">❌ Reject Order</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="order_id" id="reject_order_id">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Reject Reason:</label>
                            <textarea class="form-control" name="reject_message" id="reject_message" rows="4"
                                placeholder="e.g., Out of stock, Wrong address, Payment issue... (optional)"></textarea>
                            <div class="form-text">Leave empty to reject without reason.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="reject_order" class="btn btn-danger" onclick="return confirmReject()">
                            <i class="fas fa-times me-1"></i>Confirm Reject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="assets/dist/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var currentOrderId = null;
        var acceptModal = null;
        var rejectModal = null;

        document.addEventListener('DOMContentLoaded', function() {
            acceptModal = new bootstrap.Modal(document.getElementById('acceptModal'));
            rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
        });

        // Accept Modal
        function openAcceptModal(orderId) {
            currentOrderId = orderId;
        }

        function confirmAccept() {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'update_order_status.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    acceptModal.hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Order accepted successfully!',
                        timer: 1500,
                        showConfirmButton: false,
                        position: 'top-end',
                        toast: true
                    });
                    setTimeout(function() {
                        location.reload();
                    }, 1500);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong!',
                        position: 'top-end',
                        toast: true
                    });
                }
            };

            xhr.send('orderId=' + currentOrderId + '&status=Accept');
        }


        // Reject Modal
        function openRejectModal(orderId, status) {
            currentOrderId = orderId;
            document.getElementById('rejectModal').classList.add('show');
            document.getElementById('reject_message').value = '';
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.remove('show');
            currentOrderId = null;
        }

        function confirmReject() {
            var message = document.getElementById('reject_message').value;

            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'update_order_status.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    closeRejectModal();
                    Swal.fire({
                        icon: 'error',
                        title: 'Rejected!',
                        text: 'Order rejected!',
                        timer: 1500,
                        showConfirmButton: false,
                        position: 'top-end',
                        toast: true
                    });
                    setTimeout(function() {
                        location.reload();
                    }, 1500);


                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong!',
                        position: 'top-end',
                        toast: true
                    });
                }
            };

            xhr.send('orderId=' + currentOrderId + '&status=Reject&reject_message=' + encodeURIComponent(message));
        }

        // Auto-archive orders older than 24 hours when page loads
        window.onload = function() {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '../admin/get_data/auto_archive_24h.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.send('action=auto_archive');
        };

        // Smooth slide out
        setTimeout(() => {
            document.querySelectorAll('.smooth-alert').forEach((alert, index) => {
                setTimeout(() => {
                    alert.style.animation = 'slideOutRight 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards';
                    setTimeout(() => alert.remove(), 500);
                }, index * 200);
            });
        }, 3500);

        function slideOutRight(el) {
            el.style.transform = 'translateX(100%)';
            el.style.opacity = '0';
        }
    </script>
</body>

</html>








 