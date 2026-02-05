document.addEventListener("DOMContentLoaded", function () {
  // Check if the user has already accepted
  if (localStorage.getItem("ageVerified") !== "true") {
    // Create the overlay container
    const overlay = document.createElement("div");
    overlay.id = "age-verification-overlay";
    overlay.style.cssText = `
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.8);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    `;

    // Create the content box
    const content = document.createElement("div");
    content.id = "age-verification-content";
    content.style.cssText = `
      text-align: center;
      background: #2b2b2b;
color: ##e0e0e0;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      z-index: 10000;
    `;

    // Create the message
    const message = document.createElement("p");
    message.textContent = "You must be 18+ to access this website. Do you accept?";
    content.appendChild(message);

    // Create the accept button
    const acceptButton = document.createElement("button");
    acceptButton.textContent = "I Accept";
    acceptButton.style.cssText = `
      background-color: #3d3d3d;
      color: white;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
      font-size: 11px;
      margin-top: 10px;
    `;
    acceptButton.addEventListener("click", function () {
      localStorage.setItem("ageVerified", "true");
      overlay.style.display = "none";
    });

    // Append elements
    content.appendChild(acceptButton);
    overlay.appendChild(content);
    document.body.appendChild(overlay);
  }
});
