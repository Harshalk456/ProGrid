<?php
/* @var $this PlantKpiController */
/* @var (see controller) */

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
?>

<div class="pull-right">
<?php
    // we might want to refactor this following inline form into a model widget (partial view) as multiple use cases are expected
    $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', ['id' => 'kpichart-form']);
        echo 'Plants: '.CHtml::dropDownList('plants', $plants, Plants::listFilter(), ['class' => 'span1']);
        echo ' KPI1:'.CHtml::dropDownList('KPI', $kpi, CHtml::listData(Kpi::model()->findAll(), 'id', 'name'));
        echo ' KPI2:'.CHtml::dropDownList('KPI2', $kpi2, CHtml::listData(Kpi::model()->findAll(), 'id', 'name'));
        echo ' YEAR: '.CHtml::dropDownList('year', $year, CHtml::listData(PlantKpi::model()->findAll(['distinct' => true, 'order' => 'year asc']), 'year', 'year'), ['class' => 'span1']);
        $this->widget('bootstrap.widgets.TbButton', [
            'buttonType' => 'submit',
            'icon' => 'icon-refresh customize-icon-label',
            'label' => '',
            'htmlOptions' => ['class' => 'btn-progrid-primary'],   
        ]);
    $this->endWidget();

    // extract data for current setting; this could also be done in the controller
    if ($plants === 'all') {
        $items = PlantKpi::model()->findAllByAttributes(['kpi_id' => $kpi, 'year' => $year, 'month' => '0'], ['order' => 'value desc']);
        $items2 = PlantKpi::model()->findAllByAttributes(['kpi_id' => $kpi2, 'year' => $year, 'month' => '0'], ['order' => 'value desc']);
    } else {
        $reference = Plants::filterColumn($plants, 'id', Plants::plant);
        if (count($reference) === 0) {
            $items = [];
            $items2 = [];
        } else {
            // get two data stream to be shown in the plot
            // FTE
            $items = PlantKpi::model()->findAllByAttributes(['kpi_id' => $kpi, 'year' => $year, 'month' => '0', 'plants_id' => $reference], ['order' => 'value desc']);
            // inventory
            $items2 = PlantKpi::model()->findAllByAttributes(['kpi_id' => $kpi2, 'year' => $year, 'month' => '0', 'plants_id' => $reference], ['order' => 'value desc']);
        }
    }

    $saComparison = [];
    $colors = [
        'FHT' => 'rgb(120,185,40)',
        'LPT' => 'rgb(230,0,50)',
        'FT' => 'rgb(245,155,0)',
        'HRT' => 'rgb(255,215,0)',
        'SFT' => 'rgb(0,105,150)',
        'MPS' => 'rgb(0,150,220)',
    ];
    // now map plants-values to an array
    foreach ($items as $item) {
        foreach ($items2 as $item2) {
            // we only copy matching entries into the scatterplot
            if ($item->plants_id == $item2->plants_id && $item->value > 0 && $item2->value > 0) {
                $saComparison[] = ['label' => $item->plants->name, 'data' => [['x' => $item->value, 'y' => $item2->value, 'r' => 3]],
                'backgroundColor' => $colors[$item->plants->divisionname] ?? 'rgb(146,146,146)',
            ];
            }
        }
    }
?>
</div>

<h1><?php echo Pmp::getModelIconImg($this); ?> KPI Versus Plot<small> <?php echo count($items); ?> plants</small></h1>

<div class="span11">
  	<canvas id="vsplot" width="400" height="200" ></canvas>
</div>
<script>
    $('SELECT').on('change', function(){
        $('form').submit();
    });    

	var ctx = $('#vsplot');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bubble', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			color: 'yellow',
			datasets: <?php echo json_encode($saComparison); ?>, 
		},
		// Configuration options go here
		options: {
            scales: {
                x: {
                    id: 'left-x-axis',
                    type: 'linear',
                },
                y: {
                    id: 'left-y-axis',
                    type: 'linear',
                    position: 'left'
                }
            }, 
        },
	});
</script>