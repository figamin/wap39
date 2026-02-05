// NSFW Content Toggle Script
document.addEventListener('DOMContentLoaded', function() {
    const nsfwButton = document.querySelector('.nsfw-button');
    const nsfwDivs = document.querySelectorAll('.nsfw');
    
    // Check localStorage for saved state
    const isNsfwVisible = localStorage.getItem('nsfwVisible') === 'true';
    
    // Function to toggle NSFW content visibility
    function toggleNsfwContent() {
        nsfwDivs.forEach(div => {
            if (div.style.display === 'none' || div.style.display === '') {
                div.style.display = 'flex';
            } else {
                div.style.display = 'none';
            }
        });
        
        // Update button text
        const isVisible = nsfwDivs[0] && nsfwDivs[0].style.display === 'flex';
        nsfwButton.textContent = isVisible ? 'Hide NSFW Boards' : 'Display NSFW Boards';
        
        // Save state to localStorage
        localStorage.setItem('nsfwVisible', isVisible);
    }
    
    // Initialize visibility based on saved state
    function initializeVisibility() {
        nsfwDivs.forEach(div => {
            div.style.display = isNsfwVisible ? 'flex' : 'none';
        });
        
        // Update button text based on current state
        nsfwButton.textContent = isNsfwVisible ? 'Hide NSFW Boards' : 'Display NSFW Boards';
    }
    
    // Set initial visibility
    initializeVisibility();
    
    // Add click event listener to button
    if (nsfwButton) {
        nsfwButton.addEventListener('click', toggleNsfwContent);
    }
});