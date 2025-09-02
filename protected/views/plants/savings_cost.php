<?php
/* @var $this PlantsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Projects' => ['index'],
	'Cost Savings Actuals Status'
];

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
$project_type_json = json_encode($project_types);
$urlHelper = function(array $keyvalues ) use ($filter, $project_type_json) : array {
	// populate url with standard values
	$url = ['plants/savingscost', 'filter' => $filter];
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
		// echo " ";
	?>
</div>

<div>
	<h1>Cost Savings Actuals Status <small>Productivity and FoF</small></h1>
	<p>This view is rewritten to high-light saving contributions by plant with 
		focus on the Productivity and Factory of the Future (FoF) program. 
		Moreover, the right columns extract the saving contribution of this 
		year against the yearly target (where many other dashboards adress 
		the progress against the Mission 26 objectives in a multi-year view.
	</p>
<?php 
const ALL_TYPES = [1,2,3,4];
const ONLY_PRODUCTIVITY = [1]; 
const ONLY_FOF = [2,3,4];

$this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dataProvider,
	'type' => 'striped',
	'columns' => array(
        array(
			'name' => 'Name',
			'value' => function($data){ echo CHtml::link($data->name, array("plants/view", "id" => $data->id)); },
		),
		'division.name:text:Division',
		[
			'header' => 'Target Productivity '.Pmp::currentYear,
			'value' => function($data) use($project_types) {
				echo number_format(PlantKpi::getKpiAggregation('sum', Kpi::saving_target, $data->id, range(1900, Pmp::currentYear)), 2);
			},
		],
		[
			'header' => 'Target FoF '.Pmp::currentYear,
			'value' => function($data) use($project_types) {
				echo number_format(PlantKpi::getKpiAggregation('sum', Kpi::fof_target, $data->id, range(1900, Pmp::currentYear)), 2);
			},
		],
		[
			'header' => 'Target All '.Pmp::currentYear,
			'value' => function($data) use($project_types) {
				echo number_format(PlantKpi::getKpiAggregation('sum', [Kpi::saving_target, Kpi::fof_target], $data->id, range(1900, Pmp::currentYear)), 2);
			},
		],
		[
			'header' => 'DoI5 Productivity',
			'value' => function($data) use($project_types) {
				$value = 0;
				foreach ($data->projects as $prj) {
					if ($prj->doi == 5 && in_array($prj->projects_types_id, ONLY_PRODUCTIVITY))
						$value += $prj->cost_actual;
				}
				echo number_format($value, 2);
			},
		],
		[
			'header' => 'DoI5 FoF',
			'value' => function($data) use($project_types) {
				$value = 0;
				foreach ($data->projects as $prj) {
					if ($prj->doi == 5 && in_array($prj->projects_types_id, ONLY_FOF))
						$value += $prj->cost_actual;
				}
				echo number_format($value, 2);
			},
		],
		[
			'header' => 'DoI5 all',
			'value' => function($data) use($project_types) {
				$value = 0;
				foreach ($data->projects as $prj) {
					if ($prj->doi == 5 && in_array($prj->projects_types_id, ALL_TYPES))
						$value += $prj->cost_actual;
				}
				echo number_format($value, 2);
			},
		],
		[
			'name' => 'Savings Actual',
			'value' => function($data) { 
				echo number_format($data->SavingsActual, 2);
			},
		],
		'savingsTarget:Cur:Total Saving Potentials (all DoI)',
		array(
			'name' => 'Savings before '.PmP::currentYear,
			'value' => function($data) { 
				$lastSaving = PlantKpi::getKpiAggregation('sum', KPI::savings_achievement, $data->id, Pmp::lastYear, 0);
				echo number_format($lastSaving, 2);
			},
		),
		array(
			'header' => 'Savings this year',
			'value' => function($data) use($project_types) {
				$lastSaving = PlantKpi::getKpiAggregation('sum', KPI::savings_achievement, $data->id, Pmp::lastYear, 0);
				$value = 0;
				foreach ($data->projects as $prj) {
					if ($prj->doi == 5 && in_array($prj->projects_types_id, ALL_TYPES))
						$value += $prj->cost_actual;
				}
				echo number_format($value - $lastSaving, 2);
			},
		),
		array(
			'header' => 'Target for This Year',
			'value' => function($data) { 
				$thisTarget = PlantKpi::getKpiAggregation('sum', [KPI::saving_target, KPI::fof_target], $data->id, Pmp::currentYear, 0);
				echo number_format($thisTarget, 2);
			},
		),
	),
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
	],
)); ?>
</div>

<?php
	// generated data from php query code
	$dataProvider->getPagination()->pageSize=100;

	extract(Projects::computeSavings($dataProvider));

	// render the waterfall
	$this->renderPartial('_savingsLwaterfall', array(
		'doi' => $doi,
		'offset' => $offset,
		'saving_target' => $saving_target,
	));
?>