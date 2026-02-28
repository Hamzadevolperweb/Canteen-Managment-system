<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance & Meal Tracking - Smart Canteen and Mess Management System UoT Nowshera</title>
  <link rel="stylesheet" href="Attendence.css">
</head>
<body>
  <div class="background-slider"></div>

  <header>
    <img src="logo.png" alt="Canteen Logo" class="logo">
    <h1>Attendance & Meal Tracking</h1>
    <marquee class="moving-text" behavior="scroll" direction="left">Welcome to Smart Canteen and Mess Management System - UoT Nowshera | Stay healthy, stay smart!</marquee>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="menu.php">Menu</a></li>
        <li><a href="order.php">Orders</a></li>
        <li><a href="payment.php">Payment</a></li>
        <li><a href="inventory.php">Inventory</a></li>
        <li><a href="reports.php">Reports</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="attendance-form-section">
      <h2>Confirm Your Attendance</h2>
  
  <form action="insert.php" method="POST">
    <label for="studentName">Name:</label><br>
    <input type="text" id="studentName" name="studentName" required><br><br>

    <label for="semester">Semester:</label><br>
    <input type="text" id="semester" name="semester" required><br><br>

    <label for="batch">Batch:</label><br>
    <input type="text" id="batch" name="batch" required><br><br>

    <label for="time">Time:</label><br>
    <input type="time" id="time" name="time" required><br><br>

    <button type="submit">Submit</button>
  </form>
      <p id="attendanceStatus">Status will appear here after confirmation.</p>
      <a href="Attendence_calculator.php" class="btn">Open Calculator</a>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 UoT Nowshera Canteen. All rights reserved.</p>
  </footer>

  <script src="Attendence.js"></script>
</body>
</html>