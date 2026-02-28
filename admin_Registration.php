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

    

    <!-- Admin Registration -->
    <section class="register-section">
        <h2>Admin Registration</h2>
        <div class="role-section">
            <form action="admin_reg.php" method="post">
                <label for="admin_name">Full Name:</label>
                <input type="text" id="admin_name" name="admin_name" required>

                <label for="admin_id">Admin ID:</label>
                <input type="text" id="admin_id" name="admin_id" required>

                <label for="admin_email">Email:</label>
                <input type="email" id="admin_email" name="admin_email" required>

                <label for="admin_password">Password:</label>
                <input type="password" id="admin_password" name="admin_password" required>

                <button type="submit">Register as Admin</button>
                <br>
                <br>
                    <button><a href="loginadmin.html" style="text-decoration: none; padding:10px; font-size: 17px; font-weight: bold;">Login</a></button>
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
  
