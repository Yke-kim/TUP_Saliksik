document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".form-btn");
    const sections = document.querySelectorAll(".rp-form-section");
    const chartInstances = {};

    const savedSection = localStorage.getItem("activeSection");
    let activeSectionId = savedSection || "research_summary"; // Default to summary

    function fixCanvasResolution(canvas) {
        const scale = window.devicePixelRatio || 1;
        canvas.width = canvas.clientWidth * scale;
        canvas.height = canvas.clientHeight * scale;
        const ctx = canvas.getContext("2d");
        ctx.setTransform(1, 0, 0, 1, 0, 0); // reset transform
        ctx.scale(scale, scale);
        return ctx;
    }

    function showSection(id) {
        sections.forEach(s => s.style.display = 'none');
        buttons.forEach(b => {
            b.classList.remove('rp-btn-active');
            b.setAttribute('aria-selected', 'false');
            b.classList.add('rp-btn-ghost');
        });

        const target = document.getElementById(id);
        const btn = document.querySelector(`.form-btn[data-section="${id}"]`);
        
        if (target && btn) {
            target.style.display = 'block';
            btn.classList.remove('rp-btn-ghost');
            btn.classList.add('rp-btn-active');
            btn.setAttribute('aria-selected', 'true');
            localStorage.setItem("activeSection", id);

            // Initialize chart for this section if not already
            initChartForSection(id);
        }
    }

    function initChartForSection(sectionId) {
        if (chartInstances[sectionId]) return; // already created

        let canvas, ctx, chartConfig;

        switch(sectionId) {

            case "research_summary":
                canvas = document.getElementById("researchSummaryCampusChart");
                if (!canvas || !window.SUMMARY_LABELS) return; 
                ctx = fixCanvasResolution(canvas);

                chartConfig = {
                    type: 'bar',
                    data: {
                        labels: window.SUMMARY_LABELS, // College Names
                        datasets: [
                            { 
                                label: "Proposed",     
                                data: window.SUMMARY_PROPOSED,     
                                backgroundColor: "#3498db" 
                            },
                            { 
                                label: "Ongoing",      
                                data: window.SUMMARY_ONGOING,      
                                backgroundColor: "#f1c40f" 
                            },
                            { 
                                label: "Completed",    
                                data: window.SUMMARY_COMPLETED,    
                                backgroundColor: "#8e44ad" 
                            },
                            { 
                                label: "Reconsidered", 
                                data: window.SUMMARY_RECONSIDERED, 
                                backgroundColor: "#e74c3c" 
                            }
                        ]
                    },
                    options: { 
                        responsive: true, 
                        plugins: { 
                            legend: { position: "top" },
                            title: { display: true, text: 'Research Status by College' }
                        }, 
                        scales: { y: { beginAtZero: true } } 
                    }
                };
                break;

            case "research_submission":
                canvas = document.getElementById("proposalSubmissionReport");
                if (!canvas) return;
                ctx = fixCanvasResolution(canvas);
                chartConfig = {
                    type: 'pie',
                    data: { labels: window.PROPOSAL_LABELS, datasets: [{ data: window.PROPOSAL_COUNTS, backgroundColor: ['#c41f3b','#888','yellow','blue', '#9966FF'] }] },
                    options: { responsive: true, plugins: { legend: { position: 'top' } } }
                };
                break;

            case "research_progress":
                canvas = document.getElementById("researchProgressReport");
                if (!canvas) return;
                ctx = fixCanvasResolution(canvas);
                chartConfig = {
                    type: 'pie',
                    data: { labels: window.PROGRESS_LABELS, datasets: [{ data: window.PROGRESS_COUNTS, backgroundColor: ['#888','#c41f3b','yellow', '#36A2EB', '#4BC0C0'] }] },
                    options: { responsive: true, plugins: { legend: { position: 'top' } } }
                };
                break;

            case "research_thematic_area":
                canvas = document.getElementById("researchThematicAreasReport");
                if (!canvas) return;
                ctx = fixCanvasResolution(canvas);

                const backgroundColors = window.THEMATIC_LABELS ? window.THEMATIC_LABELS.map((_, i) => `hsl(${i * 45 % 360}, 70%, 55%)`) : [];
                
                chartConfig = {
                    type: 'bar',
                    data: {
                        labels: window.THEMATIC_LABELS,
                        datasets: [{
                            label: 'Number of Research',
                            data: window.THEMATIC_COUNTS,
                            backgroundColor: backgroundColors,
                        }]
                    },
                    options: {
                        indexAxis: 'y',  // horizontal bar
                        responsive: true,
                        maintainAspectRatio: false, // let height/width control size
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) { 
                                        return value.toString(); 
                                    }
                                }
                            },
                            y: {
                                ticks: {
                                    autoSkip: false, // show all thematic area labels
                                    maxRotation: 0,  // don't rotate labels
                                    minRotation: 0
                                }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                };
                break;

            case "researchers":
                canvas = document.getElementById("researchersReport");
                if (!canvas) return;
                ctx = fixCanvasResolution(canvas);
                chartConfig = {
                    type: 'pie',
                    data: { labels: window.RESEARCHER_SEX_LABELS, datasets: [{ data: window.RESEARCHER_SEX_COUNTS, backgroundColor: ['#ff69b4 ', '#3498db'] }] },
                    options: { responsive: true, plugins: { legend: { position: 'top' }, tooltip: { callbacks: { label: ctx => `${ctx.label}: ${ctx.raw}` } } } }
                };
                break;

            default: return;
        }

        if (chartConfig) {
            chartInstances[sectionId] = new Chart(ctx, chartConfig);
        }
    }

    // Initialize first section
    showSection(activeSectionId);

    buttons.forEach(button => {
        button.addEventListener("click", () => showSection(button.dataset.section));
    });

    if (window.initPaginationFor) {
      
      /**
       * Initializes pagination and attaches the row-display dropdown listener for a specific table.
       * * @param {string} tbodyId - The ID of the table's tbody element (e.g., 'report-table-summary').
       * @param {string} pagId - The ID of the pagination container element (e.g., 'pagination-summary').
       * @param {number} defaultRows - The initial number of rows to display.
       */
      const initReportPagination = (tbodyId, pagId, defaultRows = 10) => {
        const tbody = document.getElementById(tbodyId);
        const pag = document.getElementById(pagId);
        
        if (tbody && pag) {
            // Find the dropdown using the shared class name and data-target-id attribute
            const dropdown = document.querySelector(`.rows-per-page-select[data-target-id="${tbodyId}"]`);
            
            let initialRows = defaultRows;
            if (dropdown) {
                // Use the selected value from the dropdown for initial load
                initialRows = parseInt(dropdown.value) || initialRows; 

                // Attach the change event listener to the dropdown
                dropdown.addEventListener('change', function() {
                    const newRowsPerPage = parseInt(this.value);
                    
                    // Re-initialize pagination with the new value, resetting to page 1
                    window.initPaginationFor(tbody, { 
                        pagination: pag, 
                        rowsPerPage: newRowsPerPage,
                        currentPage: 1 
                    });
                    
                    // Update the data attribute on the table body 
                    tbody.setAttribute('data-rows-per-page', newRowsPerPage); 
                });
            }

            // Initial pagination setup
            window.initPaginationFor(tbody, { 
                pagination: pag, 
                rowsPerPage: initialRows 
            });
        }
      };

      // Initialize all paginated sections
      initReportPagination('report-table-summary', 'pagination-summary', 10);
      initReportPagination('report-table-submission', 'pagination-submission', 10);
      initReportPagination('report-table-progress', 'pagination-progress', 10);
      initReportPagination('report-table-researchers', 'pagination-researchers', 10);
      
    } else {
        console.error("Pagination library not loaded (window.initPaginationFor is missing).");
    }

    const filterYear = document.getElementById('year');
    const statusFilters = document.querySelectorAll(
        '#filter-proposal-status, #filter-research-status, #filter-area, #filter-sex'
    );

    function resetFilters() {
        statusFilters.forEach(select => {
            select.value = "";
        });
    }

    function getActiveSection() {
        const urlParams = new URLSearchParams(window.location.search);
        let activeSection = urlParams.get('section');
        if (!activeSection) {
            const visibleSection = document.querySelector('.rp-form-section:not([style*="display: none"])');
            if (visibleSection) {
                activeSection = visibleSection.id;
            }
        }
        return activeSection || 'research_summary';
    }

    function applyFilter() {
        const year = filterYear.value;
        const activeSection = getActiveSection();
        
        let url = `${window.location.pathname}?year=${year}&section=${activeSection}`;

        statusFilters.forEach(select => {
            if (select.value) {
                url += `&${select.name}=${select.value}`;
            }
        });
        
        window.location.href = url;
    }

    statusFilters.forEach(select => {
        select.addEventListener('change', applyFilter);
    });
    
    const urlParams = new URLSearchParams(window.location.search);
    statusFilters.forEach(select => {
        const paramName = select.name;
        const paramValue = urlParams.get(paramName);
        if (paramValue) {
            select.value = paramValue;
        } else {
            select.value = ""; 
        }
    });

    // 3. Handle the main section buttons (Section Switching)
    document.querySelectorAll('.form-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); 

            resetFilters();
            
            const year = filterYear.value;
            const section = this.getAttribute('data-section');
            
            let url = `${window.location.pathname}?year=${year}&section=${section}`;
            
            window.location.href = url;
        });
    });
});