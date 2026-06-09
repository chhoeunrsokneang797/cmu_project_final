<?php include 'include/cn.php';
if(isset($_POST['btnSaveFood'])){
    $name = $_POST['ItemName'];
    $price = $_POST['Price'];
    $discount = $_POST['Discount'];
    $stock = $_POST['StockQty'];
    $prep = $_POST['PrepTime'];
    $category = $_POST['CategoryID'];
    $status = $_POST['Status'];
    $desc = $_POST['Description'];

    $image = "";
    if(!empty($_FILES['ImageURL']['name'])){
        $image = "uploads/" . time() . "_" . $_FILES['ImageURL']['name'];
        move_uploaded_file($_FILES['ImageURL']['tmp_name'], $image);
    }

    $sql = "INSERT INTO MenuItems
    (ItemName, Description, Price, Discount, ImageURL, StockQty, PrepTime, CategoryID, Status)
    VALUES
    ('$name','$desc','$price','$discount','$image','$stock','$prep','$category','$status')";

    mysqli_query($myCon, $sql);

    echo "<script>
        alert('Product Added Successfully');
        window.location='product.php';
    </script>";
}

/* GET PRODUCT LIST */
$sql = "SELECT 
            m.MenuItemID,
            m.ItemName,
            m.Price,
            m.StockQty,
            m.ImageURL,
            m.Status,
            c.CategoryName
        FROM MenuItems m
        LEFT JOIN Categories c
            ON m.CategoryID = c.CategoryID
        ORDER BY m.MenuItemID DESC";

$result = mysqli_query($myCon, $sql);

if(!$result){
    die("SQL Error: " . mysqli_error($myCon));
}

/* DELETE PRODUCT */
if(isset($_GET['delete_id'])){
    $id = (int)$_GET['delete_id'];

    mysqli_query($myCon, "DELETE FROM MenuItems WHERE MenuItemID=$id");

    echo "<script>
        alert('Deleted Successfully');
        window.location='product.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Admin</title>
    <link rel="icon" type="image/png" href="../img/logo-ang.png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <link
        href="https://fonts.googleapis.com/css2?family=Bayon&family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap"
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
            បញ្ជីផលិតផល
        </div>

        <!-- Add Button -->
        <div class="d-flex justify-content-end mb-4">
            <button class="font-bayon create-btn" data-bs-toggle="modal" data-bs-target="#foodModal">
                បង្កើតផលិតផលថ្មី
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

                    <i class="fas fa-search"
                        style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#888;"></i>

                    <input type="text" id="searchInput" class="form-control" placeholder="Search Name..."
                        style="padding-left:35px;">
                </div>

            </div>

            <div class="custom-table-scroll">

                <table class="table align-middle">

                    <thead class="font-bayon">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody class="font-kantumruy">

                        <?php if(mysqli_num_rows($result) > 0){ ?>

                        <?php while($row = mysqli_fetch_assoc($result)){ ?>

                        <tr>

                            <td><?= $row['MenuItemID']; ?></td>

                            <td>
                                <?php if(!empty($row['ImageURL'])){ ?>
                                    <img src="<?= $row['ImageURL']; ?>"
                                        width="60"
                                        height="60"
                                        style="object-fit:cover;border-radius:8px;">
                                <?php }else{ ?>
                                    <span class="text-muted">No Image</span>
                                <?php } ?>
                            </td>

                            <td><?= $row['ItemName']; ?></td>

                            <td><?= $row['CategoryName']; ?></td>

                            <td>$<?= number_format($row['Price'],2); ?></td>

                            <td><?= $row['StockQty']; ?></td>

                            <td>
                                <?php if($row['Status'] == 'Available'){ ?>
                                    <span class="badge bg-success">
                                        Available
                                    </span>
                                <?php }else{ ?>
                                    <span class="badge bg-danger">
                                        Unavailable
                                    </span>
                                <?php } ?>
                            </td>

                            <td>

                                <a href="editproduct.php?id=<?= $row['MenuItemID']; ?>"
                                class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="product.php?delete_id=<?= $row['MenuItemID']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this product?')">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </td>

                        </tr>

                        <?php } ?>

                    <?php }else{ ?>

                        <tr>
                            <td colspan="8" class="text-center text-danger">
                                No Products Found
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
    <form method="POST" enctype="multipart/form-data" class="modal fade" id="foodModal">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5>Add Product</h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3 font-kantumruy">

                        <div class="col-md-6">
                            <label>Product Name</label>
                            <input type="text" name="ItemName" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label>Category</label>
                            <select name="CategoryID" class="form-select">

                                <?php
                                    $cat = mysqli_query($myCon,"SELECT * FROM Categories");
                                    while($c = mysqli_fetch_assoc($cat)){
                                        echo "<option value='{$c['CategoryID']}'>{$c['CategoryName']}</option>";
                                    }
                                    ?>

                            </select>
                        </div>

                        <div class="col-12">
                            <label>Description</label>
                            <textarea name="Description" class="form-control"></textarea>
                        </div>

                        <div class="col-md-4">
                            <label>Price</label>
                            <input type="number" name="Price" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Discount</label>
                            <input type="number" name="Discount" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Stock</label>
                            <input type="number" name="StockQty" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label>Prep Time</label>
                            <input type="number" name="PrepTime" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label>Status</label>
                            <select name="Status" class="form-select">
                                <option>Available</option>
                                <option>Unavailable</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label>Image</label>
                            <input type="file" name="ImageURL" class="form-control">
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                    <button class="btn btn-primary" name="btnSaveFood">Save</button>
                </div>

            </div>

        </div>

    </form>

    </div> <!-- end content -->
    </div> <!-- end main -->
</body>

</html>