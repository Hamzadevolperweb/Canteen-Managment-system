
document.addEventListener("DOMContentLoaded", function () {
    const params = new URLSearchParams(window.location.search);
    document.getElementById("confirm-order-id").innerText = params.get("orderId");
    document.getElementById("confirm-amount").innerText = params.get("amount");
    document.getElementById("confirm-method").innerText = params.get("method");
    document.getElementById("confirm-transaction").innerText = params.get("transactionId");
    document.getElementById("confirm-date").innerText = params.get("date");
});