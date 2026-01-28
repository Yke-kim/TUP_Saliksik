document.addEventListener('DOMContentLoaded', () => {
    const campusSelect = document.getElementById("campus_id");
    const collegeSelect = document.getElementById("college_id");
    // Access the global variables passed from Blade
    const colleges = window.colleges;
    const oldCampus = window.oldCampus;
    const oldCollege = window.oldCollege;

    function populateColleges(campusId) {
        collegeSelect.innerHTML = '<option value="" hidden selected>-- Select College --</option>';

        if (!campusId) {
            collegeSelect.disabled = true;
            return;
        }

        const filtered = colleges.filter(c => c.campus_id == campusId);

        filtered.forEach(college => {
            const option = document.createElement("option");
            option.value = college.id;
            option.textContent = college.college_name;
            collegeSelect.appendChild(option);
        });

        // Enable if we found colleges, disable if not
        collegeSelect.disabled = filtered.length === 0;
    }

    // On change
    campusSelect?.addEventListener("change", function () {
        populateColleges(this.value);
    });

    // Restore old selections immediately on load
    if (oldCampus) {
        populateColleges(oldCampus);
        if (oldCollege) {
            // Ensure the option exists before selecting it
            collegeSelect.value = oldCollege;
        }
    }

    // Form & Inputs
    const form = document.getElementById('form');
    const firstname_input = document.getElementById('firstname-input');
    const middlename_input = document.getElementById('middlename-input');
    const lastname_input = document.getElementById('lastname-input');
    const title_input = document.getElementById('title-input');
    const suffix_input = document.getElementById('suffix-input');
    const sex_input = document.getElementById('sex-input');
    const campus = document.getElementById('campus_id');
    //const college = document.getElementById('college_id');
    const user_role = document.getElementById('user-role');
    const email_input = document.getElementById('email-input');
    const password_input = document.getElementById('password-input');
    const confirm_password_input = document.getElementById('confirm-password-input');

    // Error popup
    const error_popup = document.getElementById('error-popup');
    const error_popup_content = document.getElementById('error-popup-content');
    const error_popup_close = document.getElementById('error-popup-close');

    function showErrorPopup(message) {
        if (error_popup && error_popup_content) {
            error_popup_content.innerHTML = message;
            error_popup.style.display = 'flex';
        } else {
            alert(message); // fallback if popup not available
        }
    }

    function hideErrorPopup() {
        if (error_popup) error_popup.style.display = 'none';
    }

    error_popup_close?.addEventListener('click', hideErrorPopup);
    error_popup?.addEventListener('click', (e) => {
        if (e.target === error_popup) hideErrorPopup();
    });

    if (!form) return; // no form on page, stop here

    form.addEventListener('submit', (e) => {
        let errors = [];

        // Determine form type
        if (firstname_input && lastname_input) {
            // Registration form
            errors = getRegisterFormErrors(
                firstname_input.value,
                middlename_input?.value || "",
                lastname_input.value,
                title_input?.value || "",
                suffix_input?.value || "",
                sex_input?.value || "",
                email_input?.value || "",
                campus?.value || "",
                //college?.value || "",
                user_role?.value || "",
                password_input?.value || "",
                confirm_password_input?.value || ""
            );
        } else {
            // Login form
            errors = getLoginFormErrors(
                email_input?.value || "",
                password_input?.value || ""
            );
        }

        if (errors.length > 0) {
            e.preventDefault();
            showErrorPopup(
                "Please take note of the following:<br><br>" + errors.map(err => err + '.*').join('<br>')
            );
        }
    });

    // Registration validation
    function getRegisterFormErrors(firstname, middlename, lastname, title, suffix, sex, email, campus, /*college,*/ userrole1, password, repeatPassword) {
        let errors = [];
        const fields = [
            { name: "First Name", value: firstname, pattern: /^[a-zA-Z0-9. ]+$/ },
            { name: "Middle Name", value: middlename, pattern: /^[a-zA-Z0-9. ]+$/, optional: true },
            { name: "Last Name", value: lastname, pattern: /^[a-zA-Z0-9. ]+$/ },
            { name: "Title", value: title, pattern: /^[a-zA-Z0-9. ]+$/, optional: true },
            { name: "Suffix", value: suffix, pattern: /^[a-zA-Z0-9. ]+$/, optional: true },
            { name: "Sex", value: sex },
            { name: "Email", value: email, pattern: /^[a-z0-9._]+@tup\.edu\.ph$/i, message: "Please use your valid TUP email address" },
            { name: "Campus", value: campus },
            //{ name: "College", value: college },
            { name: "User Role", value: userrole1 }
        ];

        fields.forEach(f => {
            if (!f.value || f.value.trim() === "") {
                if (!f.optional) errors.push(`${f.name} is required`);
            } else if (f.pattern && !f.pattern.test(f.value)) {
                errors.push(f.message || `${f.name} has invalid format`);
            }
        });

        if (!password) {
            errors.push("Password is required");
        } else {
            if (password.length < 8) errors.push("Password must have at least 8 characters");
            if (!/[A-Z]/.test(password) || !/[a-z]/.test(password)) errors.push("Password must contain both uppercase and lowercase letters");
            if (!/[0-9]/.test(password)) errors.push("Password must contain at least one number");
            if (!/[!@#$%^&*(),.?":{}|<>_+=;\-]/.test(password)) errors.push("Password must contain at least one symbol");
        }

        if (password !== repeatPassword) errors.push("Password does not match repeated password");

        return errors;
    }

    // Login validation
    function getLoginFormErrors(email, password) {
        let errors = [];
        if (!email) errors.push('Username is required');
        if (!password) errors.push('Password is required');
        return errors;
    }
});