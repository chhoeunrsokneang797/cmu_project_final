<?php include 'include/cn.php';

if(isset($_POST['btnSavetable'])){

    $tableName = $_POST['TableName'];
    $capacity  = $_POST['Capacity'];
    $location  = $_POST['Location'];
    $status    = $_POST['Status'];

    // Insert into RestaurantTables
    $sql = "INSERT INTO RestaurantTables 
            (TableName, Capacity, Location, Status)
            VALUES 
            ('$tableName', '$capacity', '$location', '$status')";

    if(mysqli_query($myCon, $sql)){
        echo "<script>
                alert('Table Added Successfully');
                window.location='tblbooking.php';
              </script>";
    } else {
        echo mysqli_error($myCon);
    }

    $sqlDelete = "DELETE FROM `employees` WHERE `EmployeeID`=$delID";
    if(mysqli_query($myCon, $sqlDelete)){
        echo "
        <script>
            alert('Employee Deleted Successfully');
            window.location='employee.php';
        </script>
        ";
        exit();
    }
    else{
        echo mysqli_error($myCon);
    }

}

if(isset($_GET['delete_id'])){

    $delID = (int)$_GET['delete_id'];

    $sqlDelete = "DELETE FROM Employees WHERE EmployeeID = $delID";

    if($myCon->query($sqlDelete) === TRUE){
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
    <title>Final - Project</title>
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
            white-space: nowrap;   /* keep headers on one line */
        }

        .table tbody td {
            text-align: center;
            vertical-align: middle;
            padding: 10px 8px;
            font-size: 12px;
            white-space: nowrap;   /* NO wrapping — let table scroll instead */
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
            overflow-x: auto;      /* scroll left-right */
            overflow-y: auto;      /* scroll up-down */
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            background: #fff;
        }

        .custom-table-scroll table {
            width: max-content;    /* ✅ table grows as wide as content needs */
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
            បញ្ជីអតិថិជន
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
                            <th>ឈ្មោះអតិថិជន</th>
                            <th>លេខទូរស័ព្ទ</th>
                            <th>អ៊ីមែល</th>
                            <th>អាសយដ្ឋាន</th>
                            <th>ប្រភេទអតិថិជន</th>
                            <th>ពិន្ទុ</th>
                            <th>ថ្ងៃចុះឈ្មោះ</th>
                            <th>អនុកម្ម</th>
                        </tr>
                    </thead>

                    <tbody class="font-kantumruy">

                        <?php 
                            $sql = "SELECT * FROM RestaurantTables ORDER BY TableID DESC";

                            $result = mysqli_query($myCon, $sql);

                            while($row = mysqli_fetch_assoc($result)){
                        ?>
                        <tr>
                            <td><?= $row['TableID']; ?></td>
                            <td><?= $row['TableName']; ?></td>
                            <td><?= $row['Capacity']; ?></td>
                            <td><?= $row['Location']; ?></td>
                            <td>
                                <?php if($row['Status']=='Available'){ ?>
                                    <span class="badge bg-success">Available</span>
                                <?php } elseif($row['Status']=='Reserved'){ ?>
                                    <span class="badge bg-warning">Reserved</span>
                                <?php } elseif($row['Status']=='Occupied'){ ?>
                                    <span class="badge bg-danger">Occupied</span>
                                <?php } elseif($row['Status']=='Not Available'){ ?>
                                    <span class="badge bg-dark">Not Available</span>
                                <?php } else { ?>
                                    <span class="badge bg-secondary">Cleaning</span>
                                <?php } ?>
                            </td>
                            <!-- ACTION BUTTONS -->
                            <td>
                                <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal"
                                    data-bs-target="#tableModal">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <!-- <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button> -->
                                <a href=""
                                    class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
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

        </div> <!-- end content -->
    </div> <!-- end main -->
</body>
</html>