document.addEventListener("DOMContentLoaded", function () {
    const firstNameInput = document.getElementById("firstname-input");
    const middleNameInput = document.getElementById("middlename-input");
    const lastNameInput = document.getElementById("lastname-input");
    const usernameInput = document.getElementById("username");
    const passwordInput = document.getElementById("password");
    const refreshButton = document.getElementById("refresh-credentials");

    // Detect if we're editing (form has a hidden _method = PUT)
    const isEditMode = document.querySelector('input[name="_method"][value="PUT"]') !== null;

    function generateCredentials() {
        const firstName = firstNameInput?.value.trim().toUpperCase() || "";
        const middleName = middleNameInput?.value.trim().toUpperCase() || "";
        const lastName = lastNameInput?.value.trim() || "";
        const currentYear = new Date().getFullYear();

        // Username: first + middle initial + lastname + year (UPPERCASE)
        let username = "";
        if (firstName && lastName) {
            username =
                (firstName.charAt(0) || "") +
                (middleName.charAt(0) || "") +
                lastName +
                currentYear;
            username = username.toUpperCase(); // Force uppercase
        }

        // Password: Lastname + first 3 chars of area + symbol + random number
        let password = "";
        if (lastName) {
            const symbols = "!@#$%^&*";
            const symbol = symbols.charAt(Math.floor(Math.random() * symbols.length));
            let randomLetters = "";
            for (let i = 0; i < 3; i++) {
                randomLetters += String.fromCharCode(97 + Math.floor(Math.random() * 26));
            }
            const randomNum = Math.floor(100 + Math.random() * 900); // 3-digit random number
            password = lastName.toLowerCase() + randomLetters.toLowerCase() + symbol + randomNum;

            // Make first letter uppercase
            password = password.charAt(0).toUpperCase() + password.slice(1);
        }

        usernameInput.value = username;
        passwordInput.value = password;
    }

    // If in CREATE mode, auto-generate on input changes and page load
    if (!isEditMode) {
        [firstNameInput, middleNameInput, lastNameInput].forEach(el => {
            el?.addEventListener("input", generateCredentials);
            el?.addEventListener("change", generateCredentials);
        });

        // Auto-generate once when creating a new panelist
        generateCredentials();
    }

    // In both modes, allow manual refresh
    refreshButton?.addEventListener("click", generateCredentials);
});
