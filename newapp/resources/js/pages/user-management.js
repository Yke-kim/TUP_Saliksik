document.addEventListener("DOMContentLoaded", function () {
    const tableBody = document.getElementById("users-table-body");
    const searchInput = document.getElementById("search-bar-user");
    const filterStatus = document.getElementById("filter-status");
    const filterRole = document.getElementById("filter-role");
    
    const editFormBtn = document.getElementById('editFormBtn');
    const editFormBtnRegister = document.getElementById('editFormBtnReg');
    const panelistSection = document.getElementById('panelist_section');
    const panelistSectionRegister = document.getElementById('panelist_section_register');
    const researchForm = document.getElementById('research_form');
    const researchFormRegister = document.getElementById('research_form_register');

    if (editFormBtn && panelistSection && researchForm) {
        editFormBtn.addEventListener('click', function() {
            const isPanelistVisible = panelistSection.style.display !== 'none';
            panelistSection.style.display = isPanelistVisible ? 'block' : 'none';
            researchForm.style.display = isPanelistVisible ? 'block' : 'block';
            
            // Change button text
            editFormBtn.textContent = isPanelistVisible ? 'View Panelist Ratings' : 'Edit Form Details';
        });
    }

    if (editFormBtnRegister && panelistSectionRegister && researchFormRegister) {
        editFormBtnRegister.addEventListener('click', function() {
            // Toggle visibility of the table and the form
            const isPanelistVisibleRegister = panelistSectionRegister.style.display !== 'none';
            panelistSectionRegister.style.display = isPanelistVisibleRegister ? 'none' : 'flex';
            researchFormRegister.style.display = isPanelistVisibleRegister ? 'block' : 'none';
            
            // Change button text
            editFormBtnRegister.textContent = isPanelistVisibleRegister ? 'View User Accounts' : 'Create New Admin Account';
        });
    }

    if (!tableBody || !window.initPaginationFor) {
        console.warn("Table body or initPaginationFor function not found. Skipping table logic.");
        return;
    }

    /**
     * @param {HTMLElement} row
     * @param {string} searchValue 
     * @returns {boolean}
     */
    function filterFunc(row, searchValue) {
        // The innerText of the whole row for general search (name, email, college)
        const text = row.innerText.toLowerCase(); 

        // Get Filter Values (lower cased)
        const statusVal = filterStatus ? filterStatus.value.toLowerCase() : '';
        const roleVal = filterRole ? filterRole.value.toLowerCase() : '';

        // Get Row Data from specific cells
        const roleCell = row.cells[3]?.innerText.toLowerCase() || '';
        const statusCell = row.cells[5]?.innerText.toLowerCase() || '';

        // Check for matches
        const matchSearch = !searchValue || text.includes(searchValue);
        const matchStatus = !statusVal || statusCell.includes(statusVal);
        const matchRole = !filterRole || !roleVal || roleCell.includes(roleVal);

        return matchSearch && matchStatus && matchRole;
    }

    const paginator = window.initPaginationFor(tableBody, {
        pagination: document.getElementById('pagination'),
        search: searchInput,
        rowsPerPage: 10,
        filterFunc: filterFunc
    });

    if(filterStatus) filterStatus.addEventListener('change', () => paginator.filterAndPaginate());
    if(filterRole) filterRole.addEventListener('change', () => paginator.filterAndPaginate());

});

