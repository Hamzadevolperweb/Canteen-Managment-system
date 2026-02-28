<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Smart System</title>
    <link rel="stylesheet" href="Forgot_Password.css">
</head>
<body>
    <header>
        <h1>Forgot Password</h1>
    </header>

    <section class="forgot-password-section">
        <form id="forgot-password-form">
            <label for="account-type">Select Account Type:</label>
            <select id="account-type" required>
                <option value="">-- Select --</option>
                <option value="student">Student</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>

            <label for="username">Enter Username:</label>
            <input type="text" id="username" placeholder="Enter your username" required>

            <button type="submit">Reset Password</button>
        </form>

        <div id="reset-message" class="hidden"></div>

        <a href="Login.html" class="back-to-login">Back to Login</a>
    </section>

    <footer>
        &copy; 2025 Smart System | All Rights Reserved
    </footer>

    <script src="Forgot_Password.js"></script>
</body>
</html>