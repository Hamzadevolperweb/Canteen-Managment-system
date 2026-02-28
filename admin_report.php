<?php
$servername="localhost";
$username="root";
$password="";
$db_name="registration_system";
$con=mysqli_connect($servername,$username,$password,$db_name);
if($con){
    echo "database connected";
}
else{
    echo "database not connected";
}
// Fetch all admins
$sql = "SELECT id, admin_name, admin_id, admin_email FROM admin";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Admins - Smart Canteen & Mess Management System</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffffff;
            margin: 0;
            padding: 0;
        }

        header {
              background-color: #000000ff;
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
            color: #333;
        }

        .admin-table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
           
        }

        .admin-table th, .admin-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .admin-table th {
            background-color: #000000ff;
            color: white;
        }

        .admin-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .admin-table tr:hover {
            background-color: #e1f0ff;
        }

        footer {
            background-color: #000000ff;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>

    <header>
        <h1>Canteen Management System</h1>
    </header>

    <h2>Registered Admin Accounts</h2>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Admin ID</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['admin_name'] ?></td>
                        <td><?= $row['admin_id'] ?></td>
                        <td><?= $row['admin_email'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No admin records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <footer>
        <p>&copy; 2025 UoT Nowshera Canteen. All rights reserved.</p>
    </footer>

</body>
</html>

<?php $con->close(); ?>
