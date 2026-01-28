document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search-bar-logged");
    const filterYear = document.getElementById("filter-year");
    const filterArea = document.getElementById("filter-area");
    const filterStatus = document.getElementById("filter-status");
    const tableBody = document.getElementById("table-body");
    const pagination = document.getElementById("pagination");

    // Filter Buttons
    const allBtn = document.getElementById("all-research");
    const ongoingBtn = document.getElementById("ongoing-research");
    const ongoingUpdateBtn = document.getElementById("ongoing-research-update");
    const completedBtn = document.getElementById("completed-research");

    if (!tableBody || !pagination) return;
    
    if (typeof window.initPaginationFor !== 'function') {
        console.error("Error: pagination.js not loaded. Please load it before research-filter-pagination.js");
        return;
    }

    let activeResearchFilter = 'all';

    function filterFunc(row, searchValue) {
        // 1. Search Bar
        if (searchValue) {
            const text = Array.from(row.cells).map(c => c?.innerText || '').join(' ').toLowerCase();
            if (!text.includes(searchValue)) return false;
        }

        // 2. Thematic Area Dropdown
        const areaValue = filterArea ? filterArea.value.toLowerCase().trim() : '';
        const rowArea = (row.dataset.thematic || '').toLowerCase(); 

        if (areaValue && !rowArea.includes(areaValue)) return false;

        const yearValue = filterYear ? filterYear.value.toLowerCase().trim() : '';
        const rowYear = (row.dataset.year || '').toLowerCase(); 

        if (yearValue && !rowYear.includes(yearValue)) return false;

        const statusValue = filterStatus ? filterStatus.value.toLowerCase().trim() : '';
        const rowStatusForDropdown = (row.dataset.researchStatus || '').toLowerCase(); 

        if (statusValue) {
            if (statusValue === 'ongoing') {
                if (!rowStatusForDropdown.includes('ongoing') || rowStatusForDropdown.includes('update')) {
                    return false;
                }
            } else if (statusValue === 'completed') {
                if (!rowStatusForDropdown.includes('completed')) {
                    return false;
                }
            }
        }

        // 3. Status Tabs
        const rowStatus = (row.dataset.researchStatus || '').toLowerCase(); 

        if (activeResearchFilter === 'ongoing') {
            return rowStatus.includes('ongoing') && !rowStatus.includes('update');
        }
        if (activeResearchFilter === 'ongoing-update') {
            return rowStatus.includes('update');
        }
        if (activeResearchFilter === 'completed') {
            return rowStatus.includes('completed');
        }

        return true;
    }

    const paginator = window.initPaginationFor(tableBody, {
        pagination: pagination,
        rowsPerPage: 5,
        search: searchInput,
        filterFunc: filterFunc
    });

    function setResearchFilter(type) {
        activeResearchFilter = type;

        if (allBtn) allBtn.classList.toggle('status-active', type === 'all');
        if (ongoingBtn) ongoingBtn.classList.toggle('status-active', type === 'ongoing');
        if (ongoingUpdateBtn) ongoingUpdateBtn.classList.toggle('status-active', type === 'ongoing-update');
        if (completedBtn) completedBtn.classList.toggle('status-active', type === 'completed');

        if (paginator) paginator.filterAndPaginate();
    }

    if (allBtn) allBtn.addEventListener('click', () => setResearchFilter('all'));
    if (ongoingBtn) ongoingBtn.addEventListener('click', () => setResearchFilter('ongoing'));
    if (ongoingUpdateBtn) ongoingUpdateBtn.addEventListener('click', () => setResearchFilter('ongoing-update'));
    if (completedBtn) completedBtn.addEventListener('click', () => setResearchFilter('completed'));

    if (filterArea) filterArea.addEventListener('change', () => paginator.filterAndPaginate());
    if (filterYear) filterYear.addEventListener('change', () => paginator.filterAndPaginate());
    if (filterStatus) filterStatus.addEventListener('change', () => paginator.filterAndPaginate());

    const preActiveBtn = document.querySelector('.research-filter-button.status-active');

    if (preActiveBtn) {
        let initialType = 'all';

        if (preActiveBtn.id === 'ongoing-research') {
            initialType = 'ongoing';
        } else if (preActiveBtn.id === 'ongoing-research-update') {
            initialType = 'ongoing-update';
        } else if (preActiveBtn.id === 'completed-research') {
            initialType = 'completed';
        }
        activeResearchFilter = initialType;
        if (paginator) {
            paginator.filterAndPaginate();
        }
    } else {
        setResearchFilter('all');
    }

    function reapplyStriping() {
        const visibleRows = Array.from(tableBody.rows).filter(r => r.style.display !== 'none');
        
        visibleRows.forEach((row, index) => {
            if (index % 2 === 1) {
                row.style.backgroundColor = "rgb(231, 229, 229)";
            } else {
                row.style.backgroundColor = "white";
            }
        });
    }

    const observer = new MutationObserver(() => {
        reapplyStriping();
    });

    observer.observe(tableBody, { 
        attributes: true, 
        attributeFilter: ['style'],
        subtree: true
    });

    reapplyStriping();
});