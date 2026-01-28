document.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById('success-popup');
    const content = document.getElementById('success-popup-content');
    const closeBtn = document.getElementById('success-popup-close');

    if (!popup || !content) return;

    // Get the session message from the data attribute
    const message = popup.dataset.success;
    if (message) {
        content.textContent = message;
        popup.style.display = 'flex';
    }

    // Close button
    closeBtn?.addEventListener('click', () => {
        popup.style.display = 'none';
    });

    // Click outside the popup box
    popup?.addEventListener('click', (e) => {
        if (e.target === popup) popup.style.display = 'none';
    });
});
