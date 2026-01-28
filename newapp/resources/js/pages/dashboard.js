document.addEventListener("DOMContentLoaded", () => {

    const proposalCanvas = document.getElementById("proposalSummary");
    if (proposalCanvas && window.PROPOSAL_STATUS) {

        const ctx1 = proposalCanvas.getContext("2d");

        const colleges = Object.keys(window.PROPOSAL_STATUS);

        const chartConfig1 = {
            type: 'bar',
            data: {
                labels: colleges,
                datasets: [
                    { label: "Proposed",     data: colleges.map(c => window.PROPOSAL_STATUS[c].proposed),     backgroundColor: "#3498db" },
                    { label: "In Evaluation",data: colleges.map(c => window.PROPOSAL_STATUS[c].in_evaluation),backgroundColor: "#58db34ff" },
                    { label: "Approved",     data: colleges.map(c => window.PROPOSAL_STATUS[c].approved),     backgroundColor: "#f1c40f" },
                    { label: "Reconsidered", data: colleges.map(c => window.PROPOSAL_STATUS[c].reconsidered), backgroundColor: "#e74c3c" }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: "top" } },
                scales: { y: { beginAtZero: true } }
            }
        };

        new Chart(ctx1, chartConfig1);
    }

    const facultyCanvas = document.getElementById("facultyUserChart");
    if (facultyCanvas) {
        const ctx2 = facultyCanvas.getContext("2d");

        const maleCount = Number(window.MALE_COUNT ?? 0);
        const femaleCount = Number(window.FEMALE_COUNT ?? 0);

        const centerTextPlugin = {
            id: "centerText",
            afterDraw(chart) {
                if (!chart.chartArea) return;

                const { ctx, chartArea } = chart;
                
                // Calculate visible total
                const visibleTotal = chart.data.datasets[0].data.reduce((sum, value, index) => {
                    const isVisible = chart.getDataVisibility(index);
                    return isVisible ? sum + value : sum;
                }, 0);

                const centerX = (chartArea.left + chartArea.right) / 2;
                const centerY = (chartArea.top + chartArea.bottom) / 2;

                ctx.save();
                
                // --- BIGGER FONT ---
                ctx.font = "bold 30px sans-serif"; 
                
                ctx.textAlign = "center";
                ctx.textBaseline = "middle";
                ctx.fillStyle = "#333";
                
                const label = "Total: ";
                const textValue = visibleTotal.toString();

                const labelWidth = ctx.measureText(label).width;
                const valueWidth = ctx.measureText(textValue).width;

                ctx.textAlign = "left";
                const startX = centerX - (labelWidth + valueWidth) / 2;

                ctx.fillText(label, startX, centerY);
                ctx.fillText(textValue, startX + labelWidth, centerY);
                
                ctx.restore();
            }
        };

        new Chart(ctx2, {
            type: "doughnut",
            data: {
                labels: ["Female", "Male"],
                datasets: [{
                    label: "Faculty Users",
                    data: [femaleCount, maleCount],
                    backgroundColor: ["#ff69b4", "#3498db"],
                    hoverOffset: 30
                }]
            },
            options: {
                responsive: true,
                
                // --- IMPORTANT: Allows CSS to control height ---
                maintainAspectRatio: false, 
                
                cutout: "60%",
                plugins: { 
                    legend: { 
                        position: "left",
                        labels: {
                            font: {
                                size: 14 // Bigger legend text
                            },
                            usePointStyle: true,
                            boxWidth: 15
                        }
                    } 
                }
            },
            plugins: [centerTextPlugin]
        });
    }

    const collegeCanvas = document.getElementById("collegeUserChart");
    if (collegeCanvas && window.USERS_PER_COLLEGE) {
        const ctx = collegeCanvas.getContext("2d");

        const labels = Object.keys(window.USERS_PER_COLLEGE);
        const data = Object.values(window.USERS_PER_COLLEGE).map(v => v ?? 0);

        const centerTextPlugin = {
            id: "centerText",
            afterDraw(chart) {
                if (!chart.chartArea) return;

                const { ctx, chartArea } = chart;

                const visibleTotal = chart.data.datasets[0].data.reduce((sum, value, index) => {
                    const isVisible = chart.getDataVisibility(index); 
                    return isVisible ? sum + value : sum;
                }, 0);

                const centerX = (chartArea.left + chartArea.right) / 2;
                const centerY = (chartArea.top + chartArea.bottom) / 2;

                ctx.save();
                
                ctx.font = "bold 25px sans-serif"; 
                
                ctx.textBaseline = "middle";
                ctx.fillStyle = "#333";

                const label = "Total: ";
                const textValue = visibleTotal.toString();

                const labelWidth = ctx.measureText(label).width;
                const valueWidth = ctx.measureText(textValue).width;

                ctx.textAlign = "left";
                const startX = centerX - (labelWidth + valueWidth) / 2;

                ctx.fillText(label, startX, centerY);
                ctx.fillText(textValue, startX + labelWidth, centerY);

                ctx.restore();
            }
        };

        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: labels,
                datasets: [{
                    label: "Users per College",
                    data: data,
                    backgroundColor: [
                        "#3498db", "#ff69b4", "#f1c40f", "#2ecc71",
                        "#e74c3c", "#9b59b6", "#1abc9c", "#e67e22"
                    ],
                    hoverOffset: 30 // Increased hover effect
                }]
            },
            options: {
                responsive: true,
                
                // THIS IS KEY: Allows the chart to stretch to the CSS height
                maintainAspectRatio: false, 

                cutout: "60%", // Made the hole slightly bigger
                layout: {
                    padding: 20
                },
                plugins: {
                    legend: {
                        position: "left",
                        labels: {
                            usePointStyle: true,
                            boxWidth: 15,
                            font: {
                                size: 14 // Make legend text bigger too
                            }
                        }
                    }
                }
            },
            plugins: [centerTextPlugin]
        });
    }

    const researchProgressReportUserCanvas = document.getElementById("researchProgressReportUser");
    if (researchProgressReportUserCanvas && window.PROGRESS_LABELS_USER && window.PROGRESS_COUNTS_USER) {

        const ctx4 = researchProgressReportUserCanvas.getContext("2d");

        const dynamicColors = [
            '#c41f3b',
            '#888',
            'yellow',
            'blue', 
            '#9966FF'
        ];

        const progressChart = {
            type: 'pie',
            data: { 
                labels: window.PROGRESS_LABELS_USER, 
                datasets: [{ 
                    data: window.PROGRESS_COUNTS_USER, 
                    backgroundColor: dynamicColors.slice(0, window.PROGRESS_LABELS_USER.length),
                    hoverBorderColor: '#ffffff',
                    hoverBorderWidth: 4,
                }] 
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { 
                    legend: { 
                        position: 'top' 
                    },
                } 
            }
        };
        
        new Chart(ctx4, progressChart);
    }

});
