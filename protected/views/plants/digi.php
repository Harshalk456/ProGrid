<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = [
    'Plants' => ['index'],
    $model->name => ['plants/view', 'id' => $model->id],
    'Digi Score',
];

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

$years = range(2021, Pmp::nextYear);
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
            ['label' => 'Digi', 'url' => ['plants/digi', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled']],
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

<div class="row">
    <div class="span6">
        <h1><?php echo Pmp::getPlantsIconImg($model->id). " $model->name "; ?><small>Digi Score</small></h1>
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
                    'url' => "plants/digi&filter=$filter&year=$year",
                    'filter' => 'active=1 AND orga_level_id='.Plants::plant,
                    'htmlOptions' => ['class' => 'filter-btn'],
                    'links' => true,
                )); ?>
    </div>
</div>

<?php
if ($year >= 2022) // the new pkis
    $lean_kpi_id = [216,217,218,219,220,221]; 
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
        'Digi Core Usecase Score' => 0,
        'Digi Infrastructure Score'	=> 0,
        'Computerization Score' => 0,
        'Capabilities and Permission Score' => 0,
        'ERP Process Quality Score' => 0,
        'ERP Maintenance Score' => 0,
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

<script>
    var ctx = $('#myChart');
    var chart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'radar', 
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
                    text: 'IT Quick Assessment'
                },
                legend: {
                    display: true
                }
            },
            scales: {
                r: {
                    min: 0,
                    max: 1,
                    suggestedMin: 0,
                    suggestedMax: 1,
                }
            },
        }
    });
</script>

<?php
$filter = $_GET['filter'] ?? 'all';
$dataProvider = Plants::filterDataProvider($filter, Plants::plant, ['pagination' => ['pageSize' => 100]]);

/** helper function for color interpolation */
function interpolate($r1, $g1, $b1, $r2, $g2, $b2, $blend) {
    if ($blend === null)
        return 'rgb(255,255,255)';
    if ($blend > 1) $blend = 1;
    if ($blend < 0) $blend = 0;
    $r = (1-$blend)*$r1 + $blend*$r2;
    $g = (1-$blend)*$g1 + $blend*$g2;
    $b = (1-$blend)*$b1 + $blend*$b2;
    return "rgb($r,$g,$b)";
}

$datasets = [];
$data = $dataProvider->getData();
$row = 1; $cnt = count($data) ?? 1;
foreach ($data as $item) {
    $col=1;
    foreach (range(216,221) as $kpi_id) {
        $value = PlantKpi::model()->findByAttributes(array('plants_id' => $item->id, 'kpi_id' => $kpi_id, 'year' => $year, 'month' => 0))->value ?? null;
        $datasets[] = [
            'label' => "$item->name - $kpi_id. (".Kpi::getKpiName($kpi_id).") for $year: Value: ".number_format($value*100,2)."%",
            'data' => [['x' => $col, 'y' => $row]],
            'backgroundColor' => interpolate(255,0,0,0,255,0, $value),
            'borderWidth' => 0,
            'width' => 1170/6,      // 6 is the number of columns (KPIs); the basic width was experimentally determined
            'height' => 1150/$cnt,  // $cnt is the number of rows (plants); the basic height was experimentally determined
            // 'width' => '({chart}) => (chart.chartArea || {}).width / 6 - 1',
            // 'height' => "({chart}) => (chart.chartArea || {}).height / 3 - 1",
        ];
        $col++;
    }
    $row++;
    // break;
};
?>

<div class="row-fluid">
    <div class="span5 chart site-charter-chart">
        <canvas id="digiStaff" width="400" height="300"></canvas>
    </div>
</div>

<?php
    $lean_staff = [
        'Digi Experts' => PlantKpi::namedKpiValue(237, $model->id),
        'Digi Manager' => PlantKpi::namedKpiValue(238, $model->id),
        'Digi Leader' => PlantKpi::namedKpiValue(239, $model->id),
        // 'total' => PlantKpi::namedKpiValue(144, $model->id),
    ];
    $offset = [0, (float)$lean_staff['Digi Experts'], $lean_staff['Digi Experts'] + $lean_staff['Digi Manager'], 0];
    $conn1 = [$offset[1], $offset[1], null, null];
    $conn2 = [null, $offset[2], $offset[2], null];
    // $conn3 = [null, null, $offset[2] + +$lean_staff['black belt'], $offset[2] + +$lean_staff['black belt']];
    ?>
<script>
    new Chart(document.getElementById("digiStaff"), {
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
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Digi Training'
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
</script>

<div class="chart-container">
    <h2>Digitalization Global Heatmap</h2>
    <canvas id="matrix-chart" width="400" height="400" ></canvas>
</div>
<script>
const chart2 = new Chart('matrix-chart', {
    type: 'matrix',
    data: { <?php echo "datasets: ".json_encode($datasets); ?> },
    options: {
        plugins: {
            legend: { display: false },
        },
        scales: {
        x: {
            display: false,
            min: 0.5,
            max: 6.5,
            offset: false
        },
      y: {
        display: false,
        min: 0.5,
        max: <?php echo $cnt+0.5; ?>
      }
    }
    }
});
</script>