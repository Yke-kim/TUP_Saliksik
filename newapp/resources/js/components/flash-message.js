document.addEventListener('DOMContentLoaded', () => {
    const flashOverlay = document.getElementById('flash-overlay');

    // Only run the rest of the script if the overlay actually exists on this page
    if (flashOverlay) {
        const closeButton = flashOverlay.querySelector('.flash-popup-close');
        const closePopup = () => {
            // Start the fade-out
            flashOverlay.style.opacity = '0';
            // Wait for the fade-out to finish, then remove the element
            setTimeout(() => flashOverlay.remove(), 300);
        };
        //click listener to the close button
        if (closeButton) {
            closeButton.addEventListener('click', closePopup);
        }
        //5-second auto-close timer
        setTimeout(closePopup, 5000); // 5000ms = 5 seconds
        //click listener to the overlay itself
        flashOverlay.addEventListener('click', (event) => {
            // Check if the element that was clicked is the overlay background itself, and NOT the content box.
            if (event.target === flashOverlay) {
                closePopup();
            }
        });
    }
});