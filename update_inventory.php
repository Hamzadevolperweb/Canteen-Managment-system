<!DOCTYPE html>
<html lang="en">  
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Inventory - Smart Canteen and Mess Management System UoT Nowshera</title>
    <link rel="stylesheet" href="update_inventory.css">
    <script src="https://unpkg.com/html5-qrcode"></script> <!-- QR Scanner -->
</head>
<body>
    <header>
        <img src="logo.png" alt="Canteen Logo" class="logo">
        <h1>Inventory Update</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="payment.php">Payment</a></li>
                <li><a href="inventory.php">Inventory</a></li>
                <li><a href="reports.php">Reports</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="update-inventory-section">
            <h2>✅ Scan QR Code to Update Inventory</h2>

            <!-- QR Code Image -->
            <img src="scaner.png" alt="QR Code for Inventory Update" class="qr-code">

            <!-- QR Scanner -->
            <div id="scanner"></div>
            <p><strong>Scanned Code:</strong> <span id="scanned-result"></span></p>

            <a href="inventory.html" class="button">🔙 Back to Inventory</a>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 UoT Nowshera Canteen. All rights reserved.</p>
    </footer>

    <script src="update_inventory.js"></script>
</body>
</html>
