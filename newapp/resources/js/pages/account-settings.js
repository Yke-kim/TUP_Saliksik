const accountForm = document.getElementById('account-form');
const errorPopup = document.getElementById('error-popup');
const errorPopupContent = document.getElementById('error-popup-content');
const errorPopupClose = document.getElementById('error-popup-close');
// Profile Image Preview Logic
const photoInput = document.getElementById('profile-photo');
const previewImg = document.getElementById('profile-preview');
const placeholderIcon = document.getElementById('profile-placeholder');

// Error Popup Logic
function showErrorPopup(message) {
    if (!errorPopup || !errorPopupContent) return;
    errorPopupContent.innerHTML = message;
    errorPopup.style.display = 'flex';
}

if (accountForm) {
    accountForm.addEventListener('submit', (e) => {
        let errors = [];

        const newPassword = document.getElementById('new-password')?.value;
        const confirmPassword = document.getElementById('confirm-password')?.value;

        if (newPassword && confirmPassword && newPassword !== confirmPassword) {
            errors.push("New password and confirmation do not match");
        }

        if (errors.length > 0) {
            e.preventDefault();
            showErrorPopup("Please check the following:<br><br>" + errors.join('<br>'));
        }
    });

    if (errorPopup && errorPopupClose) {
        errorPopupClose.addEventListener('click', () => {
            errorPopup.style.display = 'none';
        });

        errorPopup.addEventListener('click', (e) => {
            if (e.target === errorPopup) {
                errorPopup.style.display = 'none';
            }
        });
    }
}

if (photoInput) {
    photoInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
                previewImg.style.opacity = '0';
                previewImg.style.transition = 'opacity 0.3s ease-in-out';
                setTimeout(() => {
                    previewImg.style.opacity = '1';
                }, 10);

                if (placeholderIcon) placeholderIcon.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });
}

//  Ensure placeholder or image displays correctly on page load
document.addEventListener("DOMContentLoaded", function() {
    const previewImg = document.getElementById('profile-preview');
    const placeholderIcon = document.getElementById('profile-placeholder');

    if (previewImg) {
        const hasImage =
            previewImg.src &&
            !previewImg.src.endsWith('/') &&
            !previewImg.src.includes('placeholder') &&
            !previewImg.src.includes('default.png');

        if (hasImage) {
            previewImg.style.display = 'block';
            if (placeholderIcon) placeholderIcon.style.display = 'none';
        } else {
            previewImg.style.display = 'none';
            if (placeholderIcon) placeholderIcon.style.display = 'flex';
        }
    }
});