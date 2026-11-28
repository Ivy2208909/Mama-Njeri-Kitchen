document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("reservationForm");
  const dateInput = document.getElementById("date");

  // Prevent selecting past dates in the date picker
  const today = new Date().toISOString().split("T")[0];
  dateInput.setAttribute("min", today);

  form.addEventListener("submit", (event) => {
    let isValid = true;

    // Clear previous error messages
    document.querySelectorAll(".error-msg").forEach((el) => (el.textContent = ""));

    // 1. Full Name validation
    const name = document.getElementById("name").value.trim();
    if (name.length < 3) {
      document.getElementById("nameError").textContent = "Please enter your full name (at least 3 characters).";
      isValid = false;
    }

    // 2. Email validation
    const email = document.getElementById("email").value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      document.getElementById("emailError").textContent = "Please enter a valid email address.";
      isValid = false;
    }

    // 3. Phone validation (allows Kenyan formats like 0712345678 or +254712345678)
    const phone = document.getElementById("phone").value.replace(/\s+/g, "");
    const phonePattern = /^(?:\+254|0)[17]\d{8}$/;
    if (!phonePattern.test(phone)) {
      document.getElementById("phoneError").textContent = "Enter a valid Kenyan phone number (e.g., 0712 345 678).";
      isValid = false;
    }

    // 4. Date validation
    const dateVal = dateInput.value;
    if (!dateVal || dateVal < today) {
      document.getElementById("dateError").textContent = "Please choose today or a future date.";
      isValid = false;
    }

    // 5. Guests validation
    const guests = parseInt(document.getElementById("guests").value, 10);
    if (isNaN(guests) || guests < 1 || guests > 30) {
      document.getElementById("guestsError").textContent = "Number of guests must be between 1 and 30.";
      isValid = false;
    }

    if (!isValid) {
      event.preventDefault();
    }
  });
});