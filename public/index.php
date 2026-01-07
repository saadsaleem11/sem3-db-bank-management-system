<?php
include "../config/db.php";

// Insert customer
if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $cnic       = $_POST['cnic'];
    $phone      = $_POST['phone'];
    $email      = $_POST['email'];

    mysqli_query($conn, "INSERT INTO customers 
        (first_name, last_name, cnic, phone, email)
        VALUES ('$first_name','$last_name','$cnic','$phone','$email')");
}

// Fetch customers
$result = mysqli_query($conn, "SELECT * FROM customers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bank Customer Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
    <h2>Bank Customer Management</h2>

    <form method="POST">
        <div class="form-row">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="cnic" placeholder="CNIC" required>
            <input type="text" name="phone" placeholder="Phone" required>
            <input type="email" name="email" placeholder="Email">
        </div>
        <div class="form-actions">
            <button type="submit" name="submit">Add Customer</button>
        </div>
    </form>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>CNIC</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['customer_id']}</td>
                        <td>{$row['first_name']}</td>
                        <td>{$row['last_name']}</td>
                        <td>{$row['cnic']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['email']}</td>
                        <td>
                            <div class='action-buttons'>
                                <a href='update.php?id={$row['customer_id']}' class='btn-edit'>
                                    <i class='fas fa-edit'></i> Edit
                                </a>
                                <a href='delete.php?id={$row['customer_id']}' 
                                   onclick='return confirm(\"Are you sure you want to delete this customer?\")' 
                                   class='btn-delete'>
                                    <i class='fas fa-trash'></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align: center; padding: 40px; color: #6c757d; font-style: italic;'>
                    No customers found. Add your first customer above.
                </td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>