// Select ALL elements with class "dropdown"
document.querySelectorAll('.dropdown').forEach(dropdown => {

    // Inside each dropdown, find the clickable toggle (the main button)
    const toggle = dropdown.querySelector('.dropdown-toggle');

    // Add a click event to the toggle
    toggle.addEventListener('click', function(e) {

        // Prevent default action (important if it's an <a href="#">)
        e.preventDefault();

        // ================================
        // TOGGLE CURRENT DROPDOWN
        // ================================
        // If dropdown is closed → open it
        // If dropdown is open → close it
        dropdown.classList.toggle('active');


        // ================================
        // CLOSE OTHER DROPDOWNS
        // ================================
        // Loop through ALL dropdowns again
        document.querySelectorAll('.dropdown').forEach(d => {

            // If this is NOT the one we clicked
            if (d !== dropdown) {

                // Remove "active" class → closes it
                d.classList.remove('active');
            }
        });

    });
});

// Select the profile container
const profile = document.querySelector(".profile");

if (profile) {
    // Toggle dropdown on click
    profile.addEventListener("click", (e) => {
        e.stopPropagation(); // Prevent event bubbling
        profile.classList.toggle("active"); // toggle the .active class
    });

    // Close dropdown if clicking outside
    document.addEventListener("click", () => {
        profile.classList.remove("active");
    });
}