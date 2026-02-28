<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - Smart Canteen | UoT Nowshera</title>
  <link rel="stylesheet" href="about.css" />
</head>
<style>
      header {
    background: rgba(0, 0, 0, 0.7);
    padding: 20px;
    text-align: center;
    animation: fadeInDown 1s ease-out;
}

header h1 {
    margin: 0;
    font-size: 36px;
    color: #ffcc00;
}

/* Navigation bar */
nav ul {
    display: flex;
    justify-content: center;
    padding: 0;
    list-style: none;
    flex-wrap: wrap;
    /* background-color: rgba(255, 255, 255, 0.1); */
    margin-top: 20px;
    border-radius: 10px;
    overflow: hidden;
}

nav ul li {
    margin: 10px 15px;
}

nav ul li a {
    color: white;
    text-decoration: none;
    padding: 10px 15px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 5px;
    transition: all 0.3s ease;
}

nav ul li a:hover {
    background: #ffcc00;
    color: black;
    transform: scale(1.1);
}
</style>
<body>
 <header>
        <h1 class="animated-text">Canteen Management System</h1>
        <nav>
            <ul>
                 <!-- change to .php -->
                <li><a href="menu.php">Menu</a></li>
                <li><a href="order.php">Orders</a></li>
                <li><a href="payment.php">Payments</a></li>
                <li><a href="inventory.php">Inventory</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="feedback.php">Feedback</a></li>
            </ul>
        </nav>
    </header>

  <main>
    <!-- Mission Section -->
    <section class="about-section">
      <h2>🎯 Our Mission</h2>
      <p>
        To revolutionize the dining experience at UoT Nowshera through a smart, digital, and efficient system that ensures transparency, hygiene, and user convenience for both students and staff.
      </p>
    </section>

    <!-- Vision Section -->
    <section class="about-section">
      <h2>👁️ Our Vision</h2>
      <p>
        Building a future where technology empowers everyday routines such as campus dining, promoting automation, accountability, and satisfaction in university life.
      </p>
    </section>

    <!-- Features Section -->
    <section class="about-section features">
      <h2>✨ Key Features</h2>
      <ul>
        <li>✅ Online Meal Booking</li>
        <li>✅ Attendance & Meal Tracking</li>
        <li>✅ Digital Payment Integration</li>
        <li>✅ Feedback & Complaint System</li>
        <li>✅ Inventory Management</li>
        <li>✅ Admin Dashboard for Insights</li>
        <li>✅ Separate Access for Students, Staff, and Admins</li>
      </ul>
    </section>

    <!-- History Section -->
    <section class="about-section">
      <h2>📜 Our History</h2>
      <p>
        The Smart Canteen project was initiated in 2025 by final-year IT students of UoT Nowshera with the aim to solve real-world mess issues through digitization. Since its inception, it has transformed meal management on campus and is continuously evolving.
      </p>
    </section>

    <!-- Our Team -->
    <section class="about-section team">
      <h2>👨‍💻 Meet Our Team</h2>
      <div class="team-container">
        <div class="team-member">
          <h3>Usman Ali</h3>
          <p>Project Lead & Full Stack Developer</p>
        </div>
        <div class="team-member">
          <h3>Muhammad Hamza</h3>
          <p>UI/UX Designer</p>
        </div>
        <div class="team-member">
          <h3>Syed Faizan Abid</h3>
          <p>Database & Backend Developer</p>
        </div>
      </div>
    </section>

    <!-- Why Choose Us -->
    <section class="about-section">
      <h2>💡 Why Choose Us?</h2>
      <p>
        Because we understand the needs of a university canteen and blend innovation with convenience. Our solution is smart, reliable, and user-friendly.
      </p>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Smart Canteen | UoT Nowshera. All rights reserved.</p>
  </footer>

  <script src="about.js"></script>
</body>
</html>