$(document).ready(function() {
    // Product Technologies Chart
    var canvasProductsTechnologies = $("#productsTechnology");

    // When we send empty arrays from PHP, Chart.js does not know how to interpret them, so they need to be explicitly
    //set with "this." to show the scope of the variables
    const technologyData = {
        labels: typeof productTechnologiesLabels === "undefined" ?
            this.productTechnologiesLabels : productTechnologiesLabels,
        datasets: typeof productTechnologiesData === "undefined" ?
            this.productTechnologiesData : productTechnologiesData,
    };

    var productTechnologyChart = new Chart(canvasProductsTechnologies, {
        type: "bar",
        data: technologyData,
        options: {
            tooltips: {
                titleFontSize: 14,
                bodyFontSize: 13,
                displayColors: false,
                xPadding: 15,
                yPadding: 10,
            },
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Booked Hours Overview for Selected Production Technologies",
                },
            },
            scales: {
                y: {
                    ticks: {
                        beginAtZero: true,
                        suggestedMin: 0,
                    },
                },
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

    // Product Yearly Hours Chart
    var canvasProductsYearlyHours = $("#productsYearlyHours");

    //There is no need to prefix the data with ".this" here, as this data is always populated as long as a product is created
    const yearlyHoursData = {
        labels: typeof productYearlyHoursLabels === "undefined" ?
            this.productYearlyHoursLabels : productYearlyHoursLabels,
        datasets: [{
            label: "Total Yearly Hours",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            data: typeof productYearlyHoursData === "undefined" ?
                this.productYearlyHoursData : productYearlyHoursData,
            minBarLength: 8,
        }, ],
    };

    var productYearlyHoursChart = new Chart(canvasProductsYearlyHours, {
        type: "bar",
        data: yearlyHoursData,
        options: {
            tooltips: {
                mode: "index",
                intersect: false,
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
                    }
                },
            },
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Total Yearly Hours",
                }
            },
            annotation: {
                annotations: [{
                    type: "box",
                    drawTime: "beforeDatasetsDraw",
                    yScaleID: "y-axis-0",
                    borderWidth: 1,
                    borderColor: "rgb(87, 87, 87)",
                    backgroundColor: "rgba(233, 233, 233, 0.1)",
                }, ],
            },
        },
    });

    // Product Quantities chart
    var canvasProductsQuantities = $("#productsQuantities");

    //There is no need to prefix the data with ".this" here, as this data is always populated as long as a product is created
    const quantitiesData = {
        labels: typeof productQuantitiesLabels === "undefined" ?
            this.productQuantitiesLabels : productQuantitiesLabels,
        datasets: [{
            label: "Total Quantity",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            data: typeof productQuantitiesData === "undefined" ?
                this.productQuantitiesData : productQuantitiesData,
            minBarLength: 8,
        }, ],
    };

    var productQuantitiesChart = new Chart(canvasProductsQuantities, {
        type: "bar",
        data: quantitiesData,
        options: {
            tooltips: {
                mode: "index",
                intersect: false,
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
                },
            },
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Total Quantity Overview for Tech-Matrix",
                }
            },
            annotation: {
                annotations: [{
                    type: "box",
                    drawTime: "beforeDatasetsDraw",
                    yScaleID: "y-axis-0",
                    borderWidth: 1,
                    borderColor: "rgb(87, 87, 87)",
                    backgroundColor: "rgba(233, 233, 233, 0.1)",
                }, ],
            },
        },
    });

    // Product Yearly Hours/ Quantity Chart displayed in "products/charts" view
    var canvasTechMatrixCharts = $("#techMatrixCharts");

    //There is no need to prefix the data with ".this" here, as this data is always populated as long as a product is created
    const filteredData = {
        labels: filteredProductsLabel,
        datasets: [{
            label: "Total Yearly Hours",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            minBarLength: 8,
        }, ],
    };

    var techMatrixCharts = new Chart(canvasTechMatrixCharts, {
        type: "bar",
        data: {
            labels: filteredProductsLabel,
            datasets: [{
                    label: "Total Hours per Tech-Matrix",
                    type: "line",
                    borderColor: "rgb(230,0,50)",
                    data: filteredProductsHours, //total hours per tech-matrix
                    fill: false,
                    yAxisID: "rightAxis",
                    lineTension: 0,
                },
                {
                    label: "Total Tech-Matrix Quantity",
                    type: "bar",
                    backgroundColor: "rgba(0,150,220,1.0)",
                    data: filteredProductsQuantities, //total quantity per tech-matrix
                    yAxisID: "leftAxis",
                },
            ],
        },
        options: {
            plugins: {
                title: {
                    display: false,
                    text: "Tech-Matrix Chart",
                },
                legend: {
                    display: true,
                    position: "bottom",
                    reverse: true
                }
            },
            scales: {
                leftAxis: {
                    title: {
                        display: true,
                        text: "Quantity",
                    },
                    type: "linear",
                    ticks: {
                        min: 0,
                        callback: function(tick) {
                            return tick.toLocaleString();
                        },
                    },
                    position: "left",
                },
                rightAxis: {
                    title: {
                        display: true,
                        text: "Hours",
                    },
                    type: "linear",
                    position: "right",
                    ticks: {
                        min: 0,
                    },
                },
                x: {
                    ticks: {
                        autoSkip: false,
                        maxRotation: 230,
                    },
                },
            },

        },
    });
});