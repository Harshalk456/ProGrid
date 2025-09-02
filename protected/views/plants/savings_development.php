<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects' => ['Projects/index'],
	'Saving Development',
);

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
$project_type_json = json_encode($project_types);

$urlHelper = function(array $keyvalues ) use ($filter, $project_type_json) : array {
	// populate url with standard values
	$url = ['plants/savingsDevelopment', 'filter' => $filter];
	// overwrite the selected one
	foreach ($keyvalues as $key => $value) {
		if ($key !== null)
			$url[$key] = $value;
	}
	return $url;
};
?>

<div class="pull-right">
	Filter
	<?php
		Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
		], ['filter' => $filter]);

		echo " ";
		Pmp::createProgramButtons($urlHelper);
	?>
</div>

<h1>Saving Development</h1>

<p>Burn-up chart showings development of savings for project with any DoI, >=Doi3 (ongoging), >=Doi4 (finished), and DoI5 (evaluated)</p>

<?php
	$dataProvider->getPagination()->pageSize = 2000;	// process no more than 1000 projects

	$projects = $dataProvider->getData(true);
	extract(Projects::computeSavingDevelopment($projects, $_GET['filter'] ?? "all"));
?> 

<!-- The Chart  -->

<div width="40%">
  <canvas id="myChart" width="200" height="100" ></canvas>
</div>
<script>
	var ctx = $('#myChart');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'line', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode($labels); ?>,
//			color: 'green',
			datasets: [{
				cubicInterpolationMode: 'monotone',
				label: 'Savings Target',
				borderColor: 'rgb(0,0,255)',
				backgroundColor: 'rgba(0,255,255,0)',
				borderWidth: 4,
				fill: true,
				radius: 0,
				display: 'auto',
				data: <?php echo json_encode($saving_target); ?>
			},{
			label: 'Savings DoI5',
				cubicInterpolationMode: 'monotone',
				borderColor: 'rgb(120,185,40)',
				backgroundColor: 'rgb(228,245,208)',
				borderWidth: 2,
				fill: true,			
				data: <?php echo json_encode($doi5); ?>
			},{
			label: 'Savings DoI4',
				cubicInterpolationMode: 'monotone',
				borderColor: 'rgb(255,215,0)',
				backgroundColor: 'rgb(255,247,204)',
				borderWidth: 2,
				fill: true,
				data: <?php echo json_encode($doi4); ?>
			},{
			label: 'Savings DoI3',
				cubicInterpolationMode: 'monotone',
				borderColor: 'rgb(180,113,0)',
				backgroundColor: 'rgb(255,197,96)',
				borderWidth: 2,
				fill: true,
				data: <?php echo json_encode($doi3); ?>
			},{
				cubicInterpolationMode: 'monotone',
				label: 'Savings Potential',
				borderColor: 'rgb(230,0,50)',
				backgroundColor: 'rgb(255,199,211)',
				borderWidth: 2,
				fill: true,
				data: <?php echo json_encode($potential); ?>
			},
			]
		},
		// Configuration options go here
		options: {
			plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				},
				title: {
				display: true,
				text: 'Commulative Savings'
				},
			}
		}
	});
</script>

<h2>Cost Savings per Division</h2>
<?php 
	extract(Projects::breakDownSavingsDoi($projects, 'division'));
	
	$this->renderPartial('_savingsLxTable', [
		'columnHeader' => $columnHeader, 
		'division' => $division, 
		'showempty' => false, 
		'group' => 'division', 
		'urlHelper' => function($keyvalues) use ($filter) { return ['plants/savingsDevelopment', 'filter' => $filter]; }, 
	]); 
?>