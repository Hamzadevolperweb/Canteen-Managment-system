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


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name =($_POST['staff_name']);
    $staff_id =($_POST['staff_id']);
    $department =($_POST['staff_department']);
    $email =($_POST['staff_email']);
    $password =($_POST['staff_password']); 


    $sql = "INSERT INTO staff(staff_name, staff_id, staff_department, staff_email, staff_password)
            VALUES ('$name', '$staff_id', '$department', '$email', '$password')";


    if ($con->query($sql) === TRUE) {
        echo "<script>alert('Staff registered successfully'); window.location.href = 'Login.html';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }
}


$con->close();
?>
