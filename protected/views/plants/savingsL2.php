<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */
/* @var $unit select to configure if view is rendered for division or bu */

$this->breadcrumbs = array(
	'Projects' => ['/projects'],
	'Savings Global' => array('plants/savingsL1', 'unit' => $unit),
	"$unit"
);

$this->getMenu();

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

$year = Pmp::currentYear;
?>


<?php 
	// we may show a button per factory for drill down rather the horizontal navigation to the devisions
	$btn_array = array(array('label' => 'BACK', 'icon' => 'chevron-left', 'url' => ['plants/savingsL1']));
	$data = $dataProvider->getData(true);
	foreach ($data as $plant)
		array_push($btn_array, array('label' => $plant->name, 'url' => array('plants/savingsL3','filter' => $plant->id)));
?>

<div class="pull-right">
	Filter 
	<?php 
		$this->widget('bootstrap.widgets.TbButtonGroup', array(
			'size' => 'small', // null, 'large', 'small' or 'mini'
			'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttons' => array(
				array('label' => 'BACK', 'icon' => 'chevron-left', 'url' => array('plants/savingsL1', 'unit' => $unit)),
				array('label' => '', 'htmlOptions' => ['class' => 'invisible']),
				array('label' => 'MPS', 'url' => ['plants/savingsL2', 'filter' => 'MPS'], 'htmlOptions' => $filter === 'MPS' ? ['class' => 'disabled'] : []),
				array('label' => 'LPT', 'url' => ['plants/savingsL2', 'filter' => 'LPT'], 'htmlOptions' => $filter === 'LPT' ? ['class' => 'disabled'] : []),
				array('label' => 'FHT', 'url' => ['plants/savingsL2', 'filter' => 'FHT'], 'htmlOptions' => $filter === 'FHT' ? ['class' => 'disabled'] : []),
				array('label' => 'HRT', 'url' => ['plants/savingsL2', 'filter' => 'HRT'], 'htmlOptions' => $filter === 'HRT' ? ['class' => 'disabled'] : []),
				array('label' => 'SFT', 'url' => ['plants/savingsL2', 'filter' => 'SFT'], 'htmlOptions' => $filter === 'SFT' ? ['class' => 'disabled'] : []),
				array('label' => 'FT', 'url' => ['plants/savingsL2', 'filter' => 'FT'], 'htmlOptions' => $filter === 'FT' ? ['class' => 'disabled'] : []),
				array('label' => '', 'htmlOptions' => ['class' => 'invisible']),
				$unit === 'division' ?
					array('label' => 'by tag', 'url' => array('plants/savingsL2divtag', 'filter' => $_GET['filter']))
					:
					array('label' => 'by tag',  'url' => array('plants/savingsL2tag', 'filter' => $_GET['filter'])),
				),
		));
	?>
</div>

<h1>Saving Projects <small><?php echo "$unit ".$_GET['filter'];?> (L2)</small></h1>

<?php
	// let the service function in model Projects do all computation and massive assign 
	// the resulting variables into the local namespace
	extract(Projects::computeSavings($dataProvider));
?>

<?php $this->renderPartial('_savingsLwidget', array(
	'scope_title' => $_GET['filter'],
	'scope_subtitle' => $unit,
	'project_cnt' => $project_cnt,
	'validated_savings' => $validated_savings,
	'plan' => $plan,
	'realize' => $realize,
	'total_saving' => $potential_by_year,
	'year' => '2020-'.Pmp::currentYear, // note that year is used as a string lable (not a number)
	'saving_target' => $saving_target,
));?>

<div class="overflow">
<h2>Savings by Plant</h2>
<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dataProvider,
	'type' => 'striped',
	'columns' => array(
        array(
			'name' => 'Name',
			'value' => function($data){ echo CHtml::link($data->name, array("plants/savingsL3", "filter" => $data->id)); },
		),
		array(
			'name' => 'Total Identified potential',
			'value' => function($data) { echo number_format($data->getSavingsTarget(),2); },
		),
		array(
			'name' => 'Doi1',
			'value' => function($data) { echo number_format($data->getTargetDoi1(),2); },
			'footer' => number_format($doi['DoI1'],2),
		),
		array(
			'name' => 'Doi2',
			'value' => function($data) { echo number_format($data->getTargetDoi2(),2); },
			'footer' => number_format($doi['DoI2'],2),
		),
		array(
			'name' => 'Doi3',
			'value' => function($data) { echo number_format($data->getTargetDoi3(),2); },
			'footer' => number_format($doi['DoI3'],2),
		),
		array(
			'name' => 'Doi4',
			'value' => function($data) { echo number_format($data->getTargetDoi4(),2); },
			'footer' => number_format($doi['DoI4'],2),
		),
		array(
			'name' => 'Doi5',
			'value' => function($data) { echo number_format($data->getTargetDoi5(),2); },
			'footer' => number_format($doi['DoI5'],2),
		),
		array(
			'name' => 'Target Cost Savings until '.$year,
			'value' => function($data) use ($year) {
				echo number_format($data->getCostSavingTarget($year),2);
			},
			'footer' => number_format($saving_target,2),
		),
		array(
			'name' => 'Potential Savings until '.$year,
			'value' => function($data) use ($year) { echo number_format($data->getSavingsTargetForYear($year),2); },
			'footer' => number_format($potential_by_year,2),
		),
		array(
			'name' => 'Target Doi5 Reached',
			'value' => function($data) use ($year) { 
				if ($data->getCostSavingTarget($year) <= $data->getTargetDoi5())
					echo Pmp::trafficLights('g');
				else if ($data->getCostSavingTarget($year) <= ($data->getTargetDoi5()+$data->getTargetDoi4()))
					echo Pmp::trafficLights('y');
				else 
					echo Pmp::trafficLights('r');
			},
		),
		array(
			'name' => 'Target Achievable',
			'value' => function($data) use ($year) {
				if ($data->getCostSavingTarget($year) <= $data->getTargetDoi3($year) + $data->getTargetDoi4() + $data->getTargetDoi5())
					echo Pmp::trendArrow('g');
				else if ($data->getCostSavingTarget($year) <= 0.8*($data->getTargetDoi3($year) + $data->getTargetDoi4() + $data->getTargetDoi5()))
					echo Pmp::trendArrow('y');
				else 
					echo Pmp::trendArrow('r');
			},
		)

	),
)); ?>
</div>


<?php $this->renderPartial('_savingsLwaterfall', array(
	'doi' => $doi,
	'offset' => $offset,
	'saving_target' => $saving_target,
));?>