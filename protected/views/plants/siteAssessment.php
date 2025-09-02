<?php
/* @var $this ProjectsController */
/* @var $model Plants */

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

$this->breadcrumbs = [
    'Plants' => ['index'],
    $model->name => ['view', 'id' => $model->id],
    'Site Assessment',
]; ?>

<div class="row-fluid">
    <div class="span4">
        <?php $this->widget('bootstrap.widgets.TbBreadcrumbs', ['links' => $this->breadcrumbs]); 
           $this->breadcrumbs = null;
        ?>
    </div>
    <div class="pull-right">
    <?php $this->widget('bootstrap.widgets.TbButtonGroup', [
        'size' => 'small', // null, 'large', 'small' or 'mini'
        'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttons' => [
            ['label' => 'Lean', 'url' => ['plants/lean', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Digi', 'url' => ['plants/digi', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Usecases', 'url' => ['plants/usecasesDashboard', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Automation', 'url' => ['plants/automationDashboard', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Charter', 'url' => ['plants/sitecharter', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Advanced', 'url' => ['plants/sitecharter2', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])], 
            ['label' => 'Assessment', 'url' => ['plants/siteAssessment', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled'], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])],
            ['label' => 'Machine', 'url' => ['plants/machineParkOverview', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Product', 'url' => ['plants/productsOverview', 'id' => $model->id], 'htmlOptions' => []] ,
        ],
    ]);?>
    </div>
</div>

<?php
$filter = $_GET['filter'] ?? "all";
$year = $_GET['year'] ?? Pmp::lastYear;
?>

<div class="row-fluid">
	<div class="span6">
    <h1><?php echo Pmp::getPlantsIconImg($model->id)." $model->name <small>Site Assessment $year</small></h1>"; ?> 
	</div>
	<div class="pull-right">
        <?php $this->widget('bootstrap.widgets.TbButtonGroup', array(
            'size' => 'small', // null, 'large', 'small' or 'mini'
            'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => array(
                array('label' => 'Editor', 'url' => array('plantKpi/siteEdit2', 'plants_id' => $model->id), 'visible' => UserIdentity::hasRole('preview')), 
            ),
        ));?>
		<?php $this->widget('ytk.ytkminipager', array(
            'model' => 'Plants',
            'filter' => 'active=1 AND orga_level_id='.Plants::plant,
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttonSize' => 'small',
			'item' => $model,
            'url' => 'plants/siteAssessment',
            'links' => true,
		)); ?>
	</div>
</div><br/>

<div class="row-fluid">
    <div class="span5 chart site-charter-chart">
        <h4>Overview</h4>
        <ul class="unstyled">
            <li>Legal entity: <b><?php echo $model->longname; ?></b></li>
            <li>Division: <b><?php echo $model->divisionname; ?></b> </li>
            <li>Business unit: <b><?php echo $model->buname;?></b></li>
            <li>Location: <b><?php echo $model->city; ?></b></li>
            <li>Region:  <b><?php echo $model->region; ?></b></li>
            <li>Cost Level: <b><?php echo $model->cost_level; ?></b></li>
            <li>Order type: <b><?php echo $model->order_type; ?></b></li>
        </ul>
    </div>
    <div class="span5 chart site-charter-chart"><h4>Site Comparison</h4>
        <canvas id="sitecomparion" width="300" height="200" ></canvas>
    </div>
    <div class="span1">
        <b>Reference</b>: <br>
        <?php echo CHtml::dropDownList('filter', $filter, Plants::listFilter(), ['style' => 'width:100px;']); ?>
    </div>
    <script>
    $('#filter').on('change', function() {
        // FIXME: we need to use relative URL here instead of absolute URL with localhost
        window.location.href = "<?php echo $this->createUrl('plants/siteAssessment', array('id' => $model->id));?>&filter="+this.value;
    });  
    </script>
</div>


<?php
    // basically, we can get a a list of KPI values for given factory and year with this 
    // syntax of the getKpiAggregationGroup function
    $kpi_range = range(163, 178);    // kpi range 
    // get all data for given plant and year
    $saPerformance_data = PlantKpi::getKpiAggregationGroup('sum', $kpi_range, $model->id, $year, 0, 'kpi');
    $saPerformance_data_ly = PlantKpi::getKpiAggregationGroup('sum', $kpi_range, $model->id, $year-1, 0, 'kpi');
    $labels = [];
    foreach ($kpi_range as $kpi) {
        $labels[] = Kpi::model()->findByPk($kpi)->name ?? "";
    }
    // arrage the values in name/value pairs
    $data = array_combine($labels, $saPerformance_data);
    // slice the data array into chunks to fill the four diagrams
    $saPerformance = array_slice($data, 0, 4);
    $saCost = array_slice($data, 4, 4);
    $saQuality = array_slice($data, 8, 4);
    $saOrganization = array_slice($data, 12, 4);

    // compute the average values with an aggregation query. Using "avg" as aggregator sole uses the 
    // available KPI entries to compute average values (true average over available data). 
    // With "sum" setting we need to compute the normalized average by configuring the $refPlantsCnt 
    // and kpi_cnt properly (implicitly assuming 0 for missing values)
    // configure benchmark 
    $refPlants = Plants::filterColumn($filter, 'id', Plants::plant);
    $refPlantsCnt = count($refPlants);      // for "true" average set this to 1
    $aggregator = 'sum';                    // for "true" average set this to "avg"
    $kpi_cnt = 8;                           // for "true" average set this to 1
    // do computation    
    $thisPlant = [
        'x' => round(PlantKpi::getKpiAggregation($aggregator, range(163,170), $model->id, $year, 0) / $kpi_cnt, 1),
        'y' => round(PlantKpi::getKpiAggregation($aggregator, range(171,178), $model->id, $year, 0) / $kpi_cnt, 1),
        'r' => 10];
    $thisPlant_old = [
        'x' => round(PlantKpi::getKpiAggregation($aggregator, range(163,170), $model->id, $year-1, 0) / $kpi_cnt, 1),
        'y' => round(PlantKpi::getKpiAggregation($aggregator, range(171,178), $model->id, $year-1, 0) / $kpi_cnt, 1),
        'r' => 10];        
    // determine the reference values for the site comparison
    // using the selector string to determine the reference for comparison

    // compute the aggregated values for x and y axis
    if ($refPlantsCnt > 0)   
        $saBenchmark = [
            'x' => round(PlantKpi::getKpiAggregation($aggregator, range(163,170), $refPlants, $year, 0) / $refPlantsCnt / $kpi_cnt, 1), 
            'y' => round(PlantKpi::getKpiAggregation($aggregator, range(171,178), $refPlants, $year, 0) / $refPlantsCnt / $kpi_cnt, 1), 
            'r' => 15];
    else
        $saBenchmark = [];

    $saBenchmark_cluster = [];
    // compute the full cluster with reference values
    foreach ($refPlants as $rp) {
        $saBenchmark_cluster[] = [
            'x' => round(PlantKpi::getKpiAggregation($aggregator, range(163,170), $rp, $year, 0) / $kpi_cnt, 1), 
            'y' => round(PlantKpi::getKpiAggregation($aggregator, range(171,178), $rp, $year, 0) / $kpi_cnt, 1), 
            'r' => 2,
            'name' => Plants::model()->findByPk($rp)->name,   // for usage in tooltip
        ];
    }
?>

<div class="row-fluid">
    <div class="span5 chart site-charter-chart"><h4>Performance</h4>
        <canvas id="attractiveness" width="300" height="200" ></canvas>
    </div>

    <div class="span5 chart site-charter-chart"><h4>Cost</h4>
        <canvas id="cost" width="300" height="200" ></canvas>
    </div>
    <div class="span1 chart">
        <?php echo CHtml::tag('h1', ['class' => 'text-center'], number_format($thisPlant['x'],1));?>
        score
    </div>
</div>
<div class="row-fluid"">
    <div class="span5 chart site-charter-chart"><h4>Quality</h4>
        <canvas id="quality" width="300" height="200" ></canvas>
    </div>

    <div class="span5 chart site-charter-chart"><h4>Organization</h4>
        <canvas id="organization" width="300" height="200" ></canvas>
    </div>
    <div class="span1 chart">
        <?php echo CHtml::tag('h1', ['class' => 'text-center'], number_format($thisPlant['y'],1));?>
        score
    </div>
</div>

<div class="row-fluid"">
    <div class="span10 chart site-charter-chart"><h4>Score Change</h4>
        <canvas id="scorechange" width="600" height="200"></canvas>
    </div>
</div>

<h2>Site Assessment KPI Definitions:</h2>
<li>Utilization vs max. capacity = Booked hours / maximum hours</li>
<li>Utilization of budgeted capacity = Booked hours / budgeted hours</li>
<li>Customer delivery performance = Units on time / Units produced</li>
<li>Efficiency of direct attendance = Booked hours / direct attendance</li>
<li>Cost center cost / target cost = Cost center cost / target cost</li>
<li>Hourly rate = Cost center cost / booked hours</li>
<li>WIP rotation days = WIP / order backlog</li>
<li>Days inventory outstanding = Finished goods / costs of goods sold bef. Restr.</li>
<li>Quality cost w/o warranty / Performance = Quality cost w/o warranty / Performance</li>
<li>Warranty cost / Performance = Warranty cost / Performance</li>
<li>Progress in productivity = Savings DOI5/Target</li>
<li>Lean score performance = Lean score performance</li>
<li>Share of indirect FTE = Indirect FTE / Total FTE</li>
<li>Flexibility = Flexibility hours / (attendance + outsourced hours)</li>
<li>Sick leave = Hours of sick leave of own FTEs</li>
<li>Loss day frequency rate (LDFR) = Lost day accidents \* 1.000.000 / Working hours</li>
<p><b>Sources of data</b>: Yearly figures stem from GPR. <i>Progress in productictivy</i> as collected in ProGrid,
<i>Lean score</i> are raised in yearly audits by OpEx.</p>

<script>
    // define the charts
    var ctx = $('#attractiveness');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'radar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($saPerformance)); ?>,
			color: 'blue',
			datasets: [{
                backgroundColor: "rgba(0,0,0,0.0)",                
                borderColor: "rgba(0,150,220,1.0)",
				borderWidth: 3,
				data: <?php echo json_encode(array_values($saPerformance)); ?>
			}]
		},
        
		// Configuration options go here
        options: {
           plugins: {
                legend: {
                    display: false,
                }
           },
           scales: {
                r: {
                    suggestedMin: 0,
                    suggestedMax: 10
                }
            },
        },
	});

    var ctx2 = $('#cost');
	var chart = new Chart(ctx2, {
		// The type of chart we want to create
		type: 'radar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($saCost)); ?>,
			color: 'green',
			datasets: [{
                backgroundColor: "rgba(0,0,0,0.0)",                
                borderColor: "rgba(120,185,40,1.0)",
				borderWidth: 3,
				data: <?php echo json_encode(array_values($saCost)); ?>
			}]
		},     
		// Configuration options go here
        options: {
           plugins: {
                legend: {
                    display: false,
                }
           },
           scales: {
                r: {
                    suggestedMin: 0,
                    suggestedMax: 10
                }
            },
        },
	});

    var ctx3 = $('#quality');
	var chart = new Chart(ctx3, {
		// The type of chart we want to create
		type: 'radar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($saQuality)); ?>,
			color: 'red',
			datasets: [{
                backgroundColor: "rgba(0,0,0,0.0)",
                borderColor: "rgba(230,0,50,1.0)",
				borderWidth: 3,
				data: <?php echo json_encode(array_values($saQuality)); ?>
			}]
		},
		// Configuration options go here
        options: {
            plugins: {
                legend: {
                    display: false,
                }
           },
           scales: {
                r: {
                    suggestedMin: 0,
                    suggestedMax: 10
                }
            },
        },
	});

    var ctx4 = $('#organization');
	var chart = new Chart(ctx4, {
		// The type of chart we want to create
		type: 'radar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($saOrganization)); ?>,
			color: 'yellow',
			datasets: [{
                backgroundColor: "rgba(0,0,0,0.0)",
				borderColor: "rgba(255,215,0,1.0)",
				borderWidth: 3,
				data: <?php echo json_encode(array_values($saOrganization)); ?>
			}]
		},
		// Configuration options go here
		options: {
           plugins: {
                legend: {
                    display: false,
                }
           },
           scales: {
                r: {
                    suggestedMin: 0,
                    suggestedMax: 10
                }
            },
        },
	});

    // this chart is different: an x-y bubble charts with circles of different positions, color, and size
    var ctx5 = $('#sitecomparion');
	var chart = new Chart(ctx5, {
		// The type of chart we want to create
		type: 'bubble', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			color: 'yellow',
			datasets: [{
                label: 'This plant',
                backgroundColor: "rgba(0,150,220,1.0)",
                borderColor: 'black',
                borderWidth: 1,
                data: [<?php echo json_encode($thisPlant);?>]
			},{
                label: 'This plant (last year)',
                backgroundColor: "rgba(0,150,220,0.5)",
                // borderColor: 'black',
                borderWidth: 1,
                data: [<?php echo json_encode($thisPlant_old);?>]
			},{
                label: 'average',
                backgroundColor: "rgba(0,0,0,0.2)",
                data: [<?php echo json_encode($saBenchmark);?>]
			},{ 
                label: 'reference',
                backgroundColor: 'rgba(230,0,50,1.0)',  
                data: <?php echo json_encode($saBenchmark_cluster);?> ,
            }]
		},
		// Configuration options go here
		options: {
            // we can filter the legend and remove items (current if the label includes "reference"). Can be used
            // to show Plant names on hover without all the names in plant mode
            scales: {
                x: {
                    id: 'left-x-axis',
                    title: {
                        display: true,
                        text: 'Performance/Cost',
                    },
                    type: 'linear',
                    max:10,
                },
                y: {
                    id: 'left-y-axis',
                    title: {
                        display: true,
                        text: 'Quality/Organization',
                    },
                    type: 'linear',
                    max:10,
                    position: 'left'
                }
            },
            annotation: {
				annotations: [{
					type: 'box',
					drawTime: 'beforeDatasetsDraw',
					yScaleID: 'left-y-axis',
					yMin: 5,
					yMax: 5,
					borderWidth: 2,
					borderColor: 'rgb(70, 80, 85)',
					backgroundColor: 'rgba(0, 255, 0, 0.1)'
				},{
					type: 'box',
					drawTime: 'beforeDatasetsDraw',
					xScaleID: 'left-x-axis',
					xMin: 5,
					xMax: 5,
					borderWidth: 2,
					borderColor: 'rgb(70, 80, 85)',
					backgroundColor: 'rgba(0, 255, 0, 0.1)'
				}]
            },
            tooltips: {
                callbacks: {
                    label: function(tooltipItem, data) {
                        // customize tooltip labels
                        if (tooltipItem.datasetIndex == 0)
                            label = "This Plant"; 
                        if (tooltipItem.datasetIndex == 1)
                            label = "This Plant Last Year"; 
                        if (tooltipItem.datasetIndex == 2)
                            label = "Cluster Average";
                        if (tooltipItem.datasetIndex == 3) {
                            idx = tooltipItem.index;
                            label = data.datasets[tooltipItem.datasetIndex].data[idx].name;
                        }
                        label += " (" + tooltipItem.xLabel + " / " + tooltipItem.yLabel + ")";
                        return label;
                }
                }
            }
        }
	});

    // bar chart comparing this year vs last year
    var ctx6 = $('#scorechange');
	var chart = new Chart(ctx6, {
		// The type of chart we want to create
		type: 'bar',
		// The data for our dataset
		data: {
			color: 'yellow',
            labels:<?php echo json_encode($labels)?>,
			datasets: [{
                label: '<?php echo $year-1;?>',
                backgroundColor: "rgba(0,150,220,0.5)",
                borderColor: 'black',
                borderWidth: 1,
                data: <?php echo json_encode(array_values($saPerformance_data_ly));?>,
			},{
                label: '<?php echo $year;?>',
                backgroundColor: "rgba(0,150,220,1.0)",
                borderColor: 'black',
                borderWidth: 1,
                data: <?php echo json_encode(array_values($saPerformance_data));?>,
			}]
		},
		// Configuration options go here
		options: {
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'KPI',
                    },
                },
                y: {
                    title: {
                        display: true,
                        text: 'Site ASsessment Score',
                    },
                    type: 'linear',
                    min:0,
                    max:10,
                    autoSkip:false,
                }
            }
        }
	});
</script>