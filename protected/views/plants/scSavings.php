<?php
/* @var $this PlantsController */

Yii::app()->ytk->register('chartjs');
?>

<h1>Supply Chain Projects <small>by Regions</small></h1>

<?php
$project_types = [5];

$savings = Projects::computeSavings($dataProvider, $project_types, []);

// create a nested array that will holds the data to be visualized
$col_header = ['SC Region', '# Projects', 'Identified Potential', 'DoI1', 'DoI2', 'DoI3', 'DoI4', 'DoI5'];

$rows = array_keys(
    CHtml::listData(Plants::model()->active()->findAllByAttributes(['orga_level_id' => Plants::scregion]), 'name', 'name')
);

// fill the resulting data array with empty data
$data = [];

foreach ($rows as $row) {
    $data[$row] = array_fill(0, 7, 0);
}

// distribute the data from the project to that table
foreach ($savings['projects'] as $project) {
    // get the scregion name
    $unit_key = $project->plant->name;

    // compute the sums for the respective columns
    if ($project->doi > 0 && $project->doi < 6) {
        if ($project->doi == 5) {
            $data[$unit_key][$project->doi + 1] += $project->cost_actual;
            $data[$unit_key][1] += $project->cost_actual;
        } else {
            $data[$unit_key][$project->doi + 1] += $project->cost_target;
            $data[$unit_key][1] += $project->cost_target;
        }
    }
    // count the number of projects in first column
    $data[$unit_key][0] += 1;
}
?>

<div class="overflow">
<table class="table table-striped">
<thead><tr>
<?php  
	foreach ($col_header as $header) { echo CHtml::tag('th', ['style' => 'text-align: right;'], $header); } ?>
</tr></thead>
<tbody>
<?php
// generate the body of the table
// compute the sum of columns
$sum_row = array_fill(0, 7, 0);

foreach ($data as $i => $d) {
    echo "<tr>";
    echo CHtml::tag('td', [], $i);

    foreach ($d as $c)
        echo CHtml::tag('td', ['style' => 'text-align: right;'], number_format($c, 2));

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

<?php
// we can exploint the helper function for the waterfall diagram as this seems to be possible without
// filtering for 
$this->renderPartial('_savingsLwaterfall', array(
	'doi' => $savings['doi'],
	'offset' => $savings['offset'],
	'saving_target' => null,
));?>