<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Canteen Mess System</title>
    <style>
        body {
           
            font-family: Arial, sans-serif;
        }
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
        .menu-section {
            padding: 30px;
            text-align: center;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            padding: 20px;
        }

        .menu-item {
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            background-color: #f9f9f9;
        }

        .menu-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .menu-item h3 {
            margin: 10px 0 5px;
            color: #333;
        }

        .menu-item p {
            margin: 5px 0;
            font-weight: bold;
        }

        .order-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #006666;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .order-btn:hover {
            background-color: #009999;
        }

        .qty-input {
            width: 50px;
            text-align: center;
            margin-top: 5px;
        }
    </style>
</head>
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
        <section class="menu-section">
            <h2 style="font-size:30px; color:red">ONLINE CANTEEN SYSTEM (MENU)</h2>
            <hr>
            <h2>Delicious Menu</h2>

            <!-- Order Form Start -->
            <form action="order.php" method="post">
                <div class="menu-grid">
                    <!-- Menu Item 1 -->
                    <div class="menu-item">
                        <img src="pictures/paratha and chai.jpg" alt="Paratha chai">
                        <h3>Paratha chai</h3>
                        <p>Price: PKR 130</p>
                        <input type="checkbox" name="items[Paratha chai]" value="130"> Select
                        <br>
                        Qty: <input type="number" name="qty[Paratha chai]" value="1" min="1" class="qty-input">
                    </div>

                    <!-- Menu Item 2 -->
                    <div class="menu-item">
                        <img src="pictures/speacial.jpg" alt="Special chai paratha">
                        <h3>Special chai paratha</h3>
                        <p>Price: PKR 200</p>
                        <input type="checkbox" name="items[Special chai paratha]" value="200"> Select
                        <br>
                        Qty: <input type="number" name="qty[Special chai paratha]" value="1" min="1" class="qty-input">
                    </div>

                    <!-- Menu Item 3 -->
                    <div class="menu-item">
                        <img src="pictures/download.jpg" alt="Paratha anda">
                        <h3>Paratha anda</h3>
                        <p>Price: PKR 100</p>
                        <input type="checkbox" name="items[Paratha anda]" value="100"> Select
                        <br>
                        Qty: <input type="number" name="qty[Paratha anda]" value="1" min="1" class="qty-input">
                    </div>
                </div>

                <button type="submit" class="order-btn">Place Order</button>
            </form>
            <!-- Order Form End -->
        </section>
    </main>
</body>
</html>
