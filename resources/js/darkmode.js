
// ---------------------
// Dark Mode Toggle
// ---------------------
const darkToggle = document.getElementById("darkModeToggle");

darkToggle.addEventListener("click", () => {
    document.body.classList.toggle("dark-mode"); // toggle dark mode for body, header, sidebar
});