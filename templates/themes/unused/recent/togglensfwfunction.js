let nsfwBoardsVisible = false;
const toggleButton = document.querySelector('.toggle-button');
const nsfwBoards = document.querySelectorAll('.nsfw-board');

function togglensfwBoards() {
    nsfwBoardsVisible = !nsfwBoardsVisible;
    nsfwBoards.forEach(board => {
        if (nsfwBoardsVisible) {
            board.classList.add('visible');
        } else {
            board.classList.remove('visible');
        }
    });
    toggleButton.textContent = nsfwBoardsVisible ? 'Hide NSFW Boards' : 'Show NSFW Boards';
}
