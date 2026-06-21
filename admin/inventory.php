<?php 
include 'include/cn.php';

// Get current search and pagination state safely
$searchKeyword = isset($_GET['search']) ? $myCon->real_escape_string(trim($_GET['search'])) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Add new inventory item
if (isset($_POST['btnAddInventory'])) {
    $IngredientName = $myCon->real_escape_string($_POST['IngredientName']);
    $Quantity       = $myCon->real_escape_string($_POST['Quantity']);
    $Unit           = !empty($_POST['Unit']) ? "'" . $myCon->real_escape_string($_POST['Unit']) . "'" : "NULL";
    $MinimumStock   = $myCon->real_escape_string($_POST['MinimumStock']);
    $LastUpdated    = date("Y-m-d H:i:s");

    $sqlInsert = "INSERT INTO inventory (IngredientName, Quantity, Unit, MinimumStock, LastUpdated) 
                  VALUES ('$IngredientName', '$Quantity', $Unit, '$MinimumStock', '$LastUpdated')";

    if ($myCon->query($sqlInsert) === TRUE) {
        $success_message = "Add Inventory Item Success!";
    } else {
        $error_message = "Error! Cannot insert data: " . $myCon->error;
    }
}

// Update inventory item
if (isset($_POST['btnUpdate']) && isset($_POST['inventoryID'])) {
    $inventoryID    = (int)$_POST['inventoryID'];
    $IngredientName = $myCon->real_escape_string($_POST['IngredientName']);
    $Quantity       = $myCon->real_escape_string($_POST['Quantity']);
    $Unit           = !empty($_POST['Unit']) ? "'" . $myCon->real_escape_string($_POST['Unit']) . "'" : "NULL";
    $MinimumStock   = $myCon->real_escape_string($_POST['MinimumStock']);
    $LastUpdated    = date("Y-m-d H:i:s");

    $sqlUpdate = "UPDATE inventory SET 
                  IngredientName='$IngredientName', 
                  Quantity='$Quantity', 
                  Unit=$Unit, 
                  MinimumStock='$MinimumStock', 
                  LastUpdated='$LastUpdated' 
                  WHERE InventoryID=$inventoryID";

    if ($myCon->query($sqlUpdate) === TRUE) {
        $success_message = "Update Inventory Success!";
    } else {
        $error_message = "Error! Cannot update data: " . $myCon->error;
    }
}

// Delete inventory item
if (isset($_POST['btnDelete']) && isset($_POST['delID'])) {
    $delID = (int)$_POST['delID'];
    
    $sqlDelete = "DELETE FROM inventory WHERE InventoryID=$delID";
    if ($myCon->query($sqlDelete) === TRUE) {
        $success_message = "Delete Inventory Item Success!";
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
    <title>Inventory Admin</title>
    <link rel="icon" type="image/png" href="../img/logo-ang.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Bayon&family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="drink.css">
</head>

<body>
    <?php include 'include/adminsbd.php'; ?>
    <?php include 'include/adminhd.php'; ?>

    <div class="container py-3">
        <div class="page-title font-bayon">បញ្ជីសារពើភ័ណ្ឌ (Inventory)</div>

        <div class="d-flex justify-content-end mb-4">
            <button class="font-bayon create-btn btn btn-primary" data-bs-toggle="modal" data-bs-target="#inventoryModal">បង្កើតទំនិញ</button>
        </div>

        <div class="card-custom shadow-sm p-4 bg-white rounded-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4 mb-4">
                <form method="GET" action="" style="max-width:320px; position: relative;" class="w-100">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#888;"></i>
                    <input type="text" name="search" id="searchInput" class="form-control" placeholder="Search Name..." style="padding-left:35px; padding-right:40px;" value="<?php echo htmlspecialchars($searchKeyword); ?>">
                    <?php if(!empty($searchKeyword)): ?>
                        <a href="?" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); color:#bbb;" title="Clear Search"><i class="fas fa-times-circle"></i></a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="custom-table-scroll">
                <table class="table align-middle">
                    <thead class="font-bayon">
                        <tr>
                            <th>ID</th>
                            <th>Ingredient Name</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Min Stock</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="font-kantumruy">
                        <?php
                        $limit = 10; 
                        $offset = ($page - 1) * $limit;

                        // Build selective condition for database query string adjustments
                        $whereClause = "";
                        if (!empty($searchKeyword)) {
                            $whereClause = " WHERE IngredientName LIKE '%$searchKeyword%' ";
                        }

                        // Dynamic total record matching filters calculation
                        $totalQuery = $myCon->query("SELECT COUNT(*) AS total FROM inventory" . $whereClause);
                        $totalRow = $totalQuery->fetch_assoc();
                        $totalItems = $totalRow['total'];
                        $totalPages = ceil($totalItems / $limit);

                        $sql = "SELECT * FROM inventory" . $whereClause . " ORDER BY InventoryID ASC LIMIT $limit OFFSET $offset";
                        $qr = $myCon->query($sql);
                        $i = 1;

                        if ($qr && $qr->num_rows > 0) {
                            while ($row = $qr->fetch_assoc()) {
                                $isLowStock = ($row["Quantity"] <= $row["MinimumStock"]);
                                $statusText = $isLowStock ? "Low Stock" : "Available";
                                $badgeClass = $isLowStock ? "bg-danger" : "bg-success";

                                $escapedName = addslashes(htmlspecialchars($row['IngredientName'], ENT_QUOTES, 'UTF-8'));
                                $escapedUnit = $row['Unit'] ? addslashes(htmlspecialchars($row['Unit'], ENT_QUOTES, 'UTF-8')) : '';
                        ?>
                                <tr class="<?php echo $isLowStock ? 'table-danger bg-opacity-10' : ''; ?>">
                                    <td><?php echo $i++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['IngredientName'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                    <td><?php echo number_format($row['Quantity']); ?></td>
                                    <td class="text-muted"><?php echo $row['Unit'] ? htmlspecialchars($row['Unit'], ENT_QUOTES, 'UTF-8') : 'pcs'; ?></td>
                                    <td><?php echo number_format($row['MinimumStock']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo $statusText; ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small"><?php echo $row['LastUpdated'] ? date('Y-m-d h:i A', strtotime($row['LastUpdated'])) : 'N/A'; ?></td>
                                    <td>
                                        <button type="button"
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editInventoryModal"
                                            onclick="fillEditForm(<?php echo (int)$row['InventoryID']; ?>, '<?php echo $escapedName; ?>', '<?php echo (float)$row['Quantity']; ?>', '<?php echo $escapedUnit; ?>', '<?php echo (float)$row['MinimumStock']; ?>')">
                                            <i class="fas fa-edit text-white"></i>
                                        </button>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete <?php echo $escapedName; ?>?');">
                                            <input type="hidden" name="delID" value="<?php echo (int)$row['InventoryID']; ?>">
                                            <button type="submit" name="btnDelete" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo '<tr><td colspan="8" class="text-center py-3 text-muted">No inventory records located.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="d-flex justify-content-center mt-4">
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-md align-items-center gap-1">
                            <?php 
                            // Preserve active query search parameters strings during page switches
                            $searchParam = !empty($searchKeyword) ? '&search=' . urlencode($searchKeyword) : ''; 
                            ?>
                            
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-3 border-0 text-secondary bg-light" href="<?php echo ($page <= 1) ? '#' : '?page=' . ($page - 1) . $searchParam; ?>">
                                    <i class="fas fa-chevron-left small"></i>
                                </a>
                            </li>
                            <?php
                            $startPage = max(1, $page - 2);
                            $endPage = min($totalPages, $page + 2);

                            if ($startPage > 1) {
                                echo '<li class="page-item"><a class="page-link rounded-3 border-0 text-dark bg-light" href="?page=1' . $searchParam . '">1</a></li>';
                                if ($startPage > 2) echo '<li class="page-item disabled"><span class="page-link border-0 bg-transparent text-muted">...</span></li>';
                            }

                            for ($p = $startPage; $p <= $endPage; $p++):
                                $activeClass = ($p == $page) ? 'border border-warning bg-white text-warning fw-bold' : 'border-0 bg-light text-dark';
                            ?>
                                <li class="page-item">
                                    <a class="page-link rounded-3 <?php echo $activeClass; ?>" href="?page=<?php echo $p . $searchParam; ?>">
                                        <?php echo $p; ?>
                                    </a>
                                </li>
                            <?php endfor;

                            if ($endPage < $totalPages) {
                                if ($endPage < $totalPages - 1) {
                                    echo '<li class="page-item disabled"><span class="page-link border-0 bg-transparent text-muted">...</span></li>';
                                }
                                echo '<li class="page-item"><a class="page-link rounded-3 border-0 text-dark bg-light" href="?page=' . $totalPages . $searchParam . '">' . $totalPages . '</a></li>';
                            }
                            ?>
                            <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-3 border-0 text-secondary bg-light" href="<?php echo ($page >= $totalPages) ? '#' : '?page=' . ($page + 1) . $searchParam; ?>">
                                    <i class="fas fa-chevron-right small"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($success_message)): ?>
        <div class="position-fixed top-0 end-0 p-4" style="z-index: 9999;">
            <div class="alert alert-success shadow-lg rounded-4 border-0 smooth-alert" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                    <div><h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($success_message); ?></h6></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
        <div class="position-fixed top-0 end-0 p-4" style="z-index: 9999;">
            <div class="alert alert-danger shadow-lg rounded-4 border-0 smooth-alert" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-circle fa-2x text-danger me-3"></i>
                    <div><h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($error_message); ?></h6></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <form method="POST" class="modal fade" id="inventoryModal">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="font-bayon mb-0">Create Inventory Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ingredient / Item Name</label>
                        <input type="text" name="IngredientName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" step="0.01" name="Quantity" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unit (e.g., Kg, Box, Pcs)</label>
                        <input type="text" name="Unit" class="form-control" placeholder="Leave empty for generic pcs">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Minimum Stock Limit</label>
                        <input type="number" step="0.01" name="MinimumStock" class="form-control" value="0.00" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
                    <button type="submit" class="btn btn-primary" name="btnAddInventory">Save</button>
                </div>
            </div>
        </div>
    </form>

    <form method="POST" class="modal fade" id="editInventoryModal">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="font-bayon mb-0">Edit Inventory Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="inventoryID" id="editInventoryID">
                    <div class="mb-3">
                        <label class="form-label">Ingredient / Item Name</label>
                        <input type="text" name="IngredientName" id="editIngredientName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" step="0.01" name="Quantity" id="editQuantity" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unit</label>
                        <input type="text" name="Unit" id="editUnit" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Minimum Stock Limit</label>
                        <input type="number" step="0.01" name="MinimumStock" id="editMinimumStock" class="form-control" required>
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
        function fillEditForm(id, name, qty, unit, minStock) {
            document.getElementById('editInventoryID').value = id;
            document.getElementById('editIngredientName').value = name;
            document.getElementById('editQuantity').value = qty;
            document.getElementById('editUnit').value = unit;
            document.getElementById('editMinimumStock').value = minStock;
        }

        // Live structural instant query filtering (submits request when pressing Enter key)
        document.getElementById('searchInput').addEventListener('keyup', function(e) {
            let filter = this.value.toUpperCase();
            let rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                let nameColumn = row.cells[1];
                if (nameColumn) {
                    let textValue = nameColumn.textContent || nameColumn.innerText;
                    row.style.display = textValue.toUpperCase().indexOf(filter) > -1 ? "" : "none";
                }
            });
        });

        // Toast notifications alert handler timeouts
        setTimeout(() => {
            document.querySelectorAll('.smooth-alert').forEach((alert, index) => {
                setTimeout(() => {
                    alert.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                    alert.style.transform = 'translateX(120%)';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, index * 200);
            });
        }, 3500);
    </script>
</body>
</html>