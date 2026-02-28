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
    $student_name =($_POST['student_name']);
    $student_roll= ($_POST['student_roll']);
    $student_semester = ($_POST['student_semester']);
    $student_batch    = ($_POST['student_batch']);
    $student_email    = ($_POST['student_email']);
    $student_password =($_POST['student_password']); 

    $check_sql = "SELECT * FROM student WHERE email = '$student_email'";
    $check_result = $con->query($check_sql);

    if ($check_result) {
        echo "<script>alert('Email already exists. Please use a different email.'); window.history.back();</script>";
    } else {
        // 7. Insert Data into student_table
        $insert_sql = "INSERT INTO student (student_name, student_roll, student_semester, student_batch, student_email, student_password)
                       VALUES ('$student_name', '$student_roll', '$student_semester', '$student_batch', '$student_email', '$student_password')";

        if ($con->query($insert_sql) === TRUE) {
            echo "<script>alert('Student registered successfully!'); window.location.href='Login.html';</script>";
        } else {
            echo "Error: " . $insert_sql . "<br>" . $con->error;
        }
    }
}

// 8. Close connection
$con->close();
?>
