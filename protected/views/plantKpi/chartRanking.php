<?php
/* @var $this PlantKpiController */
/* @var (see controller) */

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
?>

<div class="pull-right">
<?php
    // we might want to refactor this following inline form into a model widget (partial view) as multiple use cases are expected
    $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array('id' => 'kpichart-form',));
        echo "Plants: ".CHtml::dropDownList('plants', $plants, Plants::listFilter(), ['class' => 'span1']);
        echo " KPI:".CHtml::dropDownList('category',$_POST['category'] ?? 0, Kpi::listCategories(), array(
            'class' => 'span1',
            'ajax' => array(
                'type' => 'POST', // request type
                'url' => CController::createUrl('Kpi/dynamicCategory'), // url to call for the ajax update of the dropdown specified under 'update'
                'update' => '#KPI' , // selector to update the dropdown control
                )
            )); 
        if (!isset($_POST['category']))
            echo CHtml::dropDownList('KPI', $kpi, CHtml::listData(Kpi::model()->findAll(), 'id', 'name'));
        else            
            echo CHtml::dropDownList('KPI', $kpi, CHtml::listData(Kpi::model()->findAllByAttributes(['category' => $_POST['category']]), 'id', 'name'));
        echo " Year: ".CHtml::dropDownList('year' ,$year,CHtml::listData(PlantKpi::model()->findAll(['distinct' => true, 'order' => 'year asc']), 'year','year'), ['class' => 'span1']);
        echo " Chart: ".CHtml::dropDownList('chart_type',$chart_type, ['bar' => 'bar','line' => 'line','doughnut' => 'doughnut', 'pie' => 'pie', 'table' => 'table'], ['class' => 'span1']);
        $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
            'icon' => 'icon-refresh customize-icon-label',
			'label' => '',
            'htmlOptions' => ['class' => 'btn-progrid-primary'],
		));
    $this->endWidget();

    // extract data for current setting; this could also be done in the controller
    if ($plants === 'all')
        $items = PlantKpi::model()->findAllByAttributes(['kpi_id' => $kpi, 'year' => $year, 'month' => '0'], ['order' => 'value desc']);
    else {
        $reference = Plants::filterColumn($plants, 'id'); // we can use a nice selector here to pick a peer group for average
        if (count($reference) === 0)
            $items = [];
        else
            $items = PlantKpi::model()->findAllByAttributes(array('kpi_id' => $kpi, 'year' => $year, 'month' => '0', 'plants_id' => $reference), ['order' => 'value desc']);
    }

    // now map plants-values to an array
    $start = hrtime(true);
    $data = [];
    $KPI = Kpi::model()->findByPk($kpi);
    foreach ($items as $item) {
        if ($KPI->unit == 'LC')
            $data[$item->plants->name] = $item->getEuroValue();
        else
            $data[$item->plants->name] = $item->value;
    }
    arsort($data);
?>
</div>

<h1><?php echo Pmp::getModelIconImg($this); ?> KPI Ranking<small> <?php echo count($items); ?> plants</small></h1>
<?php if ($chart_type=="table") echo Pmp::keyValueTable($data, 'Year', Kpi::model()->findByPk($kpi)->name);?>
<div class="span11">
  	<canvas id="kpichart" width="400" height="200" ></canvas>
</div>

<script>
    // automate change procedure
    $('SELECT').on('change', function() {
        // the dropdown 'category' has its own ajax handler
        if (this.id != 'category')
            $('form').submit();
    });
	var ctx = $('#kpichart');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: '<?php echo $chart_type; ?>', // 'bar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($data)); ?>,
			color: 'green',
			datasets: [{
				label: '<?php echo Kpi::model()->findByPk($kpi)->name; ?>',
				backgroundColor: "rgba(0,150,220,1.0)",
                borderColor: 'black',
				borderWidth: 0,
				data: <?php echo json_encode(array_values($data)); ?>
			}]
		},

		// Configuration options go here
		options: {
			plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			}
		}
	});
</script>
