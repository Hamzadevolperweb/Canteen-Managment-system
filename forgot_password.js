document.addEventListener("DOMContentLoaded", () => {
    const forgotForm = document.getElementById("forgot-password-form");
    const accountType = document.getElementById("account-type");
    const username = document.getElementById("username");
    const resetMessage = document.getElementById("reset-message");

    forgotForm.addEventListener("submit", function (e) {
        e.preventDefault();
        const type = accountType.value.trim();
        const user = username.value.trim();

        if (!type || !user) {
            showAlert("Please fill all fields properly.", "error");
            return;
        }

        let newPassword;

        if (type === "admin") {
            newPassword = "4321"; // Admin password fixed
            resetMessage.innerHTML = `
                Dear Admin, your password is always: <strong id="password-text">${newPassword}</strong>
                <br><button id="copy-btn">Copy Password</button>
            `;
        } else {
            newPassword = generatePassword();
            resetMessage.innerHTML = `
                Dear ${capitalize(type)}, your new password is: <strong id="password-text">${newPassword}</strong>
                <br><button id="copy-btn">Copy Password</button>
            `;
        }

        resetMessage.classList.remove("hidden");

        const copyBtn = document.getElementById("copy-btn");
        copyBtn.addEventListener("click", () => {
            const passwordText = document.getElementById("password-text").innerText;
            copyToClipboard(passwordText);
            showAlert("Password copied successfully!", "success");
        });
    });

    function generatePassword() {
        const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$";
        let password = "";
        for (let i = 0; i < 8; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return password;
    }

    function capitalize(word) {
        return word.charAt(0).toUpperCase() + word.slice(1);
    }

    function copyToClipboard(text) {
        const tempInput = document.createElement("input");
        document.body.appendChild(tempInput);
        tempInput.value = text;
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);
    }

    // Sweet Alert Function
    function showAlert(message, type) {
        const alertBox = document.createElement("div");
        alertBox.className = `custom-alert ${type}`;
        alertBox.textContent = message;
        document.body.appendChild(alertBox);

        setTimeout(() => {
            alertBox.remove();
        }, 2500);
    }
});