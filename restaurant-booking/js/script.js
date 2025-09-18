// js/script.js
document
  .getElementById("bookingForm")
  .addEventListener("submit", function (event) {
    const phone = document.querySelector('input[name="phone"]').value;
    const date = document.querySelector('input[name="booking_date"]').value;
    const today = new Date().toISOString().split("T")[0];

    if (phone.length < 10) {
      alert("Please enter a valid phone number.");
      event.preventDefault();
    }

    if (date < today) {
      alert("Booking date cannot be in the past.");
      event.preventDefault();
    }
  });
