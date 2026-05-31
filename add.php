<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
include 'db.php';

if(isset($_POST['submit'])) {
    $customer = mysqli_real_escape_string($conn, $_POST['customer']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $weight = $_POST['weight'];
    $total = $_POST['total'];
    $status = $_POST['status'];

    mysqli_query($conn, "INSERT INTO laundry_orders 
    (customer_name, contact_number, service_type, weight, total_amount, status) 
    VALUES ('$customer', '$contact', '$service', '$weight', '$total', '$status')");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Laundry Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">New Laundry Order</h5>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer" class="form-control" required placeholder="John Doe">
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact" class="form-control" required placeholder="09123456789">
                </div>

                <div class="mb-3">
                    <label class="form-label">Service Type</label>
                    <select name="service" class="form-select" required>
                        <option value="Wash-Dry-Fold">Wash / Dry / Fold</option>
                        <option value="Wash-Dry-Press">Wash / Dry / Press</option>
                        <option value="Blankets-Comforters">Blankets & Comforters</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Weight (kg)</label>
                        <input type="number" step="0.01" name="weight" id="weight" class="form-control" required oninput="calculateTotal()" placeholder="0.00">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Amount (₱)</label>
                        <input type="number" step="0.01" name="total" id="total" class="form-control bg-light" readonly placeholder="0.00">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Initial Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Pending">Pending</option>
                        <option value="Washing">Washing</option>
                        <option value="Drying">Drying</option>
                        <option value="Ready to Claim">Ready to Claim</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" name="submit" class="btn btn-primary">Save Order</button>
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