<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects' => ['/projects'],
	'Savings Global' => ['plants/savingsL1','unit' => 'tag'],
	'by Tags for Business Units'
);

$this->getMenu();

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
$btns = [];
$bu = Plants::filterKeyValue('all', 'name', 'name', Plants::BU);
foreach ($bu as $k => $v) {
	array_push($btns, array('label' => $k, 'url' => array('plants/savingsL2tag','filter' => $k)));
}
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
				array('label' => 'BACK', 'icon' => 'chevron-left', 'url' => ['plants/savingsL1', 'unit' => 'tag']),
			),
		));

		$this->widget('bootstrap.widgets.TbButtonGroup', array(
			'size' => 'small', // null, 'large', 'small' or 'mini'
			'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttons' => array(
				array('label' => 'tag by BU', 'items' => $btns),
			),
		));

		$this->widget('bootstrap.widgets.TbButtonGroup', array(
			'size' => 'small', // null, 'large', 'small' or 'mini'
			'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttons' => array(
				array('label' => 'by plant', 'url' => ['plants/savingsL2', 'filter' => $filter, 'unit' => 'BU']),
			),
		));
	?>
</div>

<h1>Saving Projects <small>BU <?php echo $filter;?> Tag (L2)</small></h1>

<?php
	// let the service function in model Projects do all computation and massive assign 
	// the resulting variables into the local namespace
	extract(Projects::computeSavings($dataProvider));
?>

<?php $this->renderPartial('_savingsLwidget', array(
	'scope_title' => $filter,
	'scope_subtitle' => 'Business Unit',
	'project_cnt' => $project_cnt,
	'validated_savings' => $validated_savings,
	'plan' => $plan,
	'realize' => $realize,
	'total_saving' => $potential_by_year,
	'year' => '2020-'.Pmp::currentYear, // note that year is used as a string lable (not a number)
	'saving_target' => $saving_target,
));?>

<?php
	extract(Projects::breakDownSavingsDoi($projects, 'tag'));
?>

<h2>Savings by Tags</h2>
<br>
<div class="overflow">
<table id="t" class="table table-striped">
<thead><tr>
<?php  
	foreach ($columnHeader as $header) { echo CHtml::tag('th', ['style' => 'text-align: right;'], $header); } ?>
</tr></thead>
<tbody>
<?php 
	// render the table with the nexted array div and col_header
	foreach ($division as $i => $d) {
		echo "<tr>";
		echo CHtml::tag('td', [], $i);
		foreach ($d as $c)
			echo CHtml::tag('td', ['style' => 'text-align: right;'], number_format($c,2));
		echo "</tr>";
	}
?>
</tbody></table>
</div>

<button id="copy" class="btn btn-primary"><i class="icon-file icon-white"></i> Copy</button>

<script>
	// add event handler to our "copy" button
	$('#copy').on('click', function() { copyToClipboard($('#t')[0]);	});
</script>

<?php $this->renderPartial('_savingsLwaterfall', array(
	'doi' => $doi,
	'offset' => $offset,
	'saving_target' => $saving_target,
));?>