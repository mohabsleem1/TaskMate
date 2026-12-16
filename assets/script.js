
// =====================================
// TASKMATE - MAIN JAVASCRIPT
// =====================================


// MOBILE NAVIGATION

const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

if (menuToggle && navLinks) {

    menuToggle.addEventListener("click", function () {

        navLinks.classList.toggle("open");

        const isOpen = navLinks.classList.contains("open");

        menuToggle.setAttribute("aria-expanded", String(isOpen));

    });

    // Close menu after clicking a navigation link

    navLinks.querySelectorAll("a").forEach(function (link) {

        link.addEventListener("click", function () {

            navLinks.classList.remove("open");

            menuToggle.setAttribute("aria-expanded", "false");

        });

    });

}


// REGISTRATION PASSWORD CONFIRMATION

const registerForm = document.querySelector("#registerForm");

if (registerForm) {

    registerForm.addEventListener("submit", function (event) {

        const passwordInput = document.querySelector("#password");
        const confirmPasswordInput =
            document.querySelector("#confirm_password");

        if (!passwordInput || !confirmPasswordInput) {
            return;
        }

        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (password !== confirmPassword) {

            event.preventDefault();

            alert("Passwords do not match!");

            confirmPasswordInput.focus();

        }

    });

}


// CONFIRM DESTRUCTIVE ACTIONS

document.querySelectorAll("[data-confirm]").forEach(function (form) {

    form.addEventListener("submit", function (event) {

        const confirmed = confirm(
            "Are you sure you want to continue? This action may be permanent."
        );

        if (!confirmed) {

            event.preventDefault();

        }

    });

});
