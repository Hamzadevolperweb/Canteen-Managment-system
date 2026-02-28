<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Smart Canteen and Mess Management System UoT Nowshera</title>
    <link rel="stylesheet" href="confirm_order_.css">
</head>
<body>
    <header>
        <h1>Order Confirmation</h1>
    </header>

    <main>
        <section class="confirmation-section">
            <h2>Thank You for Your Order!</h2>
            <p>Your order has been successfully placed.</p>

            <div class="order-details">
                <p><strong>Order ID:</strong> <span id="order-id"></span></p>
                <p><strong>Dish:</strong> <span id="dish-name"></span></p>
                <p><strong>Quantity:</strong> <span id="order-quantity"></span></p>
                <p><strong>Total Price:</strong> <span id="order-price"></span> PKR</p>
                <p><strong>Status:</strong> <span id="order-status"></span></p>
            </div>

            <div class="buttons">
                <a href="menu.html" class="button">Back to Menu</a>
                <a href="Login_dash_board.html" class="button">Go to Dashboard</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 UoT Nowshera Canteen. All rights reserved.</p>
    </footer>

    <script src="confirm_order.js"></script>
</body>
</html>