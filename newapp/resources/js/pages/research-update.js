// We attach the function to 'window' to ensure the HTML onclick="" can find it
window.switchSection = function(sectionId) {
    console.log("Switching to:", sectionId); // Debugging line

    // 1. Update content
    const template = document.getElementById('content-' + sectionId);
    const container = document.getElementById('update-section-container');

    if (template && container) {
        // Clear current content
        container.innerHTML = ''; 

        // Clone the template content
        const clone = template.content.cloneNode(true);
        
        // Add the new content to the container
        container.appendChild(clone);
    } else {
        console.error("Template or Container not found for:", sectionId);
    }

    // 2. Update button active states
    const allButtons = document.querySelectorAll('.mp-btn');
    allButtons.forEach(btn => {
        btn.classList.remove('mp-btn-active');
        btn.classList.add('mp-btn-ghost');
    });

    // Find the button that was clicked (using the ID convention)
    const activeButton = document.getElementById('btn-' + sectionId);
    if (activeButton) {
        activeButton.classList.remove('mp-btn-ghost');
        activeButton.classList.add('mp-btn-active');
    }
}

// Helper to update file name display
window.updateFileName = function(input) {
    const fileName = input.files[0] ? input.files[0].name : 'No file chosen';
    const nameSpan = input.parentElement.querySelector('.ru-file-name');
    if (nameSpan) {
        nameSpan.textContent = fileName;
    }
}

// Initialize default tab on load
document.addEventListener("DOMContentLoaded", () => {
    // Automatically open the first tab so the page isn't empty
    switchSection('ppmp-pr');
});

document.addEventListener("DOMContentLoaded", () => {
    
    // 1. Listen for ANY change event on the document
    document.addEventListener('change', function(e) {
        // Check if the element that changed has the class 'proceed-checkbox'
        if (e.target && e.target.classList.contains('proceed-checkbox')) {
            const checkbox = e.target;
            
            // Find the form this checkbox belongs to
            const form = checkbox.closest('form');
            
            if (form) {
                // Find the button with class 'btn-submit-action' inside this form
                const submitBtn = form.querySelector('.btn-submit-action');
                
                if (submitBtn) {
                    if (checkbox.checked) {
                        // Enable
                        submitBtn.disabled = false;
                        submitBtn.classList.add('active-green'); // Add green style
                    } else {
                        // Disable
                        submitBtn.disabled = true;
                        submitBtn.classList.remove('active-green'); // Remove green style
                    }
                }
            }
        }
    });

    // 2. Switching Sections Logic
    window.switchSection = function(sectionId) {
        const template = document.getElementById('content-' + sectionId);
        const container = document.getElementById('update-section-container');

        if (template && container) {
            container.innerHTML = ''; 
            const clone = template.content.cloneNode(true);
            container.appendChild(clone);
        }

        const allButtons = document.querySelectorAll('.mp-btn');
        allButtons.forEach(btn => {
            btn.classList.remove('mp-btn-active');
            btn.classList.add('mp-btn-ghost');
        });

        const activeButton = document.getElementById('btn-' + sectionId);
        if (activeButton) {
            activeButton.classList.remove('mp-btn-ghost');
            activeButton.classList.add('mp-btn-active');
        }
    };

    // Initialize default tab
    if(document.getElementById('update-section-container')) {
        switchSection('ppmp-pr');
    }
});
