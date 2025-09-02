<?php
/* @var $this PlantsController */
/* @var $dataProvider CActiveDataProvider */

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

const PROJECT_TYPES = [1,2,3,4]; // determine which programs to take into account
?>

<div class="pull-right">
	Filter
	<?php
		Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
		], ['filter' => $filter]);    
    ?>
</div>

<h1>Top and Low Performer <small><?php echo $filter;?></small></h1>
<p>Evaluation relates solely to Productivity and FoF program.</p>

<?php
    /* after refactoring the following derive values (kind of plant KPI) must be 
     * computed in the model class Plants rather than ad hoc in the evaluation */
    
     /** 
     * compute DoI1 / saving target for plant and until given year
     * constant: we use PROJECT_TYPES to determine which programs to take into account
     */
    function doi5TargetFactor($plant, $year) {
        if ($plant->getCostSavingTarget($year) > 0) {
            // compute doi5savings
            $value = 0;
            foreach ($plant->projects as $prj) {
                if ($prj->doi == 5 && in_array($prj->projects_types_id, PROJECT_TYPES))
                    $value += $prj->cost_actual;
            }
            return ($value / ($plant->getCostSavingTarget($year))) ;
        }
        else 
            return -1;
    }
    /**
     * compute DoI1-5 / saving target for plant and until given year
     * constant: we use PROJECT_TYPES to determine which programs to take into account
     */
    function doi15TargetFactor($plant, $year) {
        if ($plant->getCostSavingTarget($year) > 0) { 
            // compute savings (potential) for all doi from 1 to 5
            $value = 0;
            foreach ($plant->projects as $prj) {
                if (in_array($prj->projects_types_id, PROJECT_TYPES)) {
                    if ($prj->doi == 5)
                        $value += $prj->cost_actual;
                    else if ($prj->doi >= 1 && $prj->doi <= 4)
                        $value += $prj->cost_target;
                }
            }
            return ($value / ($plant->getCostSavingTarget($year))) ;
        }
        else 
            return -1;
    }

    // map data into an array such that it can be sorted
    $topdata = [];
    $flopdata = [];
    $scatterPlot = [];
    $dataSets = [];
    // color bubbles by division
    $colors = [
        'FHT' => 'rgb(120,185,40)',
        'LPT' => 'rgb(230,0,50)',
        'FT' => 'rgb(245,155,0)',
        'HRT' => 'rgb(255,215,0)',
        'SFT' => 'rgb(0,105,150)',
        'MPS' => 'rgb(0,150,220)',
    ];
    foreach ($plants as $plant) {
        $topFactor = doi5TargetFactor($plant, $year);
        $flopFactor = doi15TargetFactor($plant, $year);
        // skip plants without data
        $fte =(int)PlantKpi::namedKpiValue(17, $plant->id);
        $topdata[] = ['plant' => $plant, 'id' => $plant->id, 'name' => $plant->name, 'targetFactor' => $topFactor, 'flopFactor' => $flopFactor, 'fte' => $fte];
        // remove empty data from diagram and low performer
        if ($topFactor < 0.0 && $flopFactor < 0)
            continue;
    
        // properly format the data structure such that it can be inserted into the datasets attribute of charts.js
        // two blocks with label and data; x-y data-points must be in a "double-array" to conform with chart.js
        $scatterPlot[] = [
            'label' => $plant->name, 
            'data' => [['x' => round($flopFactor*100), 'y' => round($topFactor*100), 'r' => 10+$fte/20]],
            'backgroundColor' => $colors[$plant->divisionname] ?? 'rgb(146,146,146)',
        ];

        // prepare data for plot (firstly in percent, secondly linearly re-scaled for radius)
        $flopdata[] = ['plant' => $plant, 'id' => $plant->id, 'name' => $plant->name, 'targetFactor' => $topFactor, 'flopFactor' => $flopFactor, 'fte' => $fte, 'prjcnt' => count($plant->projects)];
    }
?>

<div class="span5">
<h2>Top Performance</h2>
<?php
    usort($topdata, function($a, $b) { return -($a['targetFactor'] <=> $b['targetFactor']);});
    $dataProvider = new CArrayDataProvider($topdata);
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'top-grid',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'template' => '{items}',
        'columns' => array(
            'plant:linkview:name',
            array(  
                'name' => 'DoI5 / target',  
                'value' => 'number_format($data["targetFactor"]*100,2)." %"',  
            ),  
            array(  
                'name' => 'DoI1-5 / target',  
                'value' => 'number_format($data["flopFactor"]*100,2)." %"',  
            ),  
            'fte',
        )
    )); ?>
</div>
<div class="span6">
<h2>Low Performance</h2> 
<?php
    usort($flopdata, function($a, $b) { return $a['flopFactor'] <=> $b['flopFactor']; });
    $dataProvider = new CArrayDataProvider($flopdata);
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'flop-grid',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'template' => '{items}',
        'columns' => array(
            'plant:linkview:name',
            array(
                'name' => 'Projects',
                'value' => '$data["prjcnt"]',
            ),
            array(  
                'name' => 'DoI5 / target',  
                'value' => 'number_format($data["targetFactor"]*100,2)." %"',  
            ),  
            array(  
                'name' => 'DoI1-5 / target',  
                'value' => 'number_format($data["flopFactor"]*100,2)." %"',  
            ),  
            'fte',
        )
    ));
?>
</div>

<div class="span11 chart"><h4>Site Comparison</h4>
    <canvas id="sitecomparion" width="800" height="600" ></canvas>
</div>

<script>
// this chart is different: an x-y bubble charts with circles of different positions, color, and size
    var ctx = $('#sitecomparion');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bubble', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
            datasets: <?php echo json_encode($scatterPlot); ?>,
		},
		// Configuration options go here
		options: {
            scales: {
                x: {
                    id: 'left-x-axis',
                    title: {
                        display: true,
                        text: 'DoI1-5 / target',
                    },
                    type: 'linear', // @TODO: consider logarithmic plotting as it seems to distributes plants more evently in the chart
                    min: 0,
                },
                y: {
                    id: 'left-y-axis',
                    title: {
                        display: true,
                        text: 'DoI5 / target',
                    },
                    type: 'linear',
                    min: 0,
                }
            },		
            plugins: {
                annotation: {
                    annotations: {
                        line3: {
                            type: 'line',
                            adjustScaleRange: false,
                            xMin:0,
                            xMax:1500,
                            yMin:0,
                            yMax:1500,
                            borderDash: [8,8],
                            borderWidth: 2,
                            borderColor: 'rgb(230, 0, 50)'
                        },
                        box1: {
                            type: 'box',
                            xMin:0,
                            xMax:100,
                            yMin:0,
                            yMax:100,
                            borderWidth: 2,
                            borderColor: 'rgb(230, 0, 50)',
                            backgroundColor: 'rgba(255,0,0,.15)'
                        },
                        box2: {
                            type: 'box',
                            xMin:100,
                            yMin:0,
                            yMax:100,
                            borderWidth: 0,
                            backgroundColor: 'rgba(255,255,0,.15)'
                        },
                        box3: {
                            type: 'box',
                            adjustScaleRange: false,
                            xMin:100,
                            xMax:1500,
                            yMin:100,
                            yMax:1500,
                            borderWidth: 2,
                            borderColor: 'rgb(230, 0, 50)',
                            backgroundColor: 'rgba(0,255,0,.15)'
                        }
                    }
                }
            }
        }
	});
</script>
