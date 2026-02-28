document.addEventListener("DOMContentLoaded", function () {
    // Fetch order details from session storage (simulating real-time order processing)
    let orderID = sessionStorage.getItem("orderID") || "N/A";
    let dishName = sessionStorage.getItem("dishName") || "N/A";
    let quantity = sessionStorage.getItem("quantity") || "N/A";
    let totalPrice = sessionStorage.getItem("totalPrice") || "N/A";
    let orderStatus = "Processing"; // Default status

    // Insert data into the page
    document.getElementById("order-id").textContent = orderID;
    document.getElementById("dish-name").textContent = dishName;
    document.getElementById("order-quantity").textContent = quantity;
    document.getElementById("order-price").textContent = totalPrice;
    document.getElementById("order-status").textContent = orderStatus;

    // Clear session storage after displaying order
    sessionStorage.clear();
});
