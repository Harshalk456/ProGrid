$(document).ready(function() {
    // Machines utilized hours chart
    var canvasUtilizedHours = $("#machinesUtilizedHours");

    const utilizedHoursData = {
        labels: machinesUtilizedHoursLabels,
        datasets: [{
            label: "Utilized Hours",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            minBarLength: 5,
            data: machinesUtilizedHoursData
        }],
    };

    var utilizedHoursChart = new Chart(canvasUtilizedHours, {
        type: "bar",
        data: utilizedHoursData,
        options: {
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Average Utilized Hours in percent",
                },
            },
            tooltips: {
                enabled: true,
                mode: 'single',
                callbacks: {
                    label: function(tooltipItems, data) {
                        return tooltipItems.yLabel + ' %';
                    }
                }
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

    // Machines age chart
    var canvasMachinesAge = $("#machinesAge");

    const ageData = {
        labels: machinesAgeLabels,
        datasets: [{
            label: "Machine Age in Years",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            minBarLength: 5,
            data: machinesAgeData
        }],
    };

    var machinesAgeChart = new Chart(canvasMachinesAge, {
        type: "bar",
        data: ageData,
        options: {
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Machines Age",
                }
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

    // Machines depereciation value chart
    var canvasMachinesDepreciationValue = $("#machinesDepreciationValue");

    const depreciationData = {
        labels: machinesDepreciationLabels,
        datasets: [{
            label: "Remaining Depreciation Value",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            minBarLength: 5,
            data: machinesDepreciationData
        }],
    };

    var machinesDepreciationChart = new Chart(canvasMachinesDepreciationValue, {
        type: "bar",
        data: depreciationData,
        options: {
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Remaining Depreciation Value",
                },
            },
            scales: {
                y: {
                    ticks: {
                        beginAtZero: true,
                        suggestedMin: 0,
                        callback: function(tick) {
                            return '€' + tick.toLocaleString();
                        }
                    },
                },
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
            }
        },
    });

    // Machines value chart
    var canvasMachinesCapexValue = $("#machinesCapexValue");

    const capexValueData = {
        labels: machinesCapexValueLabels,
        datasets: [{
            label: "Machines Capex Value",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            minBarLength: 5,
            data: machinesCapexValueData
        }],
    };

    var machinesValueChart = new Chart(canvasMachinesCapexValue, {
        type: "bar",
        data: capexValueData,
        options: {
            legend: { display: false },
            title: {
                display: true,
                text: "Machines CAPEX Value",
            },
            scales: {
                y: {
                    ticks: {
                        beginAtZero: true,
                        suggestedMin: 0,
                        callback: function(tick) {
                            return '€' + tick.toLocaleString();
                        }
                    },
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

    // Machines maintenance cost chart
    var canvasMachinesMaintenanceCost = $("#machinesMaintenanceValue");

    const maintenanceData = {
        labels: machinesMaintenanceLabels,
        datasets: [{
            label: "Machines Maintenance Value",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            minBarLength: 5,
            data: machinesMaintenanceData
        }],
    };

    var machinesMaintenanceChart = new Chart(canvasMachinesMaintenanceCost, {
        type: "bar",
        data: maintenanceData,
        options: {
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: "Machines Maintenance Value",
                },
            },
            scales: {
                y: {
                    ticks: {
                        beginAtZero: true,
                        suggestedMin: 0,
                        callback: function(tick) {
                            return '€' + tick.toLocaleString();
                        }
                    },
                },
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
});