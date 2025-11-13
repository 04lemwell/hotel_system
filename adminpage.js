// Wait until the entire HTML document is fully loaded and ready
document.addEventListener("DOMContentLoaded", function() {

  // Select all <button> elements inside the element with class "nav-center"
  const buttons = document.querySelectorAll(".nav-center button");

  // Loop through each button
  buttons.forEach(button => {

    // Add a "click" event listener to each button
    button.addEventListener("click", function() {

      // Hide all sections whose IDs end with "-section"
      // Example: "home-section", "about-section", "contact-section"
      document.querySelectorAll("div[id$='-section']").forEach(section => {
        section.style.display = "none"; // hide each section
      });

      // Create the section ID based on the button text
      // Example: if button says "Home", this becomes "home-section"
      const sectionId = this.textContent.toLowerCase() + "-section";

      // Find the section element with that ID
      const section = document.getElementById(sectionId);

      // If the section exists, show it
      if (section) {
        section.style.display = "block"; // make it visible
      } else {
        // If not found, show a warning in the browser console
        console.warn("No section found for:", sectionId);
      }
    });
  });
});
