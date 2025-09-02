<?php
/* @var $this PlantKpiController */
/* @var (see controller) */

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Value Chain</h1>
One can assign a plant selector string as filter-Parameter.

<div>
    <canvas id="valuechain" width="1200" height="1000"></canvas>
</div>

<?php
    $plants = Plants::filterColumn($_GET['filter'] ?? 'all', 'id');
    $names = [];
    foreach ($plants as $p) {
        $names[] = "'".Plants::model()->findByPk($p)->name."'";
    }
?>
<script>
    // render the breakfown of the factories 
    var ctx = $("#valuechain");
    var chart = new Chart(ctx, {
        type: 'bar', 
        data: {
            // we must render as many labels as we have data rows in each dataset
            labels: [<?php echo implode(",", $names);?>],
            datasets: [
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 193, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"Engineering"},
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 194, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"Machining"},
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 195, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"Assembly"},
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 196, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"Surface Treatment"},
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 197, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"Warehousing"},
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 198, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"Testing"},
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 199, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"On-Site Construction"},
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 200, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"Material and Subcontracting"},
                {data:[<?php echo implode(",", PlantKpi::getKpiAggregationGroup('sum', 201, $plants, Pmp::lastYear, 0, 'plants'));?>], label:"Other"}
            ],
        },
        options: {
            plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			},
            scales: {
                x: {
                    stacked: true,
                    max:1,
                },
                y: {
                    stacked: true,
                }
            },
        }
    });
</script>