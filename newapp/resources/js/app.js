// Import components used across multiple pages
import './components/slideshow';
import './components/flash-message';
import './components/image-preview';
import './components/notifications';
import './components/pagination';
import './components/preview-file';
import './components/success-popup';
import './components/my-account';
// Import any page-specific files
import './pages/account-settings';
import './pages/add-panelist';
import './pages/paginations/panelist-filter-pagination';
import './pages/paginations/research-filter-pagination';
import './pages/register';
import './pages/welcome-search-bar';
import './pages/paginations/research-list-pagination';
import './pages/submit-proposal';
import './pages/delete';
import './pages/view-proposal';
import './pages/research-update';
import './pages/management-policy';
import './pages/user-management';
import './pages/dashboard';
import './pages/reports';
import './pages/paginations/panelist-rating-filter';

document.addEventListener('DOMContentLoaded', () => {

  // TUPSaliksik 2025 Created by
  // Angeles, Anakin A.
  // Enriquez, Jeremiah A.
  // Monje, Mikeky N.
  // Pamen, John Michael
  // Pedraza, Jhun S.

  // ----------------------------
  // Philippine Standard Time Text
  // ----------------------------
  function updatePhilippineTime() {
    const options = {
      timeZone: 'Asia/Manila',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: true,
      weekday: 'short',
      year: 'numeric',
      month: 'short',
      day: 'numeric'
    };

    const now = new Date().toLocaleString('en-PH', options);
    const philTime = document.getElementById('phil-time');
    if (philTime) {
      philTime.textContent = `Philippine Standard Time:\n${now}`;
    }
  }

  updatePhilippineTime();
  setInterval(updatePhilippineTime, 1000);

  // ----------------------------
  // Burger Menu Toggle
  // ----------------------------
  const burgerBtn = document.getElementById('burgerBtn');
  const navMenu = document.getElementById('navUnlogged');
  if (burgerBtn && navMenu) {
    burgerBtn.addEventListener('click', () => navMenu.classList.toggle('show'));
  }

  const loggedburgerBtn = document.getElementById('logged-burgerBtn');
  const loggednavMenu = document.getElementById('logged-nav-menu');
  if (loggedburgerBtn && loggednavMenu) {
    loggedburgerBtn.addEventListener('click', () => loggednavMenu.classList.toggle('show'));
  }



  // ----------------------------
  // Password Toggle (show only when input)
  // ----------------------------
  const toggleButtons = document.querySelectorAll(".toggle-password-btn");

  toggleButtons.forEach((btn) => {
      const targetInput = document.getElementById(btn.dataset.target);
      const icon = btn.querySelector("i");

      if (!targetInput || !icon) return;

      // Use visibility so position:absolute keeps it in place
      btn.style.visibility = "hidden"; 

      targetInput.addEventListener("input", () => {
          if (targetInput.value.length > 0) {
              btn.style.visibility = "visible";
          } else {
              btn.style.visibility = "hidden";
              targetInput.type = "password";
              icon.classList.replace("bi-eye-slash", "bi-eye");
          }
      });

      btn.addEventListener("click", (e) => {
          e.preventDefault(); // <--- THIS STOPS THE BORDER FROM FLICKERING

          if (targetInput.type === "password") {
              targetInput.type = "text";
              icon.classList.replace("bi-eye", "bi-eye-slash");
          } else {
              targetInput.type = "password";
              icon.classList.replace("bi-eye-slash", "bi-eye");
          }
          
          // Keep focus on input
          targetInput.focus();
      });
  });

  document.addEventListener('change', function(event) {
      // Check if the element that triggered the change event is a file input
      if (event.target.matches('input[type="file"]')) {
          const input = event.target;
          const LIMIT = 20 * 1024 * 1024; // 30MB per file

          for (const file of input.files) {
              if (file.size > LIMIT) {
                  Swal.fire({
                      icon: 'error',
                      title: 'File too large',
                      text: 'Maximum allowed size is 20MB or 20,971,520 bytes per file.',
                      confirmButtonColor: '#d33',
                  });
                  input.value = ""; // Reset just this input
                  break;
              }
          }
      }
  });

  // Anti Inspection Measures
  document.addEventListener('contextmenu', (e) => {
        e.preventDefault();
    });

  document.addEventListener('keydown', (e) => {
      if (e.key === 'F12') {
          e.preventDefault();
      }
                
      if (e.ctrlKey && e.shiftKey && e.key === 'I') {
          e.preventDefault();
      }

      if (e.ctrlKey && e.shiftKey && e.key === 'J') {
            e.preventDefault();
        }

      if (e.ctrlKey && e.key === 'u') {
          e.preventDefault();
      }
  });

});