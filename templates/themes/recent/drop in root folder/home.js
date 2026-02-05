document.addEventListener('DOMContentLoaded', () => {
    const yearSpan = document.getElementById('year');
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }

    const nsfwBtn = document.getElementById('nsfwToggle');
    const nsfwBoards = document.querySelectorAll('.nsfw-board');
    
    let isNsfwVisible = localStorage.getItem('nsfwEnabled') === 'true';

    const applyNsfwState = (visible, skipTransition = false) => {
        nsfwBoards.forEach(board => {
            if (skipTransition) {
                board.style.transition = 'none';
            }
            
            if (visible) {
                board.classList.remove('collapsed');
            } else {
                board.classList.add('collapsed');
            }

            if (skipTransition) {
                board.offsetHeight; 
                board.style.transition = ''; 
            }
        });

        if (visible) {
            nsfwBtn.textContent = 'Hide NSFW Boards';
            nsfwBtn.style.color = '#ff009c';
            nsfwBtn.style.borderColor = '#ff009c';
        } else {
            nsfwBtn.textContent = 'Display NSFW Boards';
            nsfwBtn.style.color = ''; 
            nsfwBtn.style.borderColor = ''; 
        }
    };

    if (nsfwBtn) {
        applyNsfwState(isNsfwVisible, true);

        nsfwBtn.addEventListener('click', () => {
            isNsfwVisible = !isNsfwVisible;
            localStorage.setItem('nsfwEnabled', isNsfwVisible);
            applyNsfwState(isNsfwVisible, false);
        });
    }

    const scrollContainer = document.querySelector('.scroll-content');
    if (scrollContainer) {
        scrollContainer.addEventListener('wheel', (evt) => {
            if (evt.deltaY !== 0) {
                evt.preventDefault();
                scrollContainer.scrollBy({
                    left: evt.deltaY * 1.5,
                    behavior: 'auto' 
                });
            }
        }, { passive: false });
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const userCountSpan = document.getElementById('user-count');

    function updateOnlineCount() {
        fetch('counter.php')
            .then(response => response.json())
            .then(data => {
                if (userCountSpan) {
                    userCountSpan.textContent = data.count;
                }
            })
            .catch(err => console.error('Error fetching user count:', err));
    }

    updateOnlineCount();
    setInterval(updateOnlineCount, 60000);
});
