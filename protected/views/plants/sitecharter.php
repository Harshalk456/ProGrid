<?php
/* @var $this ProjectsController */
/* @var $model Plants */

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

$this->breadcrumbs = [
    'Plants' => ['index'],
    $model->name => ['view', 'id' => $model->id],
    'Site Charter',
]; 
?>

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
            ['label' => 'Charter', 'url' => ['plants/sitecharter', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled']],
            ['label' => 'Advanced', 'url' => ['plants/sitecharter2', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])], 
            ['label' => 'Assessment', 'url' => ['plants/siteAssessment', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])],
            ['label' => 'Machine', 'url' => ['plants/machineParkOverview', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Product', 'url' => ['plants/productsOverview', 'id' => $model->id], 'htmlOptions' => []] ,
        ],
    ]);?>
    </div>
</div>

<div class="row">
	<div class="span6">
        <h1><?php echo Pmp::getPlantsIconImg($model->id)." $model->name "; ?> <small>Site Charter</small></h1>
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
                'buttonSize' => 'small',
				'item' => $model,
                'url' => 'plants/sitecharter',
                'filter' => 'active=1 AND orga_level_id='.Plants::plant,
                'htmlOptions' => ['class' => 'filter-btn'],
                'links' => true,
			)); ?>
	</div>
</div>

<?php
// we want to have such functions in a different file, e.g. the model or a markup layer but not here
// the respective functions for PlantKpi have been moved to the model

function getERP($plant) {
    $items = ItTools::model()->findAllByAttributes(['plants_id' => $plant, 'category' => 'ERP'], ['order' => 'updated DESC']);
    if (count($items))
        return CHtml::tag('b', [], $items[0]->name);
    return "N/A";
}
function x() {  // render a placeholder
    echo Ytk::encodeImportant('-');
}

// compute data for the widgets and charts
$rgb = [
    'rgb(120,185,40)',
    'rgb(230,0,50)',
    'rgb(245,155,0)',
    'rgb(255,215,0)',
    'rgb(0,105,150)',
    'rgb(0,150,20)',
    'rgb(0,150,120)',
    'rgb(0,150,255)',
    'rgb(100,150,255)',
    'rgb(255,150,255)',
];

// determine the year of the newest data of value chain and production activities

// create the value chain chart
$year_value_chain = PlantKpi::getKpiNewestYear([230,236], $model->id);
$dataset_vc = [];
foreach (range(230,236) as $idx => $kpi_id) {
    $dataset_vc[] = [
        'label' => Kpi::model()->findByPk($kpi_id)->name ?? "N/A",
        'data' => array_values(PlantKpi::getKpiAggregationGroup('sum', range($kpi_id,$kpi_id), $model->id, $year_value_chain, 0, "kpi")), 
        'backgroundColor' => $rgb[$idx],
    ];
}

// create a dataset for the stacked horizontal bars to reflect production actions
// this extracts the data but does not scale it to 100% (as the data points are in hours rather than %)
$year_prod_activity = PlantKpi::getKpiNewestYear([222,229], $model->id);
$dataset_pa = [];
foreach (range(222, 229) as $idx => $kpi_id) {
    $dataset_pa[] = [
        'label' => Kpi::model()->findByPk($kpi_id)->name ?? "N/A",
        'data' => [PlantKpi::namedKpiValue($kpi_id, $model->id)],
        'backgroundColor' => $rgb[$idx],
    ];
}
?>

<br>
<div class="row-fluid sitecharter-block">
    <div class="span4">
        <div class="chart site-charter-chart">
            <h4>Overview</h4>
            <ul class="unstyled">
                <li>Legal entity: <b><?php echo $model->longname; ?></b></li>
                <li>Division: <b><?php echo $model->divisionname; ?></b> </li>
                <li>Business unit: <b><?php echo $model->buname;?></b></li>
                <li>Location: <b><?php echo $model->city; ?></b></li>
                <li>ERP system: <?php echo getERP($model->id); ?></li>
                <li>Shift model: <?php echo PlantStrategicFactors::namedSfValue(1, $model->id); // Shift model?></li>
                <li><?php echo PlantKpi::namedKpi(65, $model->id, 0); // producction area?> </li>
                <li><?php // echo PlantKpi::namedKpi(66, $model->id, 0); // Production area (unused)?></li>
                <!-- <li>Ownership: <?php echo PlantStrategicFactors::namedSfValue(2, $model->id);?></li> -->
                <!-- <li>Expiration of lease contract: <?php echo PlantStrategicFactors::namedSfValue(3, $model->id);?></li> -->
            </ul>
        </div>
    </div>
    <div class="span4">
        <div class="well">
            <?php $this->renderPartial('/site/pages/_worldmap', [
                    'filter' => $model->id,
                    'zoom' => 0.25,
                    'circle' => 4.0,
                ]); ?>    
        </div>
    </div>
    <div class="span4 chart site-charter-chart"><h4>Value Chain</h4>
        <canvas id="valuechain" width="100" hights="100"></canvas>
    </div>
</div>

<div class="row-fluid">
    <div class="span6 chart site-charter-chart">
        <h4>Value Chain <?php echo $year_value_chain;?> </h4>
        <canvas id="valuechain_bars" width="100" hights="100"></canvas>
        <h4>Production Processes <?php echo $year_prod_activity;?></h4>
        <canvas id="activities_bars" width="100" hights="100"></canvas>
    </div>    
    <div class="span6 chart site-charter-chart">
        <table><tr><td><h4>Key Product (lines)</h4></td><td><h4>Core Activities</h4></td></tr>
        <tr><td class="text-left">
        <ul class="unstyled">
        <li>1: <?php echo PlantStrategicFactors::namedSfValue(4, $model->id);?></li>
        <li>2: <?php echo PlantStrategicFactors::namedSfValue(5, $model->id);?></li>
        <li>3: <?php echo PlantStrategicFactors::namedSfValue(6, $model->id);?></li>
        </ul>
        </td><td class="text-left">
        <ul class="unstyled">
        <li>1: <?php echo PlantStrategicFactors::namedSfValue(7, $model->id);?></li>
        <li>2: <?php echo PlantStrategicFactors::namedSfValue(8, $model->id);?></li>
        <li>3: <?php echo PlantStrategicFactors::namedSfValue(9, $model->id);?></li>
        </ul>
        </td><tr>
        </table>
        <h4>Factory Business Model and Strategic factors</h4>
        <ul class="unstyled">
        <li><?php echo PlantStrategicFactors::namedSfValue(10, $model->id);?></li>
        </ul>
    </div>

    <div class="span6 chart site-charter-chart">
        <h4>Process & Core Activities</h4>
        <canvas id="coreprocess" width="400" height="100" ></canvas></div>
    </div>
    <div class="span5 chart site-charter-chart hidden"><h4>Supplier Landscape</h4>
        <table>
            <tr><td>< 100 km</td><td>< 200km </td><td>> 200km </td><td>total</td></tr>
            <tr>
                <td><?php echo PlantKpi::namedKpiValue(88,$model->id); ?></td>
                <td><?php echo PlantKpi::namedKpiValue(89,$model->id); ?></td>
                <td><?php echo PlantKpi::namedKpiValue(90,$model->id); ?></td>
                <td><?php echo PlantKpi::namedKpiValue(88,$model->id)+PlantKpi::namedKpiValue(89,$model->id)+PlantKpi::namedKpiValue(90,$model->id); ?></td>
            </tr>
        </table>
    </div>
</div>
<div class="row-fluid">

</div>

<?php
	// generated data from php query code
    $attracktiveness = [];//1,2,3,4,5,1,2,3,4,5,1,2,3,4,5,);
    // the 15 kpi id numbers 
    $attracktiveness_kpi = array(107,108,109,110,111,112,113,114,115,117,118,119,120,121);  // dropped 116 (digi_score)
    foreach ($attracktiveness_kpi as $k) {
        // get the kpi and save it to the attractiveness array
        $item = Kpi::model()->findByPk($k);
        if (isset($item))
            $attracktiveness[$item->shortname] = PlantKpi::namedKpiValue($k, $model->id);
    }
    $processes_kpi = array(78, 79, 80, 81, 82, 83, 84, 85, 86, 87);
    $coreprocesses = [];
    foreach ($processes_kpi as $pk) {
        $item = Kpi::model()->findByPk($pk);
        if (isset($item))
            $coreprocesses[$item->shortname] = PlantKpi::namedKpiValue($pk, $model->id);
    }

    $landscape = array_keys(CHtml::listData(
        Kpi::model()->findAllByAttributes(array('id' => array(122,123,124,125,126,127))),
        'name','id'));
?>

<script>
	var ctx = $('#attractiveness');

	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'radar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($attracktiveness)); ?>,
			color: 'green',
			datasets: [{
				borderColor: 'black',
				borderWidth: 1,
				data: <?php echo json_encode(array_values($attracktiveness)); ?>
			}]
		},

		// Configuration options go here
		options: {
            legend: { display: false },
			plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			}
		}
	});

	var ctx2 = $('#coreprocess');
	var chart2 = new Chart(ctx2, {
		// The type of chart we want to create
		type: 'bar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($coreprocesses)); ?>,
			color: 'green',
			datasets: [{
				borderColor: 'black',
				borderWidth: 1,
				data: <?php echo json_encode(array_values($coreprocesses)); ?>
			}]
		},

		// Configuration options go here
		options: {
			plugins: {
                legend: { display: false },
			}
		}
	});

    // this is a variant of the other charts from another source
    var ctx3 = $("#customer");
    var chart3 = new Chart(ctx3, {
        type: 'bar',
        fill: true,
        data: {
            datasets: [
                {data:[<?php echo PlantKpi::namedKpiValue(122, $model->id);?>], label:"Domestic"},
                {data:[<?php echo PlantKpi::namedKpiValue(123, $model->id);?>], label:"DACH&EE"},
                {data:[<?php echo PlantKpi::namedKpiValue(124, $model->id);?>], label:"WE&MEA"},
                {data:[<?php echo PlantKpi::namedKpiValue(125, $model->id);?>], label:"LAM"},
                {data:[<?php echo PlantKpi::namedKpiValue(126, $model->id);?>], label:"APAC"},
                {data:[<?php echo PlantKpi::namedKpiValue(127, $model->id);?>], label:"NAM"}
            ],
        },

        options: {
            plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			},
            tooltips: {
                enabled: false
            },
            scales: {
                x: {
                    stacked: true
                },
                y: {
                    stacked: true
                }
            },
        }
    });

    var ctx4 = $("#valuechain");
    var chart4 = new Chart(ctx4, {
        type: 'pie',
        data: {
            labels: ["Engineering", "Machining", "Assembly", "Surface Treatment", "Warehousing", "Testing", "On-Site Construction", "Material and Subcontracting", "Other"],
            datasets: [{
                data: <?php echo json_encode(array_values(PlantKpi::getKpiAggregationGroup('sum', range(193,201), $model->id, 2021, 0, "kpi"))); ?>,
                backgroundColor: <?php echo json_encode($rgb); ?>
            }],
        },
        options: {
            plugins: {
                legend: {
                    display: true,
                },
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			},
            tooltips: {
                enabled: true
            },
        }
    });


    // the new valuechain and activities bar charts
    var ctx5 = $("#valuechain_bars");
    var chart5 = new Chart(ctx5, {
        type: 'bar',
        data: {
            labels: ["Share"],
            datasets: <?php echo json_encode($dataset_vc); ?>,
        },
        options: {
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: true,
                },
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			},
            scales: {
                x: {
                    stacked: true,
                    min: 0,
                    max: 1,
                },
                y: {
                    stacked: true,
                },
            },
            tooltips: {
                enabled: true
            },
        }
    });


    // the new valuechain and activities bar charts
    var ctx6 = $("#activities_bars");
    var chart6 = new Chart(ctx6, {
        type: 'bar',
        data: {
            labels: ["Share"],
            datasets: <?php echo json_encode($dataset_pa); ?>,
        },
        options: {
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: true,
                },
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			},
            scales: {
                x: {
                    stacked: true,
                    min: 0,
                    max: 1,
                },
                y: {
                    stacked: true,
                },
            },
            tooltips: {
                enabled: true
            },
        }
    });
</script>