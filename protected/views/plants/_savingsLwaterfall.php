<?php
// Render the saving waterfall diagram: we need three parameters
//    $doi (array with key-values) for the bars
//    $offset (offset of the bars) to show them as waterfall
// 	  $saving_target the target area based on target savings
?>

<div width="40%">
  <canvas id="LxWaterfall" width="200" height="100" ></canvas>
</div>

<script>
    var customTooltip = { callbacks: { label: function(tooltipItem, data) {
        return data.datasets[tooltipItem.datasetIndex].label + ": " + Math.round(tooltipItem.yLabel).toLocaleString();
    }}};   

	// let's have the same data in another diagram
	var ctx = $('#LxWaterfall');

	const data = {
		labels: <?php echo json_encode(array_keys($doi));?>,
		datasets: [
			{
				label: '',
				data: <?php echo json_encode(array_values($offset)); ?>,
				backgroundColor: '#0000',
				stack: 'stack 1'
			},
			{
				label: 'Savings',
				data: <?php echo json_encode(array_values($doi)); ?>,
				backgroundColor: ['rgb(228,245,208)','rgb(202,235,161)','rgb(175,225,114)','rgb(120,185,40)','rgb(90,139,30)','rgb(60,93,20)'],
				stack: 'stack 1'
			},
			{
				type: 'line',
				label: 'saving target',
				data: <?php echo json_encode(array_fill(0,6, $saving_target)); ?>,
				backgroundColor: 'rgb(255,255,255)',
				borderColor: 'rgb(255, 0, 0)',
				borderWidth: 2,
				pointRadius: 0,
				fill: '-1'
			},
			{
				type: 'line',
				label: 'achievement last year',
				data: <?php echo json_encode(array_fill(0,6, $saving_achievement ?? 0)); ?>,
				backgroundColor: 'rgb(255,255,255)',
				borderColor: 'rgb(0, 255, 0)',
				borderWidth: 2,
				pointRadius: 0,
				fill: '-1'
			},

		],
	};
	
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bar',
		// The data for our dataset
		data: data,
		// Configuration options go here
		options: {
			plugins: {
				legend: { 
					display: true,
					position: 'bottom',
				},
				title: {
					display: true,
					text: 'Savings on Degree-of-Implementation'
				}
			},
			scales: {
				y: {
					ticks: {
						diplay: true,
                        callback: function(tick) {
                            return '€' + tick.toLocaleString();
                        }
                    },
				},
			}
		}
	});
</script>