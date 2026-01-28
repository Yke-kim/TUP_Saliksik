document.addEventListener("DOMContentLoaded", function () {
    // Inputs
    const searchInput = document.getElementById("search-bar-panelist");
    const filterYear = document.getElementById("filter-year");
    const filterStatus = document.getElementById("filter-status");
    const tableBody = document.getElementById("table-body");
    const pagination = document.getElementById("pagination");

    // Edit Form Logic
    const editFormBtn = document.getElementById("editFormBtn");
    const panelistSection = document.getElementById("panelist_section");
    const researchForm = document.getElementById("research_form");

    if (editFormBtn && panelistSection && researchForm) {
        editFormBtn.addEventListener("click", () => {
            panelistSection.style.display = "none";
            researchForm.style.display = "block";
        });
    }

    // Guard Clause
    if (!tableBody || !pagination || !searchInput) return;
    if (typeof window.initPaginationFor !== 'function') return;

    const normalize = (str) => String(str || '').toLowerCase().replace(/\s+/g, ' ').trim();

    // Filter Logic
    function filterFunc(row, searchValue) {
        // Get filter values, normalized and lowercased
        const yearValue = filterYear ? normalize(filterYear.value) : '';
        const statusValue = filterStatus ? normalize(filterStatus.value) : '';

        // Get data attributes, normalized and lowercased
        const datasetStatus = normalize(row.dataset.status);
        const datasetYear = normalize(row.dataset.year);

        const cells = row.querySelectorAll('td');
        if (cells.length < 3) return false; 

        // Get text content from relevant cells
        const nameText = normalize(cells[0].innerText);
        const expertiseText = normalize(cells[1].innerText);
        const usernameText = normalize(cells[2].innerText);

        // 1. Search (Checks Name, Expertise, or Username)
        const normalizedSearchValue = normalize(searchValue);
        const matchesSearch = !normalizedSearchValue || 
                              nameText.includes(normalizedSearchValue) || 
                              expertiseText.includes(normalizedSearchValue) || 
                              usernameText.includes(normalizedSearchValue);

        const matchesYear = !yearValue || datasetYear === yearValue;
        const matchesStatus = !statusValue || datasetStatus === statusValue;

        return matchesSearch && matchesYear && matchesStatus;
    }

    // Initialize Paginator
    const paginator = window.initPaginationFor(tableBody, {
        pagination: pagination,
        rowsPerPage: 5,
        search: searchInput,
        filterFunc: filterFunc
    });

    searchInput.addEventListener('input', () => paginator.filterAndPaginate());

    if (filterYear) filterYear.addEventListener('change', () => paginator.filterAndPaginate());
    if (filterStatus) filterStatus.addEventListener('change', () => paginator.filterAndPaginate());
});