document.addEventListener("DOMContentLoaded", () => {
  const buttons = document.querySelectorAll(".form-btn");
  const sections = document.querySelectorAll(".mp-form-section");

  // Retrieve last active section from localStorage
  const savedSection = localStorage.getItem("activeSection");
  let activeSectionId = savedSection || "submission_note";

  // Function to show selected section
  const showSection = (id) => {
    sections.forEach(s => s.style.display = 'none');
    buttons.forEach(b => {
      b.classList.remove('mp-btn-active');
      b.setAttribute('aria-selected', 'false');
    });

    const target = document.getElementById(id);
    const btn = document.querySelector(`.form-btn[data-section="${id}"]`);
    if (target && btn) {
      target.style.display = 'block';
      btn.classList.add('mp-btn-active');
      btn.setAttribute('aria-selected', 'true');
      localStorage.setItem("activeSection", id); // Save to localStorage
    }
  };

  // Initialize on load
  showSection(activeSectionId);

  // Button click
  buttons.forEach(button => {
    button.addEventListener("click", () => {
      const id = button.dataset.section;
      showSection(id);
    });
  });
  document.addEventListener("DOMContentLoaded", () => {
  const buttons = document.querySelectorAll(".form-btn");
  const sections = document.querySelectorAll(".mp-form-section");

  // Retrieve last active section from localStorage
  const savedSection = localStorage.getItem("activeSection");
  let activeSectionId = savedSection || "submission_note";

  // Function to show selected section
  const showSection = (id) => {
    sections.forEach(s => s.style.display = 'none');
    buttons.forEach(b => {
      b.classList.remove('mp-btn-active');
      b.setAttribute('aria-selected', 'false');
    });

    const target = document.getElementById(id);
    const btn = document.querySelector(`.form-btn[data-section="${id}"]`);
    if (target && btn) {
      target.style.display = 'block';
      btn.classList.add('mp-btn-active');
      btn.setAttribute('aria-selected', 'true');
      localStorage.setItem("activeSection", id); // Save to localStorage
    }
  };

  // Initialize on load
  showSection(activeSectionId);

  // Button click
  buttons.forEach(button => {
    button.addEventListener("click", () => {
      const id = button.dataset.section;
      showSection(id);
    });
  });
});

    document.querySelectorAll('.mp-file-input').forEach(input => {
        input.addEventListener('change', (e) => {
            const file = e.target.files[0];
            const fileName = file ? file.name : 'No file chosen';
            const nameSpan = e.target.closest('.mp-upload').querySelector('.mp-file-name');
            if (nameSpan) {
                nameSpan.textContent = fileName;
            }
        });
    });

    // INSTANT PREVIEW
    const panelistFileInput = document.getElementById("panelist_background");
    const previewImage = document.getElementById("previewImage");
    const previewText = document.querySelector("#panelist-preview .panelist-preview-text");

    if (panelistFileInput && previewImage && previewText) {
        panelistFileInput.addEventListener("change", function () {
            const file = this.files[0];
            if (file) {
                // Check if it's an image
                if (file.type && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImage.src = e.target.result;
                        previewImage.classList.remove('hidden');
                        previewText.textContent = 'New Image Preview:';
                    };
                    reader.readAsDataURL(file);
                } else {
                    // Not an image
                    previewImage.src = ''; // Clear if a non-image was selected
                    previewImage.classList.add('hidden');
                    previewText.textContent = 'Selected file is not an image. Please choose an image.';
                }
            }
         
        });
    }
    // Reset 
    const resetBtn = document.getElementById("resetBackgroundBtn");
    const resetForm = document.getElementById("resetBackgroundForm");

    if (resetBtn && resetForm) {
        resetBtn.addEventListener("click", () => {
            if (confirm("Are you sure you want to reset the login background to default? This will delete the current image.")) {
                resetForm.submit();
            }
        });
    }
    
    
}
);
