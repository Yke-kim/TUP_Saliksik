(function () {
    // Helper: Create a button element
    function createButton(text, opts = {}) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = text;
        btn.className = 'pagination-btn'; 
        if (opts.class) btn.classList.add(opts.class);
        if (opts.disabled) {
            btn.disabled = true;
            btn.classList.add('disabled');
        }
        if (opts.onClick) btn.addEventListener('click', opts.onClick);
        return btn;
    }

    // Main Function: Initialize Pagination
    function initPaginationFor(tableBody, opts = {}) {
        if (!tableBody) return null;

        // 1. Locate the pagination container
        const pagination = opts.pagination || 
                           document.getElementById('pagination') || 
                           tableBody.closest('.card')?.querySelector('.pagination') ||
                           document.getElementById(tableBody.dataset.paginationId);

        if (!pagination) {
            console.warn('Pagination container not found for table:', tableBody);
            return null;
        }

        // 2. Settings
        const rowsPerPage = opts.rowsPerPage || parseInt(tableBody.dataset.rowsPerPage) || 10;
        const allRows = Array.from(tableBody.getElementsByTagName('tr'));
        let matchedRows = [...allRows];
        let currentPage = 1;

        // Check if this table uses grouping
        // The table must have data-group-by="attributeName" (e.g. data-group-by="thematic")
        // And rows must have data-thematic="Value"
        const groupBy = tableBody.dataset.groupBy; 

        // 3. Render the specific page
        function displayPage(page) {
            const pageCount = Math.ceil(matchedRows.length / rowsPerPage) || 1;
            currentPage = Math.max(1, Math.min(page, pageCount));

            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            // Hide all rows first
            allRows.forEach(row => row.style.display = 'none');

            // Show only the rows for this page
            const rowsToShow = matchedRows.slice(start, end);
            
            rowsToShow.forEach((row, index) => {
                row.style.display = 'table-row';
                
                // Handle Grouping Visuals (Simulate rowspan)
                if (groupBy) {
                    handleRowGrouping(row, index, rowsToShow);
                }
            });

            updatePaginationUI(pageCount);
        }

        // Helper: Visually hide duplicate group labels on the current page
        function handleRowGrouping(row, index, visibleRows) {
            const cell = row.cells[0]; // Assuming group label is ALWAYS the first column
            if (!cell) return;

            // Reset visibility first (in case it was hidden before)
            cell.style.visibility = 'visible';
            cell.style.borderTop = ''; // Restore border if needed

            // If it's the first row of the PAGE, it must ALWAYS be visible.
            if (index === 0) return;

            // Compare with previous visible row
            const prevRow = visibleRows[index - 1];
            
            // Get the value from data attribute (safer) or innerText
            const currentVal = row.dataset[groupBy] || cell.innerText.trim();
            const prevVal = prevRow.dataset[groupBy] || prevRow.cells[0].innerText.trim();

            if (currentVal === prevVal) {
                // It's a duplicate of the row above it ON THIS PAGE.
                // Hide the text to look like it is grouped.
                cell.style.visibility = 'hidden'; 
                // Optional: Remove top border to make it look merged
                cell.style.borderTop = 'none'; 
            }
        }

        // 4. Update the Buttons
        function updatePaginationUI(pageCount) {
            pagination.innerHTML = ''; 

            if (pageCount <= 1 && matchedRows.length > 0) return; 

            // PREV
            pagination.appendChild(createButton('«', {
                disabled: currentPage === 1,
                onClick: () => displayPage(currentPage - 1)
            }));

            // Numbers (Simple logic)
            // If pages > 10, you might want to slice this loop
            let startPage = Math.max(1, currentPage - 2);
            let endPage = Math.min(pageCount, currentPage + 2);
            
            // Adjust to always show 5 buttons if possible
            if (endPage - startPage < 4) {
                if (startPage === 1) endPage = Math.min(pageCount, startPage + 4);
                else if (endPage === pageCount) startPage = Math.max(1, endPage - 4);
            }

            if(startPage > 1) {
                 pagination.appendChild(createButton(1, { onClick: () => displayPage(1) }));
                 if(startPage > 2) pagination.appendChild(document.createTextNode('...'));
            }

            for (let i = startPage; i <= endPage; i++) {
                pagination.appendChild(createButton(i, {
                    class: i === currentPage ? 'active' : '',
                    onClick: () => displayPage(i)
                }));
            }

            if(endPage < pageCount) {
                 if(endPage < pageCount - 1) pagination.appendChild(document.createTextNode('...'));
                 pagination.appendChild(createButton(pageCount, { onClick: () => displayPage(pageCount) }));
            }

            // NEXT
            pagination.appendChild(createButton('»', {
                disabled: currentPage === pageCount,
                onClick: () => displayPage(currentPage + 1)
            }));
        }

        // 5. Main Filter Function
        function filterAndPaginate() {
            const searchInput = opts.search;
            const searchValue = searchInput ? searchInput.value.toLowerCase().trim() : '';

            matchedRows = allRows.filter(row => {
                if (opts.filterFunc) return opts.filterFunc(row, searchValue);
                return row.innerText.toLowerCase().includes(searchValue);
            });

            displayPage(1);
        }

        if (opts.search) opts.search.addEventListener('keyup', filterAndPaginate);

        // Initial Run
        filterAndPaginate();

        return { filterAndPaginate, displayPage };
    }

    window.initPaginationFor = initPaginationFor;
})();