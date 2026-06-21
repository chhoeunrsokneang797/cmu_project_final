<?php
include 'include/cn.php';

if (isset($_POST['btnSaveEmployee'])) {
    $userID = $_SESSION['user_id'] ?? 0;
    $employeeID = isset($_POST['EmployeeID']) ? (int)$_POST['EmployeeID'] : 0;
    $fullName = mysqli_real_escape_string($myCon, $_POST['FullName']);
    $gender = mysqli_real_escape_string($myCon, $_POST['Gender']);
    $phone = mysqli_real_escape_string($myCon, $_POST['Phone']);
    $email = mysqli_real_escape_string($myCon, $_POST['Email']);
    $address = mysqli_real_escape_string($myCon, $_POST['Address']);
    $username = mysqli_real_escape_string($myCon, $_POST['Username']);
    $salary = !empty($_POST['Salary']) ? (float)$_POST['Salary'] : 0;
    $roleID = !empty($_POST['RoleID']) ? (int)$_POST['RoleID'] : 'NULL';
    $hireDate = mysqli_real_escape_string($myCon, $_POST['HireDate']);
    $status = mysqli_real_escape_string($myCon, $_POST['Status']);

    // Check duplicate username (Exclude current user if updating)
    $checkUserSql = "SELECT EmployeeID FROM Employees WHERE Username='$username'";
    if ($employeeID > 0) {
        $checkUserSql .= " AND EmployeeID != $employeeID";
    }
    $checkUser = mysqli_query($myCon, $checkUserSql);

    if (mysqli_num_rows($checkUser) > 0) {
        echo "<script>alert('Username already exists!'); window.location='employee.php';</script>";
        exit();
    }

    // Handle Upload Image
    $photoPath = "";
    if ($employeeID > 0) {
        // Retain existing image if no new image is provided
        $imgQuery = mysqli_query($myCon, "SELECT Photo FROM Employees WHERE EmployeeID = $employeeID");
        if ($imgRow = mysqli_fetch_assoc($imgQuery)) {
            $photoPath = $imgRow['Photo'];
        }
    }

    if (isset($_FILES['Photo']) && $_FILES['Photo']['error'] == 0) {
        $uploadDir = __DIR__ . "/uploads/employees/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $photoName = time() . "_" . basename($_FILES['Photo']['name']);
        $tmpName = $_FILES['Photo']['tmp_name'];

        if (move_uploaded_file($tmpName, $uploadDir . $photoName)) {
            $photoPath = "uploads/employees/" . $photoName;
        } else {
            die("Image Upload Failed");
        }
    }

    if ($employeeID > 0) {
        // UPDATE Existing Employee
        $sql = "UPDATE Employees SET 
                    FullName = '$fullName', Gender = '$gender', Phone = '$phone', 
                    Email = '$email', Address = '$address', Username = '$username', ";

        // Only update password if a new one is provided
        if (!empty($_POST['Password'])) {
            $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
            $sql .= "PasswordHash = '$password', ";
        }

        $sql .= "Photo = '$photoPath', Salary = $salary, RoleID = $roleID, 
                 HireDate = '$hireDate', Status = '$status' 
                 WHERE EmployeeID = $employeeID";

        $success_message = "Employee Updated Successfully!";
    } else {
        // INSERT New Employee
        $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO Employees (FullName, Gender, Phone, Email, Address, Username, PasswordHash, Photo, Salary, RoleID, HireDate, Status)
                VALUES ('$fullName', '$gender', '$phone', '$email', '$address', '$username', '$password', '$photoPath', $salary, $roleID, '$hireDate', '$status')";
        $success_message = "Employee Added Successfully!";
    }

    if (mysqli_query($myCon, $sql)) {
        echo "<script>alert('$success_message');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_real_escape_string($myCon, mysqli_error($myCon)) . "');</script>";
    }
}

// Delete Logic
if (isset($_GET['delete_id'])) {
    $delID = (int)$_GET['delete_id'];
    $sqlDelete = "DELETE FROM Employees WHERE EmployeeID = $delID";

    if ($myCon->query($sqlDelete) === TRUE) {
        $success_message = "Employee Deleted Successfully!";
    } else {
        $error_message = "Employee Deleted Failed!";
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Bayon&family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="employee.css">
</head>
<style>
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
<body>

    <?php include 'include/adminsbd.php'; ?>
    <?php include 'include/adminhd.php'; ?>

    <div class="container py-3">
        <div class="page-title font-bayon">បញ្ជីឈ្មោះរបស់បុគ្គលិក</div>

        <div class="d-flex justify-content-end mb-4">
            <button class="font-bayon create-btn" onclick="clearModal()" data-bs-toggle="modal" data-bs-target="#tableModal">
                បង្កើតបុគ្គលិកថ្មី
            </button>
        </div>

        <div class="card-custom">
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
                        $sql = "SELECT e.*, r.RoleName FROM Employees e LEFT JOIN Roles r ON e.RoleID = r.RoleID ORDER BY e.EmployeeID ASC";
                        $result = mysqli_query($myCon, $sql);
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr class="employee-row">
                                <td><?= $i++; ?></td>
                                <td>
                                    <img src="<?= $row['Photo']; ?>" class="rounded-circle" width="45" height="45" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/45';">
                                </td>
                                <td class="emp-name"><?= $row['FullName']; ?></td>
                                <td><?= $row['Gender']; ?></td>
                                <td><?= $row['Phone']; ?></td>
                                <td><?= $row['Email']; ?></td>
                                <td><?= $row['Username']; ?></td>
                                <td>$<?= number_format($row['Salary'], 2); ?></td>
                                <td><?= $row['RoleName']; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['HireDate'])); ?></td>
                                <td>
                                    <span class="badge <?= ($row['Status'] == 'Active') ? 'bg-success' : 'bg-danger'; ?>">
                                        <?= $row['Status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn text-white btn-warning btn-sm me-2 btn-edit"
                                        data-id="<?= $row['EmployeeID'] ?>"
                                        data-fullname="<?= htmlspecialchars($row['FullName']) ?>"
                                        data-gender="<?= $row['Gender'] ?>"
                                        data-phone="<?= htmlspecialchars($row['Phone']) ?>"
                                        data-email="<?= htmlspecialchars($row['Email']) ?>"
                                        data-address="<?= htmlspecialchars($row['Address']) ?>"
                                        data-username="<?= htmlspecialchars($row['Username']) ?>"
                                        data-salary="<?= $row['Salary'] ?>"
                                        data-roleid="<?= $row['RoleID'] ?>"
                                        data-hiredate="<?= $row['HireDate'] ?>"
                                        data-status="<?= $row['Status'] ?>"
                                        data-bs-toggle="modal" data-bs-target="#tableModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="employee.php?delete_id=<?= $row['EmployeeID'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete?')">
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

    <form action="" method="POST" enctype="multipart/form-data" class="modal fade" id="tableModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold font-bayon" id="modalTitle">បង្កើតបុគ្គលិកថ្មី</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="EmployeeID" id="emp_id" value="">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-bayon">ឈ្មោះបុគ្គលិក</label>
                            <input type="text" class="form-control font-kantumruy" id="emp_name" name="FullName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">ភេទ</label>
                            <select class="form-select font-kantumruy" id="emp_gender" name="Gender">
                                <option value="" selected disabled>ជ្រើសរើសភេទ</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">លេខទូរស័ព្ទ</label>
                            <input type="text" class="form-control font-kantumruy" id="emp_phone" name="Phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">អ៊ីមែល</label>
                            <input type="email" class="form-control font-kantumruy" id="emp_email" name="Email">
                        </div>
                        <div class="col-12">
                            <label class="form-label font-bayon">អាសយដ្ឋាន</label>
                            <textarea class="form-control font-kantumruy" rows="2" id="emp_address" name="Address"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">ឈ្មោះគណនី</label>
                            <input type="text" class="form-control font-kantumruy" id="emp_username" name="Username" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">លេខសម្ងាត់</label>
                            <input type="password" class="form-control font-kantumruy" id="emp_password" name="Password" placeholder="Leave blank to keep current">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">ប្រាក់ខែ</label>
                            <input type="number" step="0.01" class="form-control font-kantumruy" id="emp_salary" name="Salary">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">តួនាទី</label>
                            <select class="form-select font-kantumruy" id="emp_role" name="RoleID">
                                <option value="" selected disabled>ជ្រើសរើសតួនាទី</option>
                                <?php
                                $roleSql = "SELECT * FROM roles";
                                $roleResult = mysqli_query($myCon, $roleSql);
                                while ($roleRow = mysqli_fetch_assoc($roleResult)) {
                                    echo "<option value='" . $roleRow['RoleID'] . "'>" . $roleRow['RoleName'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">ថ្ងៃចូលធ្វើការ</label>
                            <input type="date" class="form-control font-kantumruy" id="emp_hiredate" name="HireDate">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-bayon">ស្ថានភាព</label>
                            <select class="form-select font-kantumruy" id="emp_status" name="Status">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-bayon">រូបភាព</label>
                            <input type="file" class="form-control font-kantumruy" name="Photo">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-back font-bayon" data-bs-dismiss="modal">Back</button>
                    <button type="submit" class="btn-save font-bayon" name="btnSaveEmployee">Save</button>
                </div>
            </div>
        </div>
    </form>

    

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // 1. POPULATE EDIT DATA INTO MODAL
        $('.btn-edit').on('click', function() {
            $('#modalTitle').text('កែប្រែព័ត៌មានបុគ្គលិក');

            $('#emp_id').val($(this).data('id'));
            $('#emp_name').val($(this).data('fullname'));
            $('#emp_gender').val($(this).data('gender'));
            $('#emp_phone').val($(this).data('phone'));
            $('#emp_email').val($(this).data('email'));
            $('#emp_address').val($(this).data('address'));
            $('#emp_username').val($(this).data('username'));
            $('#emp_salary').val($(this).data('salary'));
            $('#emp_role').val($(this).data('roleid'));
            $('#emp_hiredate').val($(this).data('hiredate'));
            $('#emp_status').val($(this).data('status'));

            $('#emp_password').removeAttr('required');
        });

        // 2. CLEAR MODAL ON "CREATE NEW"
        function clearModal() {
            $('#modalTitle').text('បង្កើតបុគ្គលិកថ្មី');
            $('#emp_id').val('');
            $('#tableModal')[0].reset();
            $('#emp_password').attr('required', 'required');
        }

        // 3. OPTIMIZED REAL-TIME SEARCH (By Employee Name Only)
        $('#searchInput').on('keyup', function() {
            let value = $(this).val().toLowerCase().trim();
            $(".custom-table-scroll table tbody tr").each(function() {
                let nameText = $(this).find('.emp-name').text().toLowerCase();
                if (nameText.indexOf(value) > -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Automatic Toast dismissals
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