$(document).ready(function() {
    // Product Yearly Hours/ Quantity Chart displayed in "machines/charts" view
    var canvasMachinesCharts = $("#machinesCharts");

    //There is no need to prefix the data with ".this" here, as this data is always populated as long as an entry is created
    const filteredData = {
        labels: filteredMachinesLabel,
        datasets: [{
            label: "Total Yearly Hours",
            borderWidth: 0,
            backgroundColor: "rgb(0, 105, 150)",
            minBarLength: 8,
        }, ],
    };

    var machinesCharts = new Chart(canvasMachinesCharts, {
        type: "bar",
        data: {
            labels: filteredMachinesLabel,
            datasets: [{
                    label: "Machines Age (Years)",
                    type: "line",
                    borderColor: "rgb(230,0,50)",
                    data: filteredMachinesAge,
                    fill: false,
                    yAxisID: "rightAxis",
                    lineTension: 0,
                },
                {
                    label: "Average Maintenance Cost",
                    type: "bar",
                    backgroundColor: "rgba(0,150,220,1.0)",
                    data: filteredMachinesAvgMaintenanceCost,
                    yAxisID: "leftAxis",
                },
            ],
        },
        options: {
            scales: {
                rightAxis: {
                    title: {
                        display: true,
                        text: "Machines Age (Years)",
                    },
                    type: "linear",
                    ticks: {
                        min: 0,
                        callback: function(tick) {
                            return tick.toLocaleString();
                        },
                    },
                    position: "right",
                },
                leftAxis: {
                    title: {
                        display: true,
                        text: "Average Maintenance Cost",
                    },
                    type: "linear",
                    position: "left",
                    ticks: {
                        min: 0,
                        callback: function(tick) {
                            return tick.toLocaleString();
                        },
                    },
                },
                x: {
                    ticks: {
                        autoSkip: false,
                        minRotation: 90,
                    },
                },
            },
            plugins: {
                title: {
                    display: true,
                    text: "Machines Age / Maintenance Cost Chart",
                    position: "top",
                },
                legend: {
                    display: true,
                    position: "bottom",
                },
            },
        },
    });
});