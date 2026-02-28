<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Expense Calculator</title>
    <link rel="stylesheet" href="Attendence_calculator.css">
</head>
<body>

    <header>
        <img src="logo.png" alt="Canteen Logo" class="logo">
        <h1>Meal Expense Calculator</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="payment.php">Payment</a></li>
                <li><a href="inventory.php">Inventory</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="Attendence.php">Attendance</a></li>  <!-- Back to Attendance Page -->
            </ul>
        </nav>
    </header>

    <div class="calculator-container">
        <h2>💰 Meal Expense Calculator</h2>
        <label>Meal Cost (PKR): </label>
        <input type="number" id="meal-cost" placeholder="Enter meal cost">
        <br>
        <label>Available Balance (PKR): </label>
        <input type="number" id="balance" placeholder="Enter available balance">
        <br>
        <button onclick="calculateExpense()">Calculate</button>
        <p id="result" class="result"></p>
    </div>

    <!-- Back to Attendance Button -->
    <div class="back-btn">
        <a href="Attendence.php" class="button">⬅ Back to Attendance</a>
    </div>

    <script src="Attendence_calculator.js"></script>

</body>
</html>