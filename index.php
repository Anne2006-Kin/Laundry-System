<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Service Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0">🧺 Laundry Service Management System</h4>
            <div>
                <a href="add.php" class="btn btn-primary btn-sm me-2">+ Add New Order</a>
                <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Log out from system?');">Logout</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Contact</th>
                            <th>Service</th>
                            <th>Weight (kg)</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM laundry_orders ORDER BY id DESC");
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $badge_color = "bg-secondary";
                            if($row['status'] == 'Pending') $badge_color = "bg-warning text-dark";
                            elseif($row['status'] == 'Washing') $badge_color = "bg-info text-dark";
                            elseif($row['status'] == 'Drying') $badge_color = "bg-primary";
                            elseif($row['status'] == 'Ready to Claim') $badge_color = "bg-success";
                            elseif($row['status'] == 'Claimed') $badge_color = "bg-dark";
                    ?>
                        <tr>
                            <td><strong>#<?php echo $row['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['service_type']); ?></td>
                            <td><?php echo $row['weight']; ?> kg</td>
                            <td>₱<?php echo number_format($row['total_amount'], 2); ?></td>
                            <td><span class="badge <?php echo $badge_color; ?>"><?php echo $row['status']; ?></span></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='8' class='text-center text-muted py-4'>No laundry orders found.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>