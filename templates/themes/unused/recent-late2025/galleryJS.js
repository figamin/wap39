                    let currentImageIndex = 0;
                    const imagesPerView = 4;

                    function scrollImages(direction) {
                        const gallery = document.querySelector('.recent-images-gallery');
                        const images = gallery.querySelectorAll('.recent-image-item');
                        const totalImages = images.length;

                        if (totalImages <= imagesPerView) return;

                        currentImageIndex += direction;

                        if (currentImageIndex < 0) {
                            currentImageIndex = totalImages - imagesPerView;
                        } else if (currentImageIndex > totalImages - imagesPerView) {
                            currentImageIndex = 0;
                        }

                        const scrollAmount = currentImageIndex * (images[0].offsetWidth + 8);
                        gallery.scrollLeft = scrollAmount;
                    }

                    setInterval(() => {
                        scrollImages(1);
                    }, 5000);