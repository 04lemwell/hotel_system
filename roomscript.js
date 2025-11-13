// ==========================
// IMAGE SLIDER
// ==========================

// Current index of the visible room feature
let currentIndex = 0;

// Select all elements with the class 'features' (all room sections)
const features = document.querySelectorAll('.features');
const total = features.length; // Total number of features

// Select the next and previous buttons
const nextBtn = document.querySelector('.next');
const prevBtn = document.querySelector('.prev');

// Function to show the feature at a given index
function showFeature(index) {
  // Remove 'active' class from all features
  features.forEach(f => f.classList.remove('active'));

  // Add 'active' class to the feature at the given index
  features[index].classList.add('active');
}

// Add click event for the next button
if (nextBtn) {
  nextBtn.addEventListener('click', () => {
    // Increase current index by 1, wrap around using modulo
    currentIndex = (currentIndex + 1) % total;

    // Show the feature at the new index
    showFeature(currentIndex);
  });
}

// Add click event for the previous button
if (prevBtn) {
  prevBtn.addEventListener('click', () => {
    // Decrease current index by 1, wrap around using modulo
    currentIndex = (currentIndex - 1 + total) % total;

    // Show the feature at the new index
    showFeature(currentIndex);
  });
}

// Show the first feature when the page loads
if (features.length > 0) {
  showFeature(currentIndex);
}


// ==========================
// PASSWORD TOGGLE FUNCTION
// ==========================

// Function to toggle password visibility (if you have a password input)
function togglePassword() {
  const passwordInput = document.getElementById("password");

  if (passwordInput) {
    // If the input is type password, change it to text, else back to password
    passwordInput.type = passwordInput.type === "password" ? "text" : "password";
  }
}


// ==========================
// MINI SIDEBAR CARD TOGGLE
// ==========================

// Get the hamburger menu button and the sidebar card
const menuToggle = document.getElementById('menu-toggle');
const sidebarCard = document.getElementById('sidebar-card');

if (menuToggle && sidebarCard) {
  // When burger menu is clicked, toggle the 'show' class
  menuToggle.addEventListener('click', () => {
    sidebarCard.classList.toggle('show');
  });
}

// Optional: close the sidebar card if user clicks outside of it
document.addEventListener('click', (e) => {
  // If click is NOT on the card AND not on the menu toggle, hide the card
  if (sidebarCard && !sidebarCard.contains(e.target) && e.target !== menuToggle) {
    sidebarCard.classList.remove('show');
  }
});
