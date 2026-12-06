
/* ==========================================
   MIN AYEYAR - MAIN JAVASCRIPT
========================================== */

$(document).ready(function () {

    console.log("Min Ayeyar Restaurant - Website Loaded");

    // Close mobile navbar after clicking a link
    $(".navbar-nav .nav-link").on("click", function () {

        const navbar = document.getElementById("mainNavbar");

        if (navbar && navbar.classList.contains("show")) {
            const collapse = bootstrap.Collapse.getOrCreateInstance(
                navbar,
                { toggle: false }
            );

            collapse.hide();
        }

    });

});




/* ==========================================
   MIN AYEYAR - MENU CATEGORY FILTER
========================================== */

document.addEventListener("DOMContentLoaded", function () {

    const menuPage = document.querySelector(".foodmenu-page");

    // Only run on the Menu Page
    if (!menuPage) {
        return;
    }

    const filterButtons = menuPage.querySelectorAll(
        ".foodmenu-filter-btn"
    );

    const menuItems = menuPage.querySelectorAll(
        ".foodmenu-grid-item"
    );

    const resultCount = menuPage.querySelector(
        "#foodmenu-result-count"
    );

    // Filter Food Cards
    function filterMenu(category) {

        let visibleCount = 0;

        menuItems.forEach(function (item) {

            const itemCategory = item.dataset.category;

            const shouldShow =
                category === "all" ||
                itemCategory === category;

            item.hidden = !shouldShow;

            if (shouldShow) {
                visibleCount++;
            }

        });

        if (resultCount) {

            resultCount.textContent =
                "ဟင်းလျာ " +
                visibleCount +
                " မျိုးကို ပြသထားပါသည်။";

        }

    }

    // Category Button Click
    filterButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const selectedCategory = button.dataset.filter;

            // Clear previous active button
            filterButtons.forEach(function (btn) {

                btn.classList.remove("active");

                btn.setAttribute(
                    "aria-pressed",
                    "false"
                );

            });

            // Set current active button
            button.classList.add("active");

            button.setAttribute(
                "aria-pressed",
                "true"
            );

            // Show selected category
            filterMenu(selectedCategory);

        });

    });

    // Show all dishes when page loads
    filterMenu("all");

});


/* ==========================================*/


/* ==========================================
   MIN AYEYAR - PREVENT DOUBLE SUBMISSION
   Event Booking + Table Reservation
========================================== */

(function () {
    "use strict";

    function initializeBookingSubmitProtection() {

        const bookingFormIds = [
            "privateEventForm",
            "tableReservationForm"
        ];

        bookingFormIds.forEach(function (formId) {

            const form = document.getElementById(formId);

            if (!form) {
                return;
            }

            // Prevent duplicate event listeners
            if (form.dataset.submitGuardInitialized === "true") {
                return;
            }

            form.dataset.submitGuardInitialized = "true";

            form.addEventListener("submit", function (event) {

                // Block second submission
                if (form.dataset.isSubmitting === "true") {
                    event.preventDefault();
                    return;
                }

                // Lock the form after first valid submit
                form.dataset.isSubmitting = "true";

                const submitButton = form.querySelector(
                    'button[type="submit"]'
                );

                if (submitButton) {

                    submitButton.disabled = true;

                    submitButton.setAttribute(
                        "aria-disabled",
                        "true"
                    );

                    submitButton.style.opacity = "0.65";
                    submitButton.style.cursor = "not-allowed";

                    submitButton.innerHTML =
                        '<i class="fa-solid fa-spinner fa-spin" ' +
                        'aria-hidden="true"></i> ' +
                        'Booking တင်နေပါသည်...';
                }

            });

        });

    }

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initializeBookingSubmitProtection
        );

    } else {

        initializeBookingSubmitProtection();

    }

})();

/* ==========================================*/
