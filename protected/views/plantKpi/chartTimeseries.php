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
        echo "Plant: ".CHtml::dropDownList('plants_id', $plants_id, CHtml::listData(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name'));
		// echo " KPI:".CHtml::dropDownList('KPI', $kpi, CHtml::listData(Kpi::model()->findAll(), 'id', 'name'));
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
        echo " CHART: ".CHtml::dropDownList('chart_type',$chart_type, ['bar' => 'bar', 'line' => 'line', 'table' => 'table'], ['class' => 'span1']);
        $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
            'icon' => 'icon-refresh customize-icon-label',
			'label' => '',
            'htmlOptions' => ['class' => 'btn-progrid-primary'],
		));
    $this->endWidget();

    $items = PlantKpi::model()->findAllByAttributes(array('kpi_id' => $kpi, 'month' => '0', 'plants_id' => $plants_id), 
        ['order' => 'year asc']);

    // now map plants-values to an array
    $data = [];
    $KPI = Kpi::model()->findByPk($kpi);
    foreach ($items as $item) {
        if ($KPI->unit == 'LC')
            $data[$item->year] = $item->getEuroValue();
        else
            $data[$item->year] = $item->value;
    }
    ksort($data);
?>
</div>

<h1><?php echo Pmp::getModelIconImg($this); ?> KPI Time Series <small><?php echo Plants::model()->findByPk($plants_id)->name; ?></small></h1>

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
                fill: true,
                lineTension: 0.5,
                borderColor: "rgba(0,0,0,0)",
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

<hr>
<?php echo "<pre>Settings KPI-ID: $kpi   Cnt Values: ".count($data)."  KPI entries Values: ".count($items)."  YEAR: all   PLANTS: $plants_id   CHARTTYPE: $chart_type</pre>"; ?>