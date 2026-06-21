<?php include 'include/cn.php';

if (isset($_POST['btnSavetable'])) {
    $tableName = $_POST['TableName'];
    $capacity  = $_POST['Capacity'];
    $location  = $_POST['Location'];
    $status    = $_POST['Status'];

    // Insert into RestaurantTables
    $sql = "INSERT INTO RestaurantTables 
            (TableName, Capacity, Location, Status)
            VALUES 
            ('$tableName', '$capacity', '$location', '$status')";

    if (mysqli_query($myCon, $sql)) {
        $success_message = "Added Table Success!";
    } else {
        $error_message = "Error! Cannot insert data: " . $myCon->error;
    }
}

if (isset($_REQUEST['delID'])) {
    $delID = $_REQUEST['delID'];

    $sqlDelete = "DELETE FROM RestaurantTables WHERE TableID=$delID";
    if ($myCon->query($sqlDelete) === TRUE) {
        $success_message = "Deleted Table Success!";
    } else {
        $error_message = "Error! Cannot insert data: " . $myCon->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Booking Admin</title>
    <link rel="icon" type="image/png" href="../img/logo-ang.png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Bayon&family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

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
        .toast-wrap {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .cool-alert {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 320px;
            max-width: 380px;
            padding: 16px 16px 16px 18px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.14), 0 2px 6px rgba(0, 0, 0, 0.06);
            border-left: 5px solid transparent;
            position: relative;
            overflow: hidden;
            transform: translateX(140%);
            opacity: 0;
            animation: slideIn .5s cubic-bezier(.34, 1.56, .64, 1) forwards;
        }

        .cool-alert.success {
            border-left-color: #16a34a;
        }

        .cool-alert.error {
            border-left-color: #dc2626;
        }

        .cool-alert .icon-badge {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .cool-alert.success .icon-badge {
            background: linear-gradient(135deg, #34d399, #16a34a);
        }

        .cool-alert.error .icon-badge {
            background: linear-gradient(135deg, #f87171, #dc2626);
        }

        .cool-alert .msg {
            flex: 1;
            font-weight: 600;
            font-size: 14.5px;
            color: #1f2937;
            line-height: 1.3;
        }

        .cool-alert .close-btn {
            background: none;
            border: none;
            color: #9ca3af;
            font-size: 14px;
            cursor: pointer;
            padding: 4px 6px;
            line-height: 1;
            transition: color .2s, transform .2s;
        }

        .cool-alert .close-btn:hover {
            color: #374151;
            transform: scale(1.15);
        }

        .cool-alert .progress-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 100%;
            background: rgba(0, 0, 0, 0.06);
        }

        .cool-alert .progress-bar::after {
            content: '';
            display: block;
            height: 100%;
            width: 100%;
            transform-origin: left;
            animation: shrink 1.5s linear forwards;
        }

        .cool-alert.success .progress-bar::after {
            background: linear-gradient(90deg, #34d399, #16a34a);
        }

        .cool-alert.error .progress-bar::after {
            background: linear-gradient(90deg, #f87171, #dc2626);
        }

        .cool-alert.hide {
            animation: slideOut .2s ease forwards;
        }

        @keyframes slideIn {
            from {
                transform: translateX(140%);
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
                transform: translateX(140%);
                opacity: 0;
            }
        }

        @keyframes shrink {
            from {
                transform: scaleX(1);
            }

            to {
                transform: scaleX(0);
            }
        }
    </style>
</head>

<body>

    <?php include 'include/adminsbd.php'; ?>
    <?php include 'include/adminhd.php'; ?>

    <!-- My PAGE CONTENT -->
    <div class="container py-3">

        <!-- Title -->
        <div class="page-title font-bayon">
            បញ្ជីតុក្នុងហាង
        </div>

        <!-- Add Button -->
        <div class="d-flex justify-content-end mb-4">
            <button class="font-bayon create-btn" data-bs-toggle="modal" data-bs-target="#tableModal">
                បង្កើតតុថ្មី
            </button>
        </div>

        <!-- Table Card -->
        <div class="card-custom">

            <!-- Top Controls -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4 mb-4">

                <div class="d-flex align-items-center gap-2">

                    <select class="form-select form-select-md" style="width: 90px;">
                        <option>5</option>
                        <option>10</option>
                        <option>25</option>
                        <option>100</option>
                    </select>
                    <span class="text-secondary">
                        Entries Per Page :
                    </span>
                </div>

                <div style="max-width:260px; position: relative;">

                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#888;"></i>

                    <input type="text" id="searchInput" class="form-control" placeholder="Search Name..." style="padding-left:35px;">
                </div>

            </div>

            <div class="custom-table-scroll">

                <table class="table align-middle">

                    <thead class="font-bayon">
                        <tr>
                            <th>លេខសម្គាល់</th>
                            <th>ឈ្មោះតុ</th>
                            <th>ចំនួនកៅអី</th>
                            <th>ទីតាំង</th>
                            <th>ស្ថានភាព</th>
                            <th>អនុកម្ម</th>
                        </tr>
                    </thead>

                    <tbody class="font-kantumruy">

                        <?php
                        $sql = "SELECT * FROM RestaurantTables ORDER BY TableID ASC";

                        $result = mysqli_query($myCon, $sql);
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?= $i; $i++; ?></td>
                                <td><?= $row['TableName']; ?></td>
                                <td><?= $row['Capacity']; ?></td>
                                <td><?= $row['Location']; ?></td>
                                <td>
                                    <?php if ($row['Status'] == 'Available') { ?>
                                        <span class="badge bg-success">Available</span>
                                    <?php } elseif ($row['Status'] == 'Reserved') { ?>
                                        <span class="badge bg-warning">Reserved</span>
                                    <?php } elseif ($row['Status'] == 'Occupied') { ?>
                                        <span class="badge bg-danger">Occupied</span>
                                    <?php } elseif ($row['Status'] == 'Not Available') { ?>
                                        <span class="badge bg-dark">Not Available</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary">Cleaning</span>
                                    <?php } ?>
                                </td>
                                <!-- ACTION BUTTONS -->
                                <?php
                                echo '
                                    <td>                                        
                                        <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal"
                                            data-bs-target="#tableModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        <a href="tblbooking.php?delID='.$row['TableID'].'"
                                            class="btn btn-danger btn-sm" onclick="return confirm("Are you sure to delete?")">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                ';
                                ?>                                
                            </tr>
                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <div class="text-secondary small mt-3">
                Showing 1 to 2 of 2 entries
            </div>

        </div>

    </div>

    <div class="toast-wrap">
        <?php if (isset($success_message)): ?>
            <div class="cool-alert success smooth-alert" role="alert">
                <div class="icon-badge"><i class="fas fa-check"></i></div>
                <div class="msg"><?php echo htmlspecialchars($success_message); ?></div>
                <button type="button" class="close-btn" onclick="this.closest('.cool-alert').remove()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="progress-bar"></div>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="cool-alert error smooth-alert" role="alert">
                <div class="icon-badge"><i class="fas fa-exclamation"></i></div>
                <div class="msg"><?php echo htmlspecialchars($error_message); ?></div>
                <button type="button" class="close-btn" onclick="this.closest('.cool-alert').remove()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="progress-bar"></div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal -->
    <form action="" method="POST" class="modal fade" id="tableModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered modal-md">

            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">

                    <h5 class="modal-title fw-bold font-bayon">
                        បង្កើតតុថ្មី
                    </h5>

                    <button class="btn-close btn-close-white" data-bs-dismiss="modal">
                    </button>

                </div>

                <!-- Modal Body -->
                <div class="modal-body">

                    <div class="row g-3">

                        <!-- Table Name -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                ឈ្មោះតុ
                            </label>

                            <input type="text" name="TableName" class="form-control" placeholder="Table Name" required>
                        </div>

                        <!-- Capacity -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">ចំនួនកៅអី</label>
                            <input type="number" name="Capacity" class="form-control" placeholder="Capacity" required>
                        </div>

                        <!-- Location -->
                        <div class="col-md-6">
                            <!-- <label class="form-label font-bayon">ទីតាំង</label>
                            <input type="text" name="Location" class="form-control" placeholder="Location"> -->
                            <label class="form-label font-bayon">ទីតាំង</label>
                            <select class="form-select font-kantumruy" name="Location">
                                <option selected disabled>
                                    ប្រភេទទីតាំង
                                </option>
                                <option>ក្រៅវ</option>
                                <option>ក្នុង</option>
                                <option>VIP</option>
                            </select>
                        </div>

                        <!-- status -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">ស្ថានភាព</label>
                            <select class="form-select font-kantumruy" name="Status">
                                <option selected disabled>
                                    Status
                                </option>
                                <option>Not Available</option>
                                <option>Available</option>
                                <option>Reserved</option>
                                <option>Occupied</option>
                                <option>Cleaning</option>
                            </select>
                        </div>

                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">

                    <button class="btn-back font-bayon" data-bs-dismiss="modal">
                        Back
                    </button>

                    <button class="btn-save font-bayon" type="submit" name="btnSavetable">

                        Save
                    </button>

                </div>

            </div>

        </div>

    </form>

    <!-- Delete Order Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="deleteModalLabel">❌ Reject Order</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="order_id" id="reject_order_id">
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

    </div> <!-- end content -->
    </div> <!-- end main -->

    <script>
        setTimeout(() => {
            document.querySelectorAll('.smooth-alert').forEach((alert, index) => {
                setTimeout(() => {
                    alert.classList.add('hide');
                    setTimeout(() => alert.remove(), 400);
                }, index * 150);
            });
        }, 1500);
    </script>
</body>

</html>