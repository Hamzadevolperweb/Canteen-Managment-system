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
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $admin_name = ($_POST['admin_name']);
    $admin_id = ($_POST['admin_id']);
    $admin_email = ($_POST['admin_email']);
    $admin_password =($_POST['admin_password']); // Securely hash password

    // Insert data into admin_table
    $sql = "INSERT INTO admin (admin_name, admin_id, admin_email, admin_password) 
            VALUES ('$admin_name', '$admin_id', '$admin_email', '$admin_password')";

    if ($con->query($sql) === TRUE) {
        echo "<script>alert('Admin registered successfully!'); window.location.href='reports.php';</script>";
    } else {
        echo "Error: " . $con->error;
    }
}

$con->close();
?>
