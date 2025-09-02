<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects' => ['/projects'],
	"Savings Global - $unit"
);

$this->getMenu();

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
$btns = [];
$bu = Plants::filterKeyValue('all', 'name', 'name', Plants::BU);

foreach ($bu as $k => $v) {
	array_push($btns, array('label' => $k, 'url' => array('plants/savingsL2tag','filter' => $k)));
}
$drillUrl = 'plants/savingsL2';
if ($unit==='tag') 
	$drillUrl = 'plants/savingsL2divtag';
?>

<div class="pull-right">
	Filter
	<?php 
		$this->widget('bootstrap.widgets.TbButtonGroup', array(
			'size' => 'small', // null, 'large', 'small' or 'mini'
			'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttons' => array(
				array('label' => 'div', 'url' => ['plants/savingsL1', 'unit' => 'division'], 'htmlOptions' => $unit==='division'?['class' => 'disabled']:[]),
				array('label' => 'BU',  'url' => ['plants/savingsL1', 'unit' => 'BU'], 'htmlOptions' => $unit==='BU'?['class' => 'disabled']:[]),
				array('label' => 'tag', 'url' => ['plants/savingsL1', 'unit' => 'tag'], 'htmlOptions' => $unit==='tag'?['class' => 'disabled']:[]),
				array('label' => '', 'htmlOptions' => ['class' => 'invisible']),
				array('label' => 'MPS', 'url' => array($drillUrl, 'filter' => 'MPS')),
				array('label' => 'LPT', 'url' => array($drillUrl, 'filter' => 'LPT')),
				array('label' => 'FHT', 'url' => array($drillUrl, 'filter' => 'FHT')),
				array('label' => 'HRT',  'url' => array($drillUrl, 'filter' => 'HRT')),
				array('label' => 'SFT', 'url' => array($drillUrl, 'filter' => 'SFT')),
				array('label' => 'FT',  'url' => array($drillUrl, 'filter' => 'FT')),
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
	?>
</div>

<h1>Saving Projects <small>Summary (<?php echo $unit;?> L1)</small></h1>

<?php
	// let the service function in model Projects do all computation and massive assign 
	// the resulting variables into the local namespace
	extract(Projects::computeSavings($dataProvider));
?>

<?php $this->renderPartial('_savingsLwidget', array(
	'scope_title' => 'world wide',
	'scope_subtitle' => 'GEA',
	'project_cnt' => $project_cnt,
	'validated_savings' => $validated_savings,
	'plan' => $plan,
	'realize' => $realize,
	'total_saving' => $potential_by_year,
	'year' => '2020-'.Pmp::currentYear, // note that year is used as a string lable (not a number)
	'saving_target' => $saving_target,
));?>

<?php
	extract(Projects::breakDownSavingsDoi($projects, $unit));
?>

<br>
<div class="overflow">
<table class="table table-striped">
<thead><tr>
<?php  
	foreach ($columnHeader as $header) { echo CHtml::tag('th', ['style' => 'text-align: right;'], $header); } ?>
	<th>DoI5/Target</th>
</tr></thead>
<tbody>
<?php 
	// render the table with the nexted array div and col_header
	
	// compute the sum of columns
	$sum_row = array_fill(0, 7, 0);

	foreach ($division as $i => $d) {
		echo "<tr>";
		// div mode
		$link = $i;
		if ($unit === 'division') 
			$link = CHtml::link($i, array('plants/savingsL2', 'filter' => $i));
		if ($unit === 'BU') 
			$link = CHtml::link($i, ['plants/savingsL2', 'filter' => $i, 'unit' => 'BU']);
		echo CHtml::tag('td', [], $link);

		foreach ($d as $c)
			echo CHtml::tag('td', ['style' => 'text-align: right;'], number_format($c, 2));
		// add custom column for computed achievement rate
		if ($d[0] > 0 && $unit != "tag")
			echo CHtml::tag('td', ['style' => 'text-align: right;'], number_format($d[6]/$d[0]*100, 2)." %");
		else
			echo CHtml::tag('td', ['style' => 'text-align: right;'], "N/A");

		// compute the sum of the number columns
		for ($i=0; $i<7; $i++)
			$sum_row[$i] += $d[$i];
		echo "</tr>";
	}
	echo '<tr><td><b>Total</b></td>';
	foreach ($sum_row as $c) 
		echo CHtml::tag('td', ['style' => 'text-align: right; font-weight: bold;'], number_format($c, 2));
?>
</tr></tbody></table>
</div>

<?php $this->renderPartial('_savingsLwaterfall', array(
	'doi' => $doi,
	'offset' => $offset,
	'saving_target' => $saving_target,
));?>
