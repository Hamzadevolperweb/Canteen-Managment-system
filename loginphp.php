<?php
session_start();

// Only handle POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    // Get and sanitize input
    $accountType = strtolower(trim($_POST['name']));
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($accountType) || empty($email) || empty($password)) {
        echo "<script>alert('⚠️ All fields are required!'); window.history.back();</script>";
        exit;
    }

    // Select correct table and fields
    switch ($accountType) {
        case 'student':
            $table = 'student';
            $emailCol = 'student_email';
            $passCol = 'student_password';
            break;
        case 'staff':
            $table = 'staff';
            $emailCol = 'staff_email';
            $passCol = 'staff_password';
            break;
        case 'admin':
            $table = 'admin';
            $emailCol = 'admin_email';
            $passCol = 'admin_password';
            break;
        default:
            echo "<script>alert('❌ Invalid account type.'); window.history.back();</script>";
            exit;
    }

    // Query user
    $stmt = $con->prepare("SELECT * FROM $table WHERE $emailCol = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If found, verify password
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user[$passCol])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $email;
            $_SESSION['account_type'] = $accountType;

            header("Location: Index.php");
            exit;
        } else {
            echo "<script>alert('❌ Incorrect password.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('❌ Email not found.'); window.history.back();</script>";
    }

    $stmt->close();
    $con->close();
} else {
    echo "<script>alert('⚠️ Invalid request.'); window.location.href='login_form_page.html';</script>";
    exit;
}
?>
