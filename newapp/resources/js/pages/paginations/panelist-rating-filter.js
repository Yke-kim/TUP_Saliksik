document.addEventListener("DOMContentLoaded", function() {
    // 1. Get DOM Elements
    const searchInput = document.getElementById("search-bar-ratings"); // Search input
    const filterYear = document.getElementById("filter-year"); // Year filter
    const tableBody = document.getElementById("table-body");
    const pagination = document.getElementById("pagination");

    if (!tableBody || !window.initPaginationFor || !searchInput) return;

    // Utility function for consistent string handling
    function normalize(s) { 
        return String(s || '').toLowerCase().trim(); 
    }

    /**
     * @param {HTMLElement} row 
     * @returns {boolean} 
     */
    function filterFunc(row) {

        const normalizedSearchValue = normalize(searchInput.value);
        const yearValue = filterYear ? normalize(filterYear.value) : '';

        const cells = row.querySelectorAll('td');
        if (cells.length === 1 && cells[0].hasAttribute('colspan')) {
            return false;
        }

        if (cells.length < 2) return false;

        const titleText = normalize(cells[0].innerText);
        const proponentText = normalize(cells[1].innerText);
        
        const rowYear = normalize(row.dataset.year);

        const matchesSearch = !normalizedSearchValue || 
                              titleText.includes(normalizedSearchValue) || 
                              proponentText.includes(normalizedSearchValue);

        const matchesYear = !yearValue || rowYear === yearValue;

        return matchesSearch && matchesYear;
    }

    if (window.initPaginationFor) {
        const paginator = window.initPaginationFor(tableBody, {
            pagination: pagination,
            rowsPerPage: 5,
            filterFunc: filterFunc 
        });

        const updateTable = () => {
            paginator.filterAndPaginate();
        };

        searchInput.addEventListener("input", updateTable);
        if (filterYear) filterYear.addEventListener("change", updateTable);

        updateTable();
    }
});