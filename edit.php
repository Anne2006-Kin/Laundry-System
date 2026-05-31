<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM laundry_orders WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(!$row) {
    header("Location: index.php");
    exit();
}

if(isset($_POST['update'])) {
    $customer = mysqli_real_escape_string($conn, $_POST['customer']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $weight = $_POST['weight'];
    $total = $_POST['total'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE laundry_orders SET 
    customer_name='$customer', 
    contact_number='$contact', 
    service_type='$service', 
    weight='$weight', 
    total_amount='$total', 
    status='$status' 
    WHERE id=$id");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laundry Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark py-3">
            <h5 class="mb-0">Update Order #<?php echo $id; ?></h5>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer" class="form-control" value="<?php echo htmlspecialchars($row['customer_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact" class="form-control" value="<?php echo htmlspecialchars($row['contact_number']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Service Type</label>
                    <select name="service" class="form-select" required>
                        <option value="Wash-Dry-Fold" <?php if($row['service_type'] == 'Wash-Dry-Fold') echo 'selected'; ?>>Wash / Dry / Fold</option>
                        <option value="Wash-Dry-Press" <?php if($row['service_type'] == 'Wash-Dry-Press') echo 'selected'; ?>>Wash / Dry / Press</option>
                        <option value="Blankets-Comforters" <?php if($row['service_type'] == 'Blankets-Comforters') echo 'selected'; ?>>Blankets & Comforters</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Weight (kg)</label>
                        <input type="number" step="0.01" name="weight" id="weight" class="form-control" value="<?php echo $row['weight']; ?>" required oninput="calculateTotal()">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Amount (₱)</label>
                        <input type="number" step="0.01" name="total" id="total" class="form-control bg-light" value="<?php echo $row['total_amount']; ?>" readonly>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Pending" <?php if($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Washing" <?php if($row['status'] == 'Washing') echo 'selected'; ?>>Washing</option>
                        <option value="Drying" <?php if($row['status'] == 'Drying') echo 'selected'; ?>>Drying</option>
                        <option value="Ready to Claim" <?php if($row['status'] == 'Ready to Claim') echo 'selected'; ?>>Ready to Claim</option>
                        <option value="Claimed" <?php if($row['status'] == 'Claimed') echo 'selected'; ?>>Claimed</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Back</a>
                    <button type="submit" name="update" class="btn btn-warning">Update Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function calculateTotal() {
    const pricePerKg = 50; 
    const weight = document.getElementById('weight').value;
    const total = weight * pricePerKg;
    document.getElementById('total').value = total.toFixed(2);
}
</script>

</body>
</html>