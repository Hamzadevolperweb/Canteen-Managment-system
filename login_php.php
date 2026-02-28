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


// Get values from POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account_type = $_POST['account-type'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Optional: Hash the password before storing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $sql = "INSERT INTO users (account_type, email, password) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $account_type, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "✅User Login successfully!";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}

$con->close();
?>
