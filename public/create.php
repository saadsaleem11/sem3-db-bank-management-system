<?php
include "../config/db.php";

if (isset($_POST['submit'])) {
    mysqli_query($conn, "INSERT INTO customers 
    (first_name, last_name, cnic, phone, email)
    VALUES (
        '{$_POST['first_name']}',
        '{$_POST['last_name']}',
        '{$_POST['cnic']}',
        '{$_POST['phone']}',
        '{$_POST['email']}'
    )");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
    <h2>Add New Customer</h2>

    <form method="post">
        <div class="form-row">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="cnic" placeholder="CNIC (e.g., 12345-6789012-3)" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="email" name="email" placeholder="Email Address">
        </div>
        <div class="form-actions">
            <button type="submit" name="submit" class="btn">
                <i class="fas fa-save"></i> Save Customer
            </button>
            <a href="index.php" class="btn" style="background: linear-gradient(to right, #95a5a6, #7f8c8d);">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

</body>
</html>