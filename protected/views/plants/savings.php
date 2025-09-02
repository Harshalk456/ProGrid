<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Plants' => ['index'],
	'Savings'
];

$this->getMenu();

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

?>

<div class="pull-right">
	Filter
	<?php
		Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
		], ['filter' => $filter]);	
	?>
</div>

<h1><?php echo Pmp::getModelIconImg('Projects');?> Saving Projects</h1>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dataProvider,
	'type' => 'striped',
	'columns' => array(
        array(
			'name' => 'Name',
			'value' => function($data){ echo CHtml::link($data->name, array("Plants/view","id" => $data->id)); },
		),
		'division.name:text:Division',
		array(
			'name' => '#Projects',
			'value' => function($data) { echo count($data->projects); }
		),
		array(
			'name' => 'DoI 1',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 1)); }
		),		
		array(
			'name' => 'DoI 2',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 2)); }
		),		
		array(
			'name' => 'DoI 3',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 3)); }
		),		
		array(
			'name' => 'DoI 4',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 4)); }
		),		
		array(
			'name' => 'DoI 5',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 5)); }
		),		
		array(
			'name' => 'Planned Invest',
			'value' => function($data) { 
				// compute sum of expected savings (not of different levels of implementation)
				// @TODO: We want to the database to sum these values for us, but we do it manually for now
				$var_sum = 0;
				$prj = Projects::model()->findAll('plant_id='.$data->id);
				foreach ($prj as $p)
					$var_sum += $p->invest_planned;
				echo number_format($var_sum,2);
			}
		)
	),
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
	],
)); ?>

<div class="span7 offset2">
  	<canvas id="myChart" width="150" height="150" ></canvas>
</div>

<?php
	// generated data from php query code
	$dataProvider->getPagination()->pageSize=100;
	$plants = $dataProvider->getData(true);
	$data = [];
	// count the number of handouts per adventure; this can be even done in an SQL query but we do it here
	foreach ($plants as $plant) {
		$cnt = Projects::model()->count('plant_id='.$plant->id);
		if ($cnt > 0)
			$data[$plant->name] = $cnt;
	}
?>

<script>
	var ctx = $('#myChart');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'doughnut', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($data)); ?>,
			color: 'green',
			datasets: [{
				label: 'Projects per Plant',
				// backgroundColor: function(context) {
				// 	// context allows us to refer to data of the current chart such as the number of data items
				// 	return ['rgb(255, 99, 132)','green','yellow'];
				// },
				borderColor: 'black',
				borderWidth: 1,
				
				data: <?php echo json_encode(array_values($data)); ?>,
				backgroundColor: ['rgb(120,185,40)', 'rgb(230,0,50)', 'rgb(245,155,0)', 'rgb(255,215,0)', 'rgb(0,105,150)', 'rgb(0,150,220)', 'rgb(0,150,20)', 'rgb(0,150,120)', 'rgb(0,150,320)', 'rgb(0,150,420)']
			}]
		},

		// Configuration options go here
		options: {
			title: {
				display: true,
				text: 'Projects per Plant'
			},
			plugins: {
				legend: {
					position: "right",
					align: "middle"
				},
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			}
		}
	});
</script>