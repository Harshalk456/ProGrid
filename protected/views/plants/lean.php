<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = [
    'Plants' => ['index'],
    $model->name => ['view', 'id' => $model->id],
    'Lean Score', 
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
            ['label' => 'Lean', 'url' => ['plants/lean', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled']],
            ['label' => 'Digi', 'url' => ['plants/digi', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Usecases', 'url' => ['plants/usecasesDashboard', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Automation', 'url' => ['plants/automationDashboard', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Charter', 'url' => ['plants/sitecharter', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Advanced', 'url' => ['plants/sitecharter2', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])], 
            ['label' => 'Assessment', 'url' => ['plants/siteAssessment', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])],
            ['label' => 'Machine', 'url' => ['plants/machineParkOverview', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Product', 'url' => ['plants/productsOverview', 'id' => $model->id], 'htmlOptions' => []] ,
        ],
    ]);?>
    </div>
</div>

<?php
// load plugin required for this page
Yii::app()->ytk->register('chartjs');

$years = range(2016, Pmp::nextYear);
?>

<div class="row">
    <div class="span6">
        <h1><?php echo Pmp::getPlantsIconImg($model->id). " $model->name "; ?><small>Lean Score</small></h1>
    </div>
    <div class="pull-right">
        <?php // create the year buttons
        Pmp::createFilterButtons([
            'filter' => Plants::listFilter(),
            'year' => array_combine($years, $years),
            'id' => [],	// we need an empty selection list to make the widget pass the additional id parameter
        ], ['filter' => $filter, 'year' => $year, 'id' => $model->id], true);

        $this->widget('ytk.ytkminipager', array(
                    'model' => 'Plants',
                    'buttonSize' => 'small',
                    'item' => $model,
                    'url' => "plants/lean&filter=$filter&year=$year",
                    'filter' => 'active=1 AND orga_level_id='.Plants::plant,
                    'htmlOptions' => ['class' => 'filter-btn'],
                    'links' => true,
                )); ?>
        </div>
    <?php if (UserIdentity::hasRole('admin'))
        echo CHtml::link('Upload Audit', ['plantKpi/uploadLean', 'year' => $year], ['class' => 'btn btn-primary btn-small']);
        echo " ";
        echo CHtml::link('Audit Status', ['plantKpi/leanAuditStatus', 'year' => $year], ['class' => 'btn btn-primary btn-small']);
    ?>
</div>

<?php
if ($year >= 2022) // the new pkis
    $lean_kpi_id = [54, 55, 57, 58, 59, 60, 61, 62, 63, 214, 215]; 
else
    $lean_kpi_id = range(54, 63);
$items = PlantKpi::model()->findAllByAttributes(array('kpi_id' => $lean_kpi_id, 'year' => $year, 'month' => '0', 'plants_id' => $model->id), ['order' => 'kpi_id asc']);

// now map plants-values to an array for our diagram
$data = [];
$data_avg = [];
$data_min = [];
$data_max = [];

foreach ($items as $item) {
    $data[$item->kpi->name] = $item->value;
    // compute the average values for comparison
    $reference = Plants::filterColumn($filter, 'id', Plants::plant);
    if (count($reference) === 0)
        continue;
    $data_avg[$item->kpi->name] = PlantKpi::getKpiAggregation('avg', $item->kpi_id, $reference, $year) ?? 0;
    $data_min[$item->kpi->name] = PlantKpi::getKpiAggregation('min', $item->kpi_id, $reference, $year) ?? 0;
    $data_max[$item->kpi->name] = PlantKpi::getKpiAggregation('max', $item->kpi_id, $reference, $year) ?? 0;
}

    // handling empty data for default zero chart display
    $emptyDataset = [
        'Lean Culture' => 0,
        'Support Admin' => 0,
        'HSE' => 0,
        'Targets' => 0,
        'Leadership and Cooperation' => 0,
        'Order and Cleanliness' => 0,
        'Machinery and technical equipment' => 0,
        'Work processes' => 0,
        'Logistics and Supply Chain' => 0,
        'Quality / Faults' => 0,
    ];

    if (empty($data)) {
        $data = $emptyDataset;
    }

    if (empty($data_avg)) {
        $data_avg = array_values($emptyDataset);
    }

    if (empty($empty_data_min)) {
        $data_avg = array_values($emptyDataset);
    }

    if (empty($empty_data_max)) {
        $data_avg = array_values($emptyDataset);
    }
?>

<?php

/* get the color code based on the lean score */
function getLeanColor($value) : string {
    if ($value < 2)
        return "#FC4B53";
    else if ($value < 4)
        return "#FFAD09";
    else if ($value < 6)
        return "#FFDD2D";
    else if ($value < 8)
        return "#00ff00";
    else 
        return "#15BD5E";
}

// plot the lean score for the plant
$ls = PlantKpi::model()->findByAttributes(array('plants_id' => $model->id, 'year' => $year, 'kpi_id' => Kpi::lean_score));
if (isset($ls)) : ?>
    <div class="progress" style="height:30px;">
        <?php $color = getLeanColor($ls->value); ?>
        <b>Lean Score: <?php echo number_format($ls->value,2); ?></b>
        <div class="bar" style="background-color: <?php echo $color; ?>; background-image:none; width: <?php echo round($ls->value * 10); ?>%;"></div>
    </div>
<?php endif;
?>

<div class="row-fluid">
    <div class="span5">
        <div class="chart site-charter-chart">
            <h4>Overview</h4>
            <ul class="unstyled">
                <li>Legal entity: <b><?php echo $model->longname; ?></b></li>
                <li>Division: <b><?php echo $model->divisionname; ?></b> </li>
                <li>Business unit: <b><?php echo $model->buname; ?></b></li>
                <li>Location: <b><?php echo $model->city; ?></b></li>
                <li>Region: <b><?php echo $model->region; ?></b></li>
                <li>Cost Level: <b><?php echo $model->cost_level; ?></b></li>
                <li>Order type: <b><?php echo $model->order_type; ?></b></li>
            </ul>
        </div>
        <div class="chart site-charter-chart">
        <?php $this->renderPartial('/site/pages/_worldmap', [
            'filter' => $model->id,
            'zoom' => 0.25,
            'circle' => 4.0,
        ]); ?>    
        </div>
    </div>
    <div class="span7 chart site-charter-chart pull-right">
        <canvas id="myChart" width="200" height="200"></canvas>
    </div>

</div>

<div class="row-fluid">
    <div class="span5">
        <div class="chart site-charter-chart">
            <h4>Lean</h4>
            <h1 style="text-align:center;"><b><?php echo number_format($ls->value ?? 0, 2) ?></b></h1>
            <p>Lean Score</p>      
            <hr>
            <?php
                echo CHtml::tag('li', [], PlantKpi::namedKpi(148, $model->id));
                echo CHtml::tag('li', [], PlantKpi::namedKpi(149, $model->id));
                echo CHtml::tag('li', [], PlantKpi::namedKpi(150, $model->id));
                ?>
            </ul>
        </div>
        <div class="chart site-charter-chart">
        <canvas id="leanDevelopment" width="200" height="120"></canvas>
        </div>    
    </div>
    <div class="span7 chart site-charter-chart pull-right">
        <canvas id="leanStaff" width="400" height="300"></canvas>
    </div>
</div>

<script>
    var ctx = $('#myChart');
    var chart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'radar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
        // The data for our dataset
        data: {
            labels: <?php echo json_encode(array_keys($data)); ?>,
            color: 'green',
            datasets: [{
                label: 'Lean Score',
                backgroundColor: "rgba(0,150,220,0.5)",
                borderColor: 'black',
                borderWidth: 1,
                data: <?php echo json_encode(array_values($data)); ?>
            }, {
                label: 'Min Reference',
                backgroundColor: "rgba(87,87,87,0.0)",
                borderColor: 'red',
                borderWidth: 1,
                borderDash: [10, 5],
                data: <?php echo json_encode(array_values($data_min)); ?>
            }, {
                label: 'Mean Reference',
                backgroundColor: "rgba(87,87,87,0.0)",
                borderColor: 'yellow',
                borderWidth: 2,
                data: <?php echo json_encode(array_values($data_avg)); ?>
            }, {
                label: 'Max Reference',
                backgroundColor: "rgba(87,87,87,0.0)",
                borderColor: 'green',
                borderWidth: 1,
                borderDash: [10, 5],
                data: <?php echo json_encode(array_values($data_max)); ?>
            }]
        },

        // Configuration options go here
        options: {
            aspectRatio: 1.5,
            plugins: {
                title: {
                    display: true,
                    text: 'Lean Audit'
                },
                legend: {
                    display: true
                }
            },
            scales: {
                r: {
                    min: 0,
                    max: 10,
                    suggestedMin: 0,
                    suggestedMax: 10,
                }
            },
        }
    });

    <?php
    $lean_staff = [
        'yellow belt' => PlantKpi::namedKpiValue(145, $model->id),
        'green belt' => PlantKpi::namedKpiValue(146, $model->id),
        'black belt' => PlantKpi::namedKpiValue(147, $model->id),
        'total' => PlantKpi::namedKpiValue(144, $model->id),
    ];
    $offset = [0, (float)$lean_staff['yellow belt'], $lean_staff['yellow belt'] + $lean_staff['green belt'], 0];
    $conn1 = [$offset[1], $offset[1], null, null];
    $conn2 = [null, $offset[2], $offset[2], null];
    $conn3 = [null, null, $offset[2] + +$lean_staff['black belt'], $offset[2] + +$lean_staff['black belt']];
    ?>

    new Chart(document.getElementById("leanStaff"), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($lean_staff)); ?>,
            datasets: [{
                label: "",
                backgroundColor: '#FFFFFF77',
                data: <?php echo json_encode($offset); ?>,
                stack: 'stack 1',
            }, {
                label: "Lean Education",
                backgroundColor: ["rgba(255,215,0,1.0)", "rgba(120,185,40,1.0)", "rgba(70,80,85,1.0)", "rgba(0,150,220,1.0)"],
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($lean_staff)); ?>,
                stack: 'stack 1',
            }, {
                type: 'line',
                backgroundColor: "rgba(0,0,0,0.0)",
                backgroundColorHover: "#3e95cd",
                radius: 0,
                borderColor: 'black',
                borderWidth: 2,
                borderDash: [10, 5],
                data: <?php echo json_encode(array_values($conn1)); ?>,
            }, {
                type: 'line',
                backgroundColor: "rgba(0,0,0,0.0)",
                backgroundColorHover: "#3e95cd",
                radius: 0,
                borderColor: 'black',
                borderWidth: 2,
                borderDash: [10, 5],
                data: <?php echo json_encode(array_values($conn2)); ?>,
            }, {
                type: 'line',
                backgroundColor: "rgba(0,0,0,0.0)",
                backgroundColorHover: "#3e95cd",
                radius: 0,
                borderColor: 'black',
                borderWidth: 2,
                borderDash: [10, 5],
                data: <?php echo json_encode(array_values($conn3)); ?>,
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Lean Education'
                },
                legend: {
                    display: false,
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    min: 0,
                    position: 'left'
                }
            },
        }
    });

<?php
    // get lean score as array from the last years; color the bars based on a mapping function
     $scoreOverYear = PlantKpi::getKpiAggregationGroup('sum', Kpi::lean_score, $model->id, range(2016,Pmp::currentYear), 0, 'year');;
     $scoreColor = array_map('getLeanColor', $scoreOverYear);
?>
    new Chart(document.getElementById("leanDevelopment"), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($scoreOverYear)); ?>,
            datasets: [
            {
                label: "Lean Score",
                backgroundColor: <?php echo json_encode(array_values($scoreColor)); ?>,
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($scoreOverYear)); ?>,
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Lean Score Development'
                },
                legend: {
                    display: false,
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    min: 0,
                    max: 10,
                    position: 'left'
                }
            },
        }
    });    
</script>
