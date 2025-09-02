<?php
/* @var $this PlantsController */
/* @var $dataProvider Plants */
/* @var $year  */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	'TMO Prepare Tool',
);
?>   

<div class="pull-right">
<?php 
    $month = $_GET['month'] ?? date('m');
	$start_year = $_GET['start_year'] ?? Pmp::lastYear;
	$duration = $_GET['duration'] ?? 4;
    // count number of existing items
    $cnt = PlantKpi::getKpiAggregation('count', Kpi::tmo_savings_actual, null, $year, $month);
    $this->widget('bootstrap.widgets.TbButtonGroup', [
        'size' => 'small', 
        'type' => 'null', 
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttons' => [
			['label' => "Freeze ($cnt) for $year/$month", 'url' => ['plants/tmoPrep', 'cmd' => 'compute_actual', 'year' => "year", 'month' => $month], 'visible' => UserIdentity::hasRole('admin')],
			['label' => '', 'htmlOptions' => ['class' => 'invisible']],
            ['label' => 'current', 'url' => ['plants/tmoPrep']],
            ['label' => 'Analysis', 'url' => ['plants/tmoPrepAnalysis']],
            ['label' => 'View Table', 'url' => ['plants/kpiTmotable']],
			['label' => '', 'htmlOptions' => ['class' => 'invisible']],
            ['label' => 'Edit FY'.Pmp::lastYear, 'url' => ['plants/updateTmoSavingActual']],
			['label' => '', 'htmlOptions' => ['class' => 'invisible']],
            ['label' => 'Project Download', 'url' => ['projects/download']],
		],
	]);
	echo "<br>";
	echo "Time Window ";
    $this->widget('bootstrap.widgets.TbButtonGroup', [
        'size' => 'small', 
        'type' => 'null', 
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttons' => [
			['label' => 'Start', 'items' => [
				['label' => '2019', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => '2019', 'duration' => $duration]],
				['label' => '2020', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => '2020', 'duration' => $duration]],
				['label' => '2021', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => '2021', 'duration' => $duration]],
				['label' => '2022', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => '2022', 'duration' => $duration]],
				['label' => '2023', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => '2023', 'duration' => $duration]],
				['label' => '2024', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => '2024', 'duration' => $duration]],
			]],
			],]);
			$this->widget('bootstrap.widgets.TbButtonGroup', [
				'size' => 'small', 
				'type' => 'null', 
				'htmlOptions' => ['class' => 'filter-btn'],
				'buttons' => [			
            ['label' => 'Duration', 'items' => [
				['label' => '+1', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => $start_year, 'duration' => '1']],
				['label' => '+2', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => $start_year, 'duration' => '2']],
				['label' => '+3', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => $start_year, 'duration' => '3']],
				['label' => '+4', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly', 'start_year' => $start_year, 'duration' => '4']],
			]],
		],
	]);
?>
</div>

<h1>TMO Prepare Monthly</h1>

<pre>
<?php
	// compute the savings with a breakdown on plants/month over the given time period
	$tmo = Projects::computeTmoForecast(Projects::model()->findAllByAttributes(['projects_types_id' => [1,2,3,4]]), $start_year, $start_year + $duration);
?>
</pre>

<?php
// render the data in a table
echo "<table class='table table-striped'><thead>";
echo "<tr>";
// sort results by increasing id
usort($tmo, function($a, $b) { return $a['id'] <=> $b['id'];});
// render the header
foreach (['id', 'name'] as $col)
	echo CHtml::tag('th', [], $col);
echo CHtml::tag('th', [], 'Potential');
foreach ($tmo[1] as $id => $cell)
	if (is_int($id))
		echo CHtml::tag('th', [], "$id(".(int)((($id-1)/12)+$start_year)."/".((($id-1) % 12 ) +1).")");
	else
		echo CHtml::tag('th', [], $id);
echo "</tr></thead><tbody>";
foreach ($tmo as $row) {
	echo "<tr>";
	foreach (['id', 'name'] as $col)
		echo CHtml::tag('td', [], $row[$col]);
	// add a control column
	$control_sum = 0;
	foreach (array_merge(range(1, $duration * 12), ['before', 'after']) as $i)
		$control_sum += $row[$i];
	echo CHtml::tag('td', [], number_format($control_sum, 2));
	// render the core part
	foreach ($row as $cell)
		if (is_float($cell))
			echo CHtml::tag('td', [], number_format($cell, 2));
		else
			echo CHtml::tag('td', [], ($cell));
	// TMO Copy-Paste Prep Stage
	$str = "";
	// use the first 12 columns (starting with start_year)
	foreach (range(1, 12) as $idx) {
		// 
		$str .= $row[$idx];
		$str .= "\t";
		// add an empty column every quarter to conform with TMOs layout
		if ($idx > 1 && $idx < 12 && $idx % 3 == 0)
			$str .= "\t";
	}
	echo CHtml::tag('td', [], 
		CHtml::textField("", $str)); //, ['class' => "span2 $cssValueColumn", 'style' => 'text-align: right;']); 
	echo "</tr>\n";
}
echo "</tbody></table>";
?>

<p>For copying data from ProGrid to TMO via clipboard, one needs to align data in quarterly blocks (Jan-Mar, Apr-Jun, etc.) as TMO has column with quarterly aggregation. After 12 months, an additional column for sum of the year needs to be taken into Account.
From example tests with the web interface and with excel, it was observed, that these computed columns do not accept data but must be taken into account in arranging the source data. Therefore, one needs to insert an empty column in the prepared data.</p>
