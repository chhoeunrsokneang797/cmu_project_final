<?php include 'include/cn.php';

$catResult = $myCon->query("SELECT CategoryID FROM Categories WHERE CategoryName = 'Drink'");
if ($catResult && $catResult->num_rows > 0) {
    $catRow = $catResult->fetch_assoc();
    $drinkCatID = (int)$catRow['CategoryID'];
} else {
    $drinkCatID = 0;
}

// Add drink
if (isset($_POST['btnAddDrink'])) {
    $ItemName = $myCon->real_escape_string($_POST['ItemName']);
    $CategoryID = $drinkCatID;
    $Price = $myCon->real_escape_string($_POST['Price']);
    $StockQty = $myCon->real_escape_string($_POST['StockQty']);
    $Status = $myCon->real_escape_string($_POST['Status']);
    $Image = $_FILES['Image']['name'];
    $ImageTmp = $_FILES['Image']['tmp_name'];
    $newImgName = date("Y_m_d_H_i_s") . '_' . rand(10, 100) . '_' . $Image;

    if (!empty($Image)) {
        $sqlInsert = "INSERT INTO MenuItems (ItemName, CategoryID, Price, StockQty, Status, Image) VALUES ('$ItemName','$CategoryID', '$Price', '$StockQty', '$Status', '$newImgName')";
        move_uploaded_file($ImageTmp, '../images/trash/' . $newImgName);
    } else {
        $sqlInsert = "INSERT INTO MenuItems (ItemName, CategoryID, Price, StockQty, Status, Image) VALUES ('$ItemName', '$CategoryID', '$Price', '$StockQty', '$Status', 'blank.png')";
    }

    if ($myCon->query($sqlInsert) === TRUE) {
        $success_message = "Add Drink Success!";
    } else {
        $error_message = "Error! Cannot insert data: " . $myCon->error;
    }
}

// Update drink via POST to prevent data sync mismatch
if (isset($_POST['btnUpdate']) && isset($_POST['drinkID'])) {
    $drinkID = (int)$_POST['drinkID'];
    $ItemName = $myCon->real_escape_string($_POST['ItemName']);
    $CategoryID = (int)$_POST['CategoryID'];
    $Price = $myCon->real_escape_string($_POST['Price']);
    $StockQty = $myCon->real_escape_string($_POST['StockQty']);
    $Status = $myCon->real_escape_string($_POST['Status']);
    $Image = $_FILES['Image']['name'];
    $ImageTmp = $_FILES['Image']['tmp_name'];
    $newImgName = date("Y_m_d_H_i_s") . '_' . rand(10, 100) . '_' . $Image;

    if (!empty($Image)) {
        $getImage = $myCon->query("SELECT Image FROM MenuItems WHERE MenuItemID=$drinkID")->fetch_assoc();
        if ($getImage && $getImage['Image'] != 'blank.png') {
            @unlink("../images/trash/" . $getImage['Image']);
        }
        move_uploaded_file($ImageTmp, '../images/trash/' . $newImgName);

        $sqlUpdate = "UPDATE MenuItems SET ItemName='$ItemName', CategoryID='$CategoryID', Price='$Price', StockQty='$StockQty', Status='$Status', Image='$newImgName', updated_at='" . date("Y-m-d H:i:s") . "' WHERE MenuItemID=$drinkID";
    } else {
        $sqlUpdate = "UPDATE MenuItems SET ItemName='$ItemName', CategoryID='$CategoryID', Price='$Price', StockQty='$StockQty', Status='$Status', updated_at='" . date("Y-m-d H:i:s") . "' WHERE MenuItemID=$drinkID";
    }

    if ($myCon->query($sqlUpdate) === TRUE) {
        $success_message = "Update Drink Success!";
    } else {
        $error_message = "Error! Cannot update data: " . $myCon->error;
    }
}

// Delete drink
if (isset($_POST['btnDelete']) && isset($_POST['delID'])) {
    $delID = (int)$_POST['delID'];
    $getImage = $myCon->query("SELECT Image FROM MenuItems WHERE MenuItemID=$delID")->fetch_assoc();
    if ($getImage && $getImage['Image'] != 'blank.png') {
        @unlink("../images/trash/" . $getImage['Image']);
    }
    $sqlDelete = "DELETE FROM MenuItems WHERE MenuItemID=$delID";
    if ($myCon->query($sqlDelete) === TRUE) {
        $success_message = "Delete Drink Success!";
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
    <title>Drinks Admin</title>
    <link rel="icon" type="image/png" href="../img/logo-ang.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Bayon&family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="drink.css">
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
        <div class="page-title font-bayon">បញ្ជីDrink</div>

        <div class="d-flex justify-content-end mb-4">
            <button class="font-bayon create-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#drinkModal">បង្កើតអាហារ</button>
        </div>

        <div class="card-custom shadow-sm p-4 bg-white rounded-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4 mb-4">
                <div style="max-width:260px; position: relative;">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#888;"></i>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search Name..." style="padding-left:35px;">
                </div>
            </div>

            <div class="custom-table-scroll">
                <table class="table align-middle" id="drinkTable">
                    <thead class="font-bayon">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Drink Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="font-kantumruy">
                        <?php
                        $limit = 3;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        if ($page < 1) $page = 1;
                        $offset = ($page - 1) * $limit;

                        $totalQuery = $myCon->query("SELECT COUNT(*) AS total FROM MenuItems WHERE CategoryID = $drinkCatID");
                        $totalRow = $totalQuery->fetch_assoc();
                        $totalItems = $totalRow['total'];
                        $totalPages = ceil($totalItems / $limit);

                        $sql = "SELECT * FROM MenuItems WHERE CategoryID = $drinkCatID ORDER BY MenuItemID ASC LIMIT $limit OFFSET $offset";
                        $qr = $myCon->query($sql);
                        $i = 1;

                        if ($qr && $qr->num_rows > 0) {
                            while ($row = $qr->fetch_assoc()) {
                                $catIdQuery = (int)$row['CategoryID'];
                                $rowCategory = $myCon->query("SELECT CategoryName FROM Categories WHERE CategoryID=$catIdQuery")->fetch_assoc();
                                $categoryName = $rowCategory ? $rowCategory['CategoryName'] : 'Unassigned';

                                $badgeClass = ($row["Status"] == "Available") ? "bg-success" : "bg-danger";

                                $escapedName = addslashes(htmlspecialchars($row['ItemName'], ENT_QUOTES, 'UTF-8'));
                                $escapedStatus = addslashes(htmlspecialchars($row['Status'], ENT_QUOTES, 'UTF-8'));
                                $escapedImage = addslashes(htmlspecialchars($row['Image'], ENT_QUOTES, 'UTF-8'));
                        ?>
                                <tr>
                                    <td><?php echo $i++ ?></td>
                                    <td>
                                        <img src="../images/trash/<?php echo htmlspecialchars($row['Image'], ENT_QUOTES, 'UTF-8'); ?>" width="60" height="60" style="object-fit:cover;border-radius:8px;" alt="Drink Image" />
                                    </td>
                                    <td class="drink-name"><?php echo htmlspecialchars($row['ItemName'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['Price'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['StockQty'], ENT_QUOTES, 'UTF-8'); ?> pcs </td>
                                    <td>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo htmlspecialchars($row['Status'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button"
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editDessertModal"
                                            onclick="fillEditForm(<?php echo (int)$row['MenuItemID']; ?>, '<?php echo $escapedName; ?>', '<?php echo $catIdQuery; ?>', '<?php echo (float)$row['Price']; ?>', '<?php echo (int)$row['StockQty']; ?>', '<?php echo $escapedStatus; ?>', '<?php echo $escapedImage; ?>')">
                                            <i class="fas fa-edit text-white"></i>
                                        </button>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete <?php echo $escapedName; ?>?');">
                                            <input type="hidden" name="delID" value="<?php echo (int)$row['MenuItemID']; ?>">
                                            <button type="submit" name="btnDelete" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo '<tr id="noRecordsRow"><td colspan="8" class="text-center py-3 text-muted">No items found on this page.</td></tr>';
                        }
                        ?>
                        <tr id="jsNoMatchRow" style="display: none;">
                            <td colspan="8" class="text-center py-3 text-muted">No records match your search.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="d-flex justify-content-center mt-4" id="paginationWrapper">
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-md align-items-center gap-1">
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-3 border-0 text-secondary bg-light" href="<?php echo ($page <= 1) ? '#' : '?page=' . ($page - 1); ?>">
                                    <i class="fas fa-chevron-left small"></i>
                                </a>
                            </li>

                            <?php
                            $startPage = max(1, $page - 2);
                            $endPage = min($totalPages, $page + 2);

                            if ($startPage > 1) {
                                echo '<li class="page-item"><a class="page-link rounded-3 border-0 text-dark bg-light" href="?page=1">1</a></li>';
                                if ($startPage > 2) echo '<li class="page-item disabled"><span class="page-link border-0 bg-transparent text-muted">...</span></li>';
                            }

                            for ($p = $startPage; $p <= $endPage; $p++):
                                $activeClass = ($p == $page) ? 'border border-warning bg-white text-warning fw-bold' : 'border-0 bg-light text-dark';
                            ?>
                                <link rel="stylesheet" href="">
                                <li class="page-item">
                                    <a class="page-link rounded-3 <?php echo $activeClass; ?>" href="?page=<?php echo $p; ?>">
                                        <?php echo $p; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php
                            if ($endPage < $totalPages) {
                                if ($endPage < $totalPages - 1) {
                                    echo '<li class="page-item disabled"><span class="page-link border-0 bg-transparent text-muted">...</span></li>';
                                }
                                echo '<li class="page-item"><a class="page-link rounded-3 border-0 text-dark bg-light" href="?page=' . $totalPages . '">' . $totalPages . '</a></li>';
                            }
                            ?>

                            <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-3 border-0 text-secondary bg-light" href="<?php echo ($page >= $totalPages) ? '#' : '?page=' . ($page + 1); ?>">
                                    <i class="fas fa-chevron-right small"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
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

    <form method="POST" enctype="multipart/form-data" class="modal fade" id="drinkModal">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="font-bayon mb-0">Create Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="ItemName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categories</label>
                        <select name="CategoryID" class="form-select">
                            <?php
                            $sql = "SELECT * FROM Categories ORDER BY CategoryID ASC";
                            $qr = $myCon->query($sql);
                            while ($rowCategory = $qr->fetch_assoc()) {
                                echo '<option value="' . $rowCategory['CategoryID'] . '"> ' . htmlspecialchars($rowCategory['CategoryName']) . ' </option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Item Price</label>
                        <input type="number" step="0.01" name="Price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Item Stock</label>
                        <input type="number" name="StockQty" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="Status" class="form-select">
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" class="form-control" name="Image" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                    <button type="submit" class="btn btn-primary" name="btnAddDrink">Save</button>
                </div>
            </div>
        </div>
    </form>

    <form method="POST" enctype="multipart/form-data" class="modal fade" id="editDessertModal">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="font-bayon mb-0">Edit Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="drinkID" id="editDrinkID">
                    <div class="mb-3">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="ItemName" id="editItemName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categories</label>
                        <select name="CategoryID" id="editCategoryID" class="form-select">
                            <?php
                            $sql = "SELECT * FROM Categories ORDER BY CategoryID ASC";
                            $qr = $myCon->query($sql);
                            while ($rowCategory = $qr->fetch_assoc()) {
                                echo '<option value="' . $rowCategory['CategoryID'] . '"> ' . htmlspecialchars($rowCategory['CategoryName']) . ' </option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Item Price</label>
                        <input type="number" step="0.01" name="Price" id="editPrice" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Item Stock</label>
                        <input type="number" name="StockQty" id="editStockQty" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="Status" id="editStatus" class="form-select">
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" class="form-control" name="Image" id="editImageInput" accept="image/*">
                        <div class="mt-2">
                            <img src="" id="editImagePreview" width="80" height="80" style="object-fit:cover;border-radius:8px; display:none;">
                            <span id="editImageLabel" class="text-muted d-block small" style="display:none;">Current Image</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning text-white" name="btnUpdate">Update</button>
                </div>
            </div>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Real-time Input Search logic
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const filterValue = this.value.toLowerCase().trim();
            const tableRows = document.querySelectorAll('#drinkTable tbody tr:not(#jsNoMatchRow):not(#noRecordsRow)');
            const noMatchRow = document.getElementById('jsNoMatchRow');
            const paginationWrapper = document.getElementById('paginationWrapper');
            let matchCount = 0;

            tableRows.forEach(row => {
                const drinkNameContainer = row.querySelector('.drink-name');
                if (drinkNameContainer) {
                    const textValue = drinkNameContainer.textContent || drinkNameContainer.innerText;
                    if (textValue.toLowerCase().indexOf(filterValue) > -1) {
                        row.style.display = "";
                        matchCount++;
                    } else {
                        row.style.display = "none";
                    }
                }
            });

            // Handle alternative layout wrappers or states when searching
            if (filterValue !== "") {
                if (paginationWrapper) paginationWrapper.style.display = "none"; // Hide pagination during active filter window
                if (matchCount === 0 && noMatchRow) {
                    noMatchRow.style.display = "";
                } else if (noMatchRow) {
                    noMatchRow.style.display = "none";
                }
            } else {
                if (paginationWrapper) paginationWrapper.style.display = ""; // Restore pagination context
                if (noMatchRow) noMatchRow.style.display = "none";
            }
        });

        // Form fields bindings for update modals
        function fillEditForm(id, name, catID, price, stock, status, image) {
            document.getElementById('editDrinkID').value = id;
            document.getElementById('editItemName').value = name;
            document.getElementById('editCategoryID').value = catID;
            document.getElementById('editPrice').value = price;
            document.getElementById('editStockQty').value = stock;
            document.getElementById('editStatus').value = status;

            const preview = document.getElementById('editImagePreview');
            const label = document.getElementById('editImageLabel');

            if (image && image !== 'blank.png') {
                preview.src = '../images/trash/' + image;
                preview.style.display = 'inline-block';
                label.style.display = 'block';
            } else {
                preview.style.display = 'none';
                label.style.display = 'none';
            }
        }

        const editImageInput = document.getElementById('editImageInput');
        const editImagePreview = document.getElementById('editImagePreview');

        if (editImageInput) {
            editImageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        editImagePreview.src = e.target.result;
                        editImagePreview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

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