<?php include 'include/cn.php';

if (isset($_POST['btnSaveEmployee'])) {
    $userID = $_SESSION['user_id'];
    $fullName = $_POST['FullName'];
    $gender = $_POST['Gender'];
    $phone = $_POST['Phone'];
    $email = $_POST['Email'];
    $address = $_POST['Address'];
    $username = $_POST['Username'];
    $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $salary = $_POST['Salary'];
    $roleID = $_POST['RoleID'];
    $hireDate = $_POST['HireDate'];
    $status = $_POST['Status'];

    // Check duplicate username
    $username = mysqli_real_escape_string($myCon, $username);

    $checkUser = mysqli_query(
        $myCon,
        "SELECT EmployeeID FROM Employees WHERE Username='$username'"
    );
    if (mysqli_num_rows($checkUser) > 0) {
        echo "
        <script>
            alert('Username already exists!');
            window.location='employee.php';
        </script>
        ";
        exit();
    }

    // Upload Image
    $photoPath = "";

    if (isset($_FILES['Photo']) && $_FILES['Photo']['error'] == 0) {

        $uploadDir = __DIR__ . "/uploads/employees/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $photoName = time() . "_" . basename($_FILES['Photo']['name']);

        $tmpName = $_FILES['Photo']['tmp_name'];

        // Path save to database
        $photoPath = "uploads/employees/" . $photoName;

        // Upload file
        if (!move_uploaded_file($tmpName, $uploadDir . $photoName)) {
            die("Image Upload Failed");
        }
    }

    // Insert Data
    $sql = " INSERT INTO Employees
        (
            FullName,
            Gender,
            Phone,
            Email,
            Address,
            Username,
            PasswordHash,
            Photo,
            Salary,
            RoleID,
            HireDate,
            Status
        )

        VALUES
        (
            '$fullName',
            '$gender',
            '$phone',
            '$email',
            '$address',
            '$username',
            '$password',
            '$photoPath',
            '$salary',
            '$roleID',
            '$hireDate',
            '$status'
        )
    ";

    $result = mysqli_query($myCon, $sql);
    if ($result) {

        echo "
            <script>
                alert('Employee Added Successfully');
                window.location='employee.php';
            </script>
        ";
    } else {

        echo mysqli_error($myCon);
    }
}

if (isset($_GET['delete_id'])) {
    $delID = (int)$_GET['delete_id'];
    $sqlDelete = "DELETE FROM Employees WHERE EmployeeID = $delID";

    if ($myCon->query($sqlDelete) === TRUE) {
        echo "<script>
                alert('Employee Deleted Successfully');
                window.location='employee.php';
              </script>";
    } else {
        echo "<script>
                alert('Delete Failed');
                window.location='employee.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Admin</title>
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
    </style>
</head>

<body>

    <?php include 'include/adminsbd.php'; ?>
    <?php include 'include/adminhd.php'; ?>

    <!-- My PAGE CONTENT -->
    <div class="container py-3">

        <!-- Title -->
        <div class="page-title font-bayon">
            បញ្ជីឈ្មោះរបស់បុគ្គលិក
        </div>

        <!-- Add Button -->
        <div class="d-flex justify-content-end mb-4">
            <button class="font-bayon create-btn" data-bs-toggle="modal" data-bs-target="#tableModal">
                បង្កើតបុគ្គលិកថ្មី
            </button>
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

            <div class="custom-table-scroll">

                <table class="table align-middle">

                    <thead class="font-bayon">
                        <tr>
                            <th>លេខសម្គាល់</th>
                            <th>រូបភាព</th>
                            <th>ឈ្មោះបុគ្គលិក</th>
                            <th>ភេទ</th>
                            <th>លេខទូរស័ព្ទ</th>
                            <th>អ៊ីមែល</th>
                            <th>ឈ្មោះគណនី</th>
                            <th>ប្រាក់ខែ</th>
                            <th>តួនាទី</th>
                            <th>ថ្ងៃចូលធ្វើការ</th>
                            <th>ស្ថានភាព</th>
                            <th>អនុកម្ម</th>
                        </tr>
                    </thead>

                    <tbody class="font-kantumruy">

                        <?php
                        $sql = "SELECT e.*, r.RoleName 
                                    FROM Employees e
                                    LEFT JOIN Roles r ON e.RoleID = r.RoleID
                                    ORDER BY e.EmployeeID ASC";

                        $result = mysqli_query($myCon, $sql);
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?= $i; $i++; ?></td>

                                <td>
                                    <img src="<?= $row['Photo']; ?>" class="rounded-circle" width="45"
                                        height="45" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/45';">
                                </td>

                                <td><?= $row['FullName']; ?></td>
                                <td><?= $row['Gender']; ?></td>
                                <td><?= $row['Phone']; ?></td>
                                <td><?= $row['Email']; ?></td>
                                <td><?= $row['Username']; ?></td>
                                <td>$<?= number_format($row['Salary'], 2); ?></td>
                                <td><?= $row['RoleName']; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['HireDate'])); ?></td>

                                <td>
                                    <?php if ($row['Status'] == 'Active') { ?>
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    <?php } else { ?>

                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>

                                    <?php } ?>
                                </td>

                                <td>
                                    <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal"
                                        data-bs-target="#tableModal">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <!-- <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button> -->
                                    <a href="employee.php?delete_id=<?= $row['EmployeeID'] ?>"
                                        class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Modal -->
    <form action="" method="POST" enctype="multipart/form-data" class="modal fade" id="tableModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered modal-md">

            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">

                    <h5 class="modal-title fw-bold font-bayon">
                        បង្កើតបុគ្គលិកថ្មី
                    </h5>

                    <button class="btn-close btn-close-white" data-bs-dismiss="modal">
                    </button>

                </div>

                <!-- Modal Body -->
                <div class="modal-body">

                    <div class="row g-3">

                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                ឈ្មោះបុគ្គលិក
                            </label>

                            <input type="text" class="form-control font-kantumruy" placeholder="Full Name"
                                name="FullName" required>
                        </div>

                        <!-- Gender -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                ភេទ
                            </label>

                            <select class="form-select font-kantumruy" name="Gender">
                                <option selected disabled>
                                    ជ្រើសរើសភេទ
                                </option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                លេខទូរស័ព្ទ
                            </label>

                            <input type="text" class="form-control font-kantumruy" placeholder="Phone Number"
                                name="Phone">
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                អ៊ីមែល
                            </label>

                            <input type="email" class="form-control font-kantumruy" placeholder="Email" name="Email">
                        </div>

                        <!-- Address -->
                        <div class="col-12">
                            <label class="form-label font-bayon">
                                អាសយដ្ឋាន
                            </label>

                            <textarea class="form-control font-kantumruy" rows="2" placeholder="Address"
                                name="Address"></textarea>
                        </div>

                        <!-- Username -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                ឈ្មោះគណនី
                            </label>

                            <input type="text" class="form-control font-kantumruy" placeholder="Username"
                                name="Username" required>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                លេខសម្ងាត់
                            </label>

                            <input type="password" class="form-control font-kantumruy" placeholder="Password"
                                name="Password" required>
                        </div>

                        <!-- Salary -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                ប្រាក់ខែ
                            </label>

                            <input type="number" class="form-control font-kantumruy" placeholder="Salary" name="Salary">
                        </div>

                        <!-- Role -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                តួនាទី
                            </label>
                            <select class="form-select font-kantumruy" name="RoleID">
                                <option selected disabled>
                                    ជ្រើសរើសតួនាទី
                                </option>
                                <?php
                                $sql = "SELECT * FROM roles";
                                $result = mysqli_query($myCon, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                                    <option value="<?= $row['RoleID']; ?>">
                                        <?= $row['RoleName']; ?>
                                    </option>

                                <?php } ?>
                            </select>

                        </div>

                        <!-- Hire Date -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                ថ្ងៃចូលធ្វើការ
                            </label>

                            <input type="date" class="form-control font-kantumruy" name="HireDate">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label class="form-label font-bayon">
                                ស្ថានភាព
                            </label>

                            <select class="form-select font-kantumruy" name="Status">
                                <option>Active</option>
                                <option>Inactive</option>
                            </select>
                        </div>

                        <!-- Photo -->
                        <div class="col-12">
                            <label class="form-label font-bayon">
                                រូបភាព
                            </label>

                            <input type="file" class="form-control font-kantumruy" name="Photo">
                        </div>

                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">

                    <button class="btn-back font-bayon" data-bs-dismiss="modal">

                        Back
                    </button>

                    <button class="btn-save font-bayon" type="submit" name="btnSaveEmployee">

                        Save
                    </button>

                </div>

            </div>

        </div>

    </form>


    </div> <!-- end content -->
    </div> <!-- end main -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>


    <!-- Template Javascript -->
    <script>
        // Search-Name
        $('#searchInput').on('keyup', function() {

            let value = $(this).val().toLowerCase().trim();

            $(".custom-table-scroll table tbody tr").each(function() {

                let rowText = $(this).text().toLowerCase();

                if (rowText.indexOf(value) > -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }

            });

        });
    </script>

</body>

</html>