document.addEventListener("DOMContentLoaded", () => {

    // UNIVERSAL CHECKBOX LOGIC (Rating Page & Admin Page)
    // This runs independently. It checks if the elements exist first.
    const proceedCheckbox = document.getElementById('proceed-checkbox');
    const submitBtn = document.getElementById('submit-btn');

    if (proceedCheckbox && submitBtn) {
        
        function toggleSubmitButton() {
            // CSS handles the gray color/cursor via :disabled selector
            submitBtn.disabled = !proceedCheckbox.checked;
        }

        // Run immediately to set initial state
        toggleSubmitButton();

        // Listen for changes
        proceedCheckbox.addEventListener('change', toggleSubmitButton);
    }

    // UNIVERSAL LIST LOGIC (Add Panelist Page)
    // This handles pages with a list of checkboxes (Expertise)
    const savePanelistBtn = document.getElementById('save-panelist-btn');
    const expertiseWrapper = document.querySelector('.expertise-list');

    if (savePanelistBtn && expertiseWrapper) {
        const checkboxes = expertiseWrapper.querySelectorAll('input[type="checkbox"]');

        function validateExpertise() {
            const count = Array.from(checkboxes).filter(c => c.checked).length;
            savePanelistBtn.disabled = count === 0;
        }

        checkboxes.forEach(box => box.addEventListener('change', validateExpertise));
        
        // Run once on load
        validateExpertise();
    }

    // PROPOSAL FORM SPECIFIC LOGIC
    // We only run this huge block if we are actually on the Proposal Page
    const proponentsWrapper = document.getElementById("proponents-wrapper");
    const facultyList = document.getElementById("faculty-list");

    if (proponentsWrapper && facultyList) {

        // --- UTILITY: rebuild datalist ---
        function rebuildFacultyList() {
            const selectedNames = Array.from(proponentsWrapper.querySelectorAll("input[name='research_proponents[]']"))
                .map(i => i.value.trim()).filter(v => v);

            facultyList.innerHTML = "";
            window.FACULTY_USERS.forEach(user => {
                if (!selectedNames.includes(user.name)) {
                    const option = document.createElement("option");
                    option.value = user.name;
                    option.dataset.sex = user.sex;
                    facultyList.appendChild(option);
                }
            });
        }

        // --- Auto-fill sex + prevent duplicates ---
        function setupProponentAutoFill(input) {
            input.addEventListener("input", () => {
                const value = input.value.trim();
                const group = input.closest(".proponent-group");
                const sexSelect = group.querySelector(".researcher-sex");
                const option = Array.from(facultyList.options).find(opt => opt.value === value);

                if (option) {
                    sexSelect.value = option.dataset.sex;
                    sexSelect.disabled = true;

                    let hiddenInput = group.querySelector('input[name="researcher_sex[]"][type="hidden"]');
                    if (!hiddenInput) {
                        hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'researcher_sex[]';
                        group.appendChild(hiddenInput);
                    }
                    hiddenInput.value = option.dataset.sex;
                    option.remove();
                } else {
                    sexSelect.disabled = false;
                    const hiddenInput = group.querySelector('input[name="researcher_sex[]"][type="hidden"]');
                    if (hiddenInput) hiddenInput.remove();
                }

                // Prevent duplicates
                const otherInputs = proponentsWrapper.querySelectorAll("input[name='research_proponents[]']");
                otherInputs.forEach(other => {
                    if (other !== input && other.value.trim() === value && value !== "") {
                        alert("This proponent has already been selected.");
                        input.value = "";
                        sexSelect.value = "";
                        const hiddenInput = group.querySelector('input[name="researcher_sex[]"][type="hidden"]');
                        if (hiddenInput) hiddenInput.remove();
                    }
                });
            });

            input.addEventListener("change", () => {
                if (!input.value.trim()) rebuildFacultyList();
            });
        }

        // --- Initialize existing inputs ---
        proponentsWrapper.querySelectorAll("input[name='research_proponents[]']").forEach(input => {
            setupProponentAutoFill(input);
        });

        // --- Add / Remove proponents ---
        function updateButtons() {
            const groups = proponentsWrapper.querySelectorAll(".proponent-group");
            groups.forEach((group, index) => {
                const addBtn = group.querySelector(".add-proponent");
                const removeBtn = group.querySelector(".remove-proponent");
                if (index === 0) {
                    if (addBtn) addBtn.style.display = "inline-block";
                    if (removeBtn) removeBtn.style.display = "none";
                } else {
                    if (addBtn) addBtn.style.display = "none";
                    if (removeBtn) removeBtn.style.display = "inline-block";
                }
            });
        }

        proponentsWrapper.addEventListener("click", (e) => {
            const target = e.target;
            if (target.classList.contains("add-proponent")) {
                const template = document.getElementById("proponent-template").content.cloneNode(true);
                const newGroup = template.querySelector(".proponent-group");

                newGroup.querySelector("input[name='research_proponents[]']").value = "";
                newGroup.querySelector(".researcher-category").value = window.ASSOCIATE_RESEARCHER_ID;
                const sexSelect = newGroup.querySelector(".researcher-sex");
                sexSelect.value = "";
                sexSelect.disabled = false;
                newGroup.querySelectorAll('input[type="hidden"][name="researcher_sex[]"]').forEach(h => h.remove());

                proponentsWrapper.appendChild(newGroup);
                setupProponentAutoFill(newGroup.querySelector("input[name='research_proponents[]']"));
                updateButtons();
                rebuildFacultyList();
                updateProjectLeaderAvailability();
            }

            if (target.classList.contains("remove-proponent")) {
                target.closest(".proponent-group").remove();
                rebuildFacultyList();
                updateProjectLeaderAvailability();
                updateButtons();
            }
        });

        updateButtons();

        // --- Project Leader Logic ---
        function updateProjectLeaderAvailability() {
            const selects = document.querySelectorAll('.researcher-category');
            let leaderSelectedCount = 0;
            selects.forEach(select => {
                if (Number(select.value) === Number(window.PROJECT_LEADER_ID)) leaderSelectedCount++;
            });
            selects.forEach(select => {
                const leaderOption = select.querySelector(`option[value="${window.PROJECT_LEADER_ID}"]`);
                if (leaderOption) {
                    leaderOption.disabled = leaderSelectedCount >= 1 && Number(select.value) !== Number(window.PROJECT_LEADER_ID);
                }
            });
            selects.forEach(select => {
                select.addEventListener('change', () => {
                    const selectedCount = Array.from(selects).filter(s => Number(s.value) === Number(window.PROJECT_LEADER_ID)).length;
                    if (selectedCount > 1) {
                        alert("There can only be ONE Project Leader.");
                        select.value = "";
                        updateProjectLeaderAvailability();
                    }
                });
            });
        }
        updateProjectLeaderAvailability();

        // --- Form Submission Logic (Draft vs Submit) ---
        const draftBtn = document.getElementById('draft-btn');
        const form = document.getElementById('form-proposal');
        let isDraft = false;

        draftBtn?.addEventListener('click', () => (isDraft = true));
        // Note: submitBtn listener is unnecessary here as default type="submit" works, 
        // but we keep the logic for isDraft = false.
        submitBtn?.addEventListener('click', () => (isDraft = false)); 

        function validateProjectLeader(e) {
            const selects = document.querySelectorAll('.researcher-category');
            const hasLeader = Array.from(selects).some(s => Number(s.value) === Number(window.PROJECT_LEADER_ID));
            if (!hasLeader) {
                e.preventDefault();
                showError("At least ONE Project Leader must be selected.");
                return false;
            }
            return true;
        }

        function validateDraft(e) {
            const title = form.querySelector("textarea[name='title']").value.trim();
            if (!title) {
                e.preventDefault();
                showError("Title is required when saving as Draft.");
                return false;
            }
            const groups = document.querySelectorAll(".proponent-group");
            if (groups.length === 0) {
                e.preventDefault();
                showError("At least one proponent is required for Draft.");
                return false;
            }
            for (let group of groups) {
                const name = group.querySelector("input[name='research_proponents[]']").value.trim();
                const category = group.querySelector("select[name='researcher_category_ids[]']").value;
                const sex = group.querySelector(".researcher-sex").value || group.querySelector('input[name="researcher_sex[]"]')?.value;
                if (!name || !category || !sex) {
                    e.preventDefault();
                    showError("Each proponent must have Name, Category, and Sex before saving Draft.");
                    return false;
                }
            }
            return true;
        }

        form?.addEventListener('submit', (e) => {
            if (isDraft) {
                const optionalFields = ["thematic-area", "description", "budget", "file1", "file1b", "file2", "file3", "proceed-checkbox"];
                optionalFields.forEach(id => {
                    const field = document.getElementById(id);
                    if (field) field.removeAttribute('required');
                });
                if (!validateDraft(e)) return;
            } else {
                // Double check Checkbox for Proposal form
                if (proceedCheckbox && !proceedCheckbox.checked) {
                    e.preventDefault();
                    alert('You must check "" before submitting your proposal.');
                }
                if (!validateProjectLeader(e)) return;
            }
        });
    }

    // COST INPUT FORMATTING
    const costInput = document.getElementById("budget");
    const MAX_VALUE = 999_999_999_999.99;

    if (costInput) {
        costInput.addEventListener("focus", function () {
            if (!this.value.startsWith("PHP")) this.value = "PHP " + this.value;
        });
        costInput.addEventListener("blur", function() {
            let clean = this.value.replace(/[PHP ,]/g, '');
            if (clean === "0" || clean === "" || this.value === "PHP ") {
                this.value = "";
                return;
            }
            let num = parseFloat(clean);
            if (!isNaN(num)) {
                this.value = "PHP " + num.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }
        });
        costInput.addEventListener("input", function(e) {
            let cursorPos = this.selectionStart;
            let originalLength = this.value.length;
            let rawValue = this.value.replace(/[₱,]/g, '');
            let filtered = rawValue.replace(/[^0-9.]/g, '');
            filtered = filtered.replace(/(\..*?)\..*/g, '$1'); 
            if (filtered.startsWith('.')) filtered = '0' + filtered;
            
            let numericValue = parseFloat(filtered) || 0;
            if (numericValue > MAX_VALUE) {
                this.value = this.dataset.lastValidValue || 'PHP ';
                return;
            }
            let [whole, decimal] = filtered.split('.');
            whole = whole.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            let formatted = 'PHP ' + whole + (decimal !== undefined ? '.' + decimal.slice(0, 2) : '');
            this.dataset.lastValidValue = formatted;
            this.value = formatted;
            let newLength = this.value.length;
            this.selectionStart = this.selectionEnd = cursorPos + (newLength - originalLength);
        });
        costInput.closest('form').addEventListener('submit', function() {
            costInput.value = costInput.value.replace(/[PHP,]/g, '');
        });
    }

    // POPUP LOGIC
    function showError(message) {
        const popup = document.getElementById("error-popup");
        if(popup) {
            const content = document.getElementById("error-popup-content");
            content.textContent = message;
            popup.style.display = "flex";
        }
    }

    const popup = document.getElementById("error-popup");
    const closeBtn = document.getElementById("error-popup-close");

    if (closeBtn) {
        closeBtn.addEventListener("click", () => {
            popup.style.display = "none";
        });
    }
    popup?.addEventListener("click", (e) => {
        if (e.target === popup) popup.style.display = "none";
    });

    // DURATION INPUT VALIDATION (Positive, Max 2 Digits)
    const durationInput = document.getElementById('duration_months');

    if (durationInput) {
        durationInput.addEventListener('input', () => {
            // Remove any non-digit characters
            durationInput.value = durationInput.value.replace(/[^0-9]/g, '');

            // Enforce max of 2 digits
            if (durationInput.value.length > 2) {
                durationInput.value = durationInput.value.slice(0, 2);
            }

            // Prevent 0 or empty or negative
            if (durationInput.value === "0" || durationInput.value.startsWith("0")) {
                durationInput.value = "";
            }
        });
    }

});