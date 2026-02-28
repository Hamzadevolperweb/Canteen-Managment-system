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
    $item_name = mysqli_real_escape_string($con, $_POST['item-name']);
    $quantity = (int)$_POST['quantity'];
    $date = $_POST['date'];

    $sql = "INSERT INTO inventory (item_name, quantity, restock_date) 
            VALUES ('$item_name', '$quantity', '$date')";

    if (mysqli_query($con, $sql)) {
        // Redirect to same page with success message (optional)s
        header("Location: index.php?success=1");
        exit();
    } else {
        echo "❌ Error: " . mysqli_error($con);
    }

    mysqli_close($con);
}
?>
