// NSFW Boards Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const nsfwButton = document.querySelector('.nsfw-button');
    const nsfwBoards = document.querySelectorAll('.forum-row:has(.forum-title a[href="/otn"]), .forum-row:has(.forum-title a[href="/o"])');
    
    // Alternative selector for better browser compatibility
    const nsfwBoardsAlt = Array.from(document.querySelectorAll('.forum-row')).filter(row => {
        const link = row.querySelector('.forum-title a');
        return link && (link.getAttribute('href') === '/otn' || link.getAttribute('href') === '/o');
    });
    
    // Use the compatible selector
    const targetBoards = nsfwBoardsAlt.length > 0 ? nsfwBoardsAlt : nsfwBoards;
    
    let nsfwVisible = false;
    
    // Initially hide NSFW boards with opacity for animation
    targetBoards.forEach(board => {
        board.style.display = 'none';
        board.style.opacity = '0';
        board.style.transition = 'opacity 0.3s ease-in-out';
    });
    
    // Add click event listener to the button
    nsfwButton.addEventListener('click', function() {
        nsfwVisible = !nsfwVisible;
        
        if (nsfwVisible) {
            // Show NSFW boards with fade-in animation
            targetBoards.forEach(board => {
                board.style.display = 'block';
                // Trigger reflow to ensure display change takes effect
                board.offsetHeight;
                board.style.opacity = '1';
            });
            nsfwButton.textContent = '🔞 Hide NSFW Boards';
        } else {
            // Hide NSFW boards with fade-out animation
            targetBoards.forEach(board => {
                board.style.opacity = '0';
                // Hide after animation completes
                setTimeout(() => {
                    board.style.display = 'none';
                }, 300);
            });
            nsfwButton.textContent = '🔞 Show NSFW Boards';
        }
    });
});