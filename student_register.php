<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Smart Canteen & Mess Management System</title>
    <link rel="stylesheet" href="login_register.css">
</head>
<body>

    <header>
        <h1>Register for Canteen Management System</h1>
    </header>

    <!-- Student Registration -->
    <section class="register-section">
        <h2>Student Registration</h2>
        <div class="role-section">
            <form action="student_reg.php" method="post">
                <label for="student_name">Full Name:</label>
                <input type="text" id="student_name" name="student_name" required>

                <label for="student_roll">Roll Number:</label>
                <input type="text" id="student_roll" name="student_roll" required>

                <label for="student_semester">Semester:</label>
                <input type="text" id="student_semester" name="student_semester" required>

                <label for="student_batch">Batch:</label>
                <input type="text" id="student_batch" name="student_batch" required>

                <label for="student_email">Email:</label>
                <input type="email" id="student_email" name="student_email" required>

                <label for="student_password">Password:</label>
                <input type="password" id="student_password" name="student_password" required>

                <button type="submit">Register as Student</button>
            </form>
        </div>
    </section>

   

    <!-- Login Link -->
    <div id="login-link">
        <p>Already have an account? <a href="Login.html">Login here</a></p>
    </div>
<script src="login_register.js"></script>
</body>
</html>