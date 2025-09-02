<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	'KPI Overview',
);

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

?>

<div class="pull-right">
KPI: <?php echo CHtml::dropDownList('KPI',$kpi,CHtml::listData(Kpi::model()->findAll(),'id','name')); ?>
</div>

<script>
  $('#KPI').on('change', function() {
    // FIXME: we need to use relative URL here instead of absolute URL with localhost
    window.location.href = "<?php echo $this->createUrl('plants/kpibars');?>&kpi="+this.value;
  });
</script>

<?php
    $items = PlantKpi::model()->findAllByAttributes(['kpi_id' => $kpi, 'year' => '2019', 'month' => '0'], ['order' => 'value desc']);

    // now map plants-values to an array
    $data = [];
    foreach ($items as $item) {
        $data[$item->plants->name] = $item->value;
    }
?>

<h1>KPI Bars for <?php echo count($items); ?> plants</h1>

<div class="span11">
	<canvas id="myChart" width="400" height="200" ></canvas>
</div>
		
<script>
	var ctx = $('#myChart');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($data)); ?>,
			color: 'green',
			datasets: [{
				label: '<?php echo Kpi::model()->findByPk($kpi)->name; ?>',
				borderColor: 'black',
				borderWidth: 1,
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