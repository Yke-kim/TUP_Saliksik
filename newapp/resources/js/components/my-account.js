// --- Account Popup Logic ---
const accountTrigger = document.getElementById("account-trigger");
const accountPopup = document.getElementById("account-popup");
const closeAccountBtn = document.getElementById("close-account-popup");

// Existing notification elements (re-referencing here for the logic below)
const notifPopup = document.getElementById("notification-popup"); 

if (accountTrigger && accountPopup) {
    accountTrigger.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation(); // Stop click from bubbling up

        // 1. Close Notification popup if it is open
        if (notifPopup && notifPopup.classList.contains("visible")) {
            notifPopup.classList.remove("visible");
        }

        // 2. Toggle Account popup
        accountPopup.classList.toggle("visible");
    });
}

if (closeAccountBtn) {
    closeAccountBtn.addEventListener("click", () => {
        accountPopup.classList.remove("visible");
    });
}

// --- Unified "Click Outside" Logic ---
document.addEventListener("click", (e) => {
    // Logic: If click is NOT inside account popup AND NOT on account trigger
    if (accountPopup && 
        accountPopup.classList.contains("visible") && 
        !accountPopup.contains(e.target) && 
        !accountTrigger.contains(e.target)) {
        
        accountPopup.classList.remove("visible");
    }
    
    // Logic: If click is NOT inside notification popup AND NOT on bell wrapper (from your existing code)
    if (notifPopup && 
        notifPopup.classList.contains("visible") && 
        !notifPopup.contains(e.target) && 
        !document.querySelector(".breadcrumb-bell-wrapper").contains(e.target)) {
        
        notifPopup.classList.remove("visible");
    }
});