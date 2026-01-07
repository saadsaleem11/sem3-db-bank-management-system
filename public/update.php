<?php
include "../config/db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customers WHERE customer_id=$id"));

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE customers SET
        first_name='{$_POST['first_name']}',
        last_name='{$_POST['last_name']}',
        cnic='{$_POST['cnic']}',
        phone='{$_POST['phone']}',
        email='{$_POST['email']}'
        WHERE customer_id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Customer</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
    <h2>Update Customer Information</h2>

    <form method="post">
        <div class="form-row">
            <input type="text" name="first_name" value="<?= htmlspecialchars($data['first_name']) ?>" placeholder="First Name" required>
            <input type="text" name="last_name" value="<?= htmlspecialchars($data['last_name']) ?>" placeholder="Last Name" required>
            <input type="text" name="cnic" value="<?= htmlspecialchars($data['cnic']) ?>" placeholder="CNIC" required>
            <input type="text" name="phone" value="<?= htmlspecialchars($data['phone']) ?>" placeholder="Phone" required>
            <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" placeholder="Email">
        </div>
        <div class="form-actions">
            <button type="submit" name="update" class="btn">
                <i class="fas fa-check"></i> Update Customer
            </button>
            <a href="index.php" class="btn" style="background: linear-gradient(to right, #95a5a6, #7f8c8d);">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

</body>
</html>