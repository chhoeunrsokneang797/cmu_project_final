<?php include 'include/cn.php';

if (isset($_POST['btnSavecate'])) {

    $name = $_POST['CategoryName'];
    $status = $_POST['Status'];


    // Insert into RestaurantTables
    $sql = "INSERT INTO Categories (CategoryName, Status)
            VALUES ('$name', '$status')";

    mysqli_query($myCon, $sql);

    echo "<script>
        alert('Category Added Successfully');
        window.location='categories.php';
    </script>";
}

/* DELETE CATEGORY */
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];

    mysqli_query($myCon, "DELETE FROM Categories WHERE CategoryID=$id");

    echo "<script>
        alert('Deleted Successfully');
        window.location='categories.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Admin</title>
    <link rel="icon" type="image/png" href="../img/logo-ang.png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Bayon&family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="categories.css">
</head>

<body>
    <?php include 'include/adminsbd.php'; ?>
    <?php include 'include/adminhd.php'; ?>

    <!-- My PAGE CONTENT -->
    <div class="container py-3">

        <!-- Title -->
        <div class="page-title font-bayon">
            បញ្ជីប្រភេទទំនិញ
        </div>

        <!-- Add Button -->
        <div class="d-flex justify-content-end mb-4">
            <button class="font-bayon create-btn" data-bs-toggle="modal" data-bs-target="#categoryModal">
                បង្កើតប្រភេទទំនិញ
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
                            <th>ឈ្មោះប្រភេទទំនិញ</th>
                            <th>ស្ថានភាព</th>
                            <th>អនុកម្ម</th>
                        </tr>
                    </thead>

                    <tbody class="font-kantumruy">

                        <?php
                        $sql = "SELECT * FROM Categories ORDER BY CategoryID ASC";
                        $result = mysqli_query($myCon, $sql);
                        $i = 1;

                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?= $i;
                                    $i++; ?></td>
                                <td><?= $row['CategoryName']; ?></td>
                                <td>
                                    <?php if ($row['Status'] == 'Active') { ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary">Inactive</span>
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
                                    <a href="categories.php?delete_id=<?= $row['CategoryID'] ?>"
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

    <!-- Modal -->
    <form method="POST" enctype="multipart/form-data"
        class="modal fade" id="categoryModal">

        <div class="modal-dialog modal-md">

            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="font-bayon">Create Category</h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Category Name</label>
                        <input type="text" name="CategoryName" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="Status" class="form-select">
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                    <button class="btn btn-primary" name="btnSavecate">Save</button>
                </div>

            </div>

        </div>

    </form>

    </div> <!-- end content -->
    </div> <!-- end main -->
</body>

</html>