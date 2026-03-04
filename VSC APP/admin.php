<?php
session_start();

// --- SECURITY CHECK ---
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

// Update Status
if (isset($_POST['update_status'])) {
    $id = $_POST['order_id'];
    $status = $_POST['status'];
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $id]);
    header("Location: admin.php"); exit();
}

// Delete Order
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: admin.php"); exit();
}

// Fetch Orders
$orders = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">
    <div class="header-flex">
        <h2>Order Management</h2>
        <div>
            <a href="index.php" class="btn-link" style="margin-right:15px;">+ New Order</a>
            <a href="logout.php" class="btn-delete" style="background:#666;">Logout</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Details</th>
                <th>Files</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td data-label="ID">#<?php echo $o['id']; ?></td>
                
                <td data-label="Customer">
                    <strong><?php echo htmlspecialchars($o['customer_name']); ?></strong><br>
                    <a href="tel:<?php echo htmlspecialchars($o['phone_number']); ?>" style="color:#555; text-decoration:none;">
                        📞 <?php echo htmlspecialchars($o['phone_number']); ?>
                    </a>
                </td>

                <td data-label="Details">
                    <?php echo $o['paper_size'] . " • " . $o['print_color']; ?><br>
                    <small>Qty: <?php echo $o['quantity']; ?> | <?php echo htmlspecialchars($o['instructions']); ?></small>
                </td>

                <td data-label="Files">
                    <?php 
                        $fileList = explode(',', $o['file_name']);
                        foreach($fileList as $file):
                            $file = trim($file);
                            if(!empty($file)):
                    ?>
                        <a href="uploads/<?php echo $file; ?>" class="btn-link" style="display:block; margin-bottom:5px; font-size:14px;" download>
                            📄 <?php echo substr($file, 13); ?>
                        </a>
                    <?php endif; endforeach; ?>
                </td>

                <td data-label="Status">
                    <span class="badge badge-<?php echo substr($o['status'], 0, 2); ?>">
                        <?php echo $o['status']; ?>
                    </span>
                </td>

                <td data-label="Action">
                    <form method="POST" style="display:flex; align-items:center; gap:5px; justify-content:flex-end;">
                        <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                        <select name="status" style="padding:6px; width:auto; margin-bottom:0;">
                            <option value="Pending" <?php if($o['status']=='Pending') echo 'selected'; ?>>Pending</option>
                            <option value="In Progress" <?php if($o['status']=='In Progress') echo 'selected'; ?>>Printing</option>
                            <option value="Completed" <?php if($o['status']=='Completed') echo 'selected'; ?>>Done</option>
                        </select>
                        <button type="submit" name="update_status" class="btn-sm btn-update">✔</button>
                    </form>
                    <div style="margin-top:5px; text-align:right;">
                        <a href="admin.php?delete=<?php echo $o['id']; ?>" class="btn-delete" onclick="return confirm('Delete?')">🗑</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>