<?php include 'include/cn.php';

$catResult = $myCon->query("SELECT CategoryID FROM Categories WHERE CategoryName = 'Food'");
if ($catResult && $catResult->num_rows > 0) {
    $catRow = $catResult->fetch_assoc();
    $foodCatID = $catRow['CategoryID'];
} else {
    $foodCatID = "No Food"; 
}

if (isset($_POST['btnAddFood'])) {
    $ItemName = $_POST['ItemName'];
    $CategoryID = $foodCatID;
    $Price = $_POST['Price'];
    $StockQty = $_POST['StockQty'];
    $Status = $_POST['Status'];
    $Image = $_FILES['Image']['name'];
    $ImageTmp = $_FILES['Image']['tmp_name'];
    $newImgName = date("Y_m_d_H_i_s") . '_' . rand(10, 100) . '_' . $Image;
    if (!empty($Image)) {
        $sqlInsert = "INSERT INTO MenuItems (ItemName, CategoryID, Price, StockQty, Status, Image) VALUES ('$ItemName','$CategoryID', '$Price', '$StockQty', '$Status', '$newImgName')";
        move_uploaded_file($ImageTmp, '../user/images/trash/' . $newImgName);
    } else {
        $sqlInsert = "INSERT INTO MenuItems (ItemName, CategoryID, Price, StockQty, Status, Image) VALUES ('$ItemName', '$CategoryID', '$Price', '$StockQty', '$Status', 'blank.png')";
    }

    if ($myCon->query($sqlInsert) === TRUE) {
        $success_message = "Add Food Success!";
    } else {
        $error_message = "Error! Cannot insert data.";
    }
}

// Update food
if (isset($_REQUEST['foodID'])) {
    $foodID = (int)$_REQUEST['foodID'];

    if (isset($_POST['btnUpdate'])) {
        $ItemName = $_POST['ItemName'];
        $CategoryID = $_POST['CategoryID'];
        $Price = $_POST['Price'];
        $StockQty = $_POST['StockQty'];
        $Status = $_POST['Status'];
        $Image = $_FILES['Image']['name'];
        $ImageTmp = $_FILES['Image']['tmp_name'];
        $newImgName = date("Y_m_d_H_i_s") . '_' . rand(10, 100) . '_' . $Image;
        if (!empty($Image)) {
            $getImage = $myCon->query("SELECT * FROM MenuItems WHERE MenuItemID=$foodID")->fetch_assoc();
            if ($getImage['Image'] != 'blank.png') {
                unlink("../user/images/trash/" . $getImage['Image']);
            }
            move_uploaded_file($ImageTmp, '../user/images/trash/' . $newImgName);

            $sqlUpdate = "UPDATE MenuItems SET ItemName='$ItemName', CategoryID='$CategoryID' Price='$Price', StockQty='$StockQty', Status='$Status', Image='$newImgName',updated_at='" . date("Y-m-d H:i:s") . "' WHERE MenuItemID=$foodID";
        } else {
            $sqlUpdate = "UPDATE MenuItems SET ItemName='$ItemName',CategoryID='$CategoryID',Price='$Price',StockQty='$StockQty',Status='$Status', updated_at='" . date("Y-m-d H:i:s") . "' WHERE MenuItemID=$foodID";
        }

        if ($myCon->query($sqlUpdate) === TRUE) {
            $success_message = "Update Food Success!";
        } else {
            $error_message = "Error! Cannot update data.";
        }
    }
    $frm = $myCon->query("SELECT * FROM MenuItems WHERE MenuItemID=$foodID")->fetch_assoc();
    // var_dump($frm);
} else {
    $frm = ["ItemName" => "", "CategoryID" => "", "Price" => "", "StockQty" => "",  "Status" => "", "Image" => "blank.png"];
}

if (isset($_REQUEST['delID'])) {
    $delID = (int)$_REQUEST['delID'];
    $getImage = $myCon->query("SELECT Image FROM MenuItems WHERE MenuItemID=$delID")->fetch_assoc();
    if ($getImage['Image'] != 'blank.png') {
        unlink("../user/images/trash/" . $getImage['Image']);
    }
    $sqlDelete = "DELETE FROM MenuItems WHERE MenuItemID=$delID";
    if ($myCon->query($sqlDelete) === TRUE) {
        $success_message = "Delete Food Success!";
    } else {
        $error_message = "Error! Cannot delete data.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Admin</title>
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
</head>

<body>
    <?php include 'include/adminsbd.php'; ?>
    <?php include 'include/adminhd.php'; ?>

    <div class="container py-3">
        <!-- Title -->
        <div class="page-title font-bayon">
            បញ្ជីអាហារ
        </div>

        <!-- Add Button -->
        <div class="d-flex justify-content-end mb-4">
            <button class="font-bayon create-btn" data-bs-toggle="modal" data-bs-target="#foodModal">
                បង្កើតអាហារ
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
                            <th>No</th>
                            <th>Image</th>
                            <th>Food Name</th>
                            <th>Category ID</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM MenuItems WHERE CategoryID = $foodCatID ORDER BY MenuItemID ASC";
                        $qr = $myCon->query($sql);
                        $i = 1;
                        while ($row = $qr->fetch_assoc()) {
                            $rowCategory = $myCon->query("SELECT * FROM Categories WHERE CategoryID=".$row['CategoryID']."")->fetch_assoc();

                            $badgeClass = ($row["Status"] == "Available") ? "bg-success" : "bg-danger";
                            $statusText = ($row["Status"] == "Available") ? "Available" : "Unavailable";

                            $encodedName = htmlspecialchars($row['ItemName'], ENT_QUOTES);
                            $encodedStatus = htmlspecialchars($row['Status'], ENT_QUOTES);
                            $encodedImage = htmlspecialchars($row['Image'], ENT_QUOTES);

                            echo '
                            <tr>
                                <td>' . $i . '</td>
                                <td>
                                    <img src="../user/images/trash/' . $row['Image'] . '" width="60" height="60" style="object-fit:cover;border-radius:8px;"/>
                                </td>
                                <td>' . $row['ItemName'] . '</td>
                                <td>' . $rowCategory['CategoryName'] . '</td>                    
                                <td>' . $row['Price'] . '</td>
                                <td>' . $row['StockQty'] . '</td>                        
                                <td>
                                    <span class="badge ' . $badgeClass . '">
                                        ' . $statusText . '
                                    </span>
                                </td>
                                <td>
                                    <a href="food.php?foodID=' . $row['MenuItemID'] . '" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editFoodModal">                                
                                        <i class="fas fa-edit text-white"></i>
                                    </a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm(\'Delete ' . $row['ItemName'] . '?\');">
                                        <input type="hidden" name="delID" value="' . $row['MenuItemID'] . '">
                                        <button type="submit" name="btnDelete" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>    
                            ';
                            $i++;
                        }
                        ?>


                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ✅ Success Alert -->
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

    <!-- ✅ Error Alert -->
    <?php if (isset($error_message)): ?>
        <div class="position-fixed top-0 end-0 p-4" style="z-index: 9999;">
            <div class="alert alert-danger shadow-lg rounded-4 border-0 smooth-alert" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-circle fa-2x text-danger me-3 flex-shrink-0"></i>
                    <div>
                        <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($error_message); ?></h6>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Modal Add food -->
    <form method="POST" enctype="multipart/form-data"
        class="modal fade" id="foodModal">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="font-bayon">Create Item</h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Item Name</label>
                        <input type="text" name="ItemName" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Categories</label>
                        <select name="CategoryID" class="form-select" id="CategoryID">
                            <?php
                            $sql = "SELECT * FROM Categories ORDER BY CategoryID ASC";
                            $qr = $myCon->query($sql);
                            while ($rowCategory = $qr->fetch_assoc()) {
                                if ($rowCategory['CategoryID'] == $frm['CategoryID']) $sel = 'selected';
                                else $sel = '';
                                echo '<option value="' . $rowCategory['CategoryID'] . '" ' . $sel . '> ' . $rowCategory['CategoryName'] . ' </option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Item Price</label>
                        <input type="number" name="Price" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Item Stock</label>
                        <input type="number" name="StockQty" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="Status" class="form-select" id="Status">
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="">Image</label>
                        <input type="file" class="form-control font-kantumruy" name="Image" accept="image/*">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                    <button class="btn btn-primary" name="btnAddFood">Save</button>
                </div>

            </div>

        </div>

    </form><!-- end of container -->

    <!-- ✅ Modal Edit Food (Show when foodID exists) -->
    <form method="POST" enctype="multipart/form-data" class="modal fade" id="editFoodModal">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="font-bayon">Edit Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="foodID" id="editFoodID">
                    <div class="mb-3">
                        <label>Item Name</label>
                        <input type="text" name="ItemName" id="editItemName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Item Price</label>
                        <input type="number" name="Price" id="editPrice" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Item Stock</label>
                        <input type="number" name="StockQty" id="editStockQty" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="Status" id="editStatus" class="form-select">
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" class="form-control" name="Image" accept="image/*">
                        <div class="mt-2">
                            <img src="" id="editImagePreview" width="80" height="80" style="object-fit:cover;border-radius:8px; display:none;">
                            <span id="editImageLabel" class="text-muted small" style="display:none;">Current Image</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-warning text-white" name="btnUpdate">Update</button>
                </div>
            </div>
        </div>
    </form>

    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
    <script src="node_modules/jquery/dist/jquery.min.js"></script>
    <script>
        // ✅ Fill Edit Form with data from button click
        function fillEditForm(id, name, price, stock, status, image) {
            document.getElementById('editFoodID').value = id;
            document.getElementById('editItemName').value = name;
            document.getElementById('editPrice').value = price;
            document.getElementById('editStockQty').value = stock;
            document.getElementById('editStatus').value = status;

            // Show current image preview
            if (image && image !== 'blank.png') {
                document.getElementById('editImagePreview').src = '../user/images/trash/' + image;
                document.getElementById('editImagePreview').style.display = 'inline-block';
                document.getElementById('editImageLabel').style.display = 'inline-block';
            } else {
                document.getElementById('editImagePreview').style.display = 'none';
                document.getElementById('editImageLabel').style.display = 'none';
            }
        }

        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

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