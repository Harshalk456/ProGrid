$(document).ready(function() {
    // Product Technologies Chart
    var canvasProductsTechnologies = $("#productTechnologyChart");

    // When we send empty arrays from PHP, Chart.js does not know how to interpret them, so they need to be explicitly
    //set with "this." to show the scope of the variables
    const technologyData = {
        labels: typeof productionTechnologyLabels === "undefined" ?
            this.productionTechnologyLabels : productionTechnologyLabels,
        datasets: typeof productionTechnologyDatasets === "undefined" ?
            this.productionTechnologyDatasets : productionTechnologyDatasets,
    };

    var productTechnologyChart = new Chart(canvasProductsTechnologies, {
        type: "bar",
        data: technologyData,
        options: {
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Booked Hours Overview for Selected Production Technologies",
                }
            },
            tooltips: {
                titleFontSize: 14,
                bodyFontSize: 13,
                displayColors: false,
                xPadding: 15,
                yPadding: 10,
            },

            scales: {
                y: {
                    ticks: {
                        beginAtZero: true,
                        suggestedMin: 0,
                    },
                }
            },
            annotation: {
                annotations: [{
                    drawTime: "beforeDatasetsDraw",
                    yScaleID: "y-axis-0",
                    borderWidth: 1,
                    borderColor: "rgb(87, 87, 87)",
                    backgroundColor: "rgba(233, 233, 233, 0.1)",
                }, ],
            },
        },
    });
});