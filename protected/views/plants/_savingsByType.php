<?php
/* @var $this PlantsController */
/* @var $project_types array of project_types_id */
/* @var $target_kpi */
/* @var $title */
/* A partial view that renders the saving table an array of given $project_types */ 
?>

<?php
// get all projects of respective type
$projects = Projects::model()->findAllByAttributes(['projects_types_id' => $project_types]);

$saving_kpis = Pmp::getSavingKpiFromProgram($project_types);
extract(Projects::breakDownSavingsDoi($projects, $unit, $saving_kpis));

// render section and the table with the next array div and col_header
echo CHtml::tag('h2', [], $title.CHtml::tag('small', [], " (".count($projects).")"));
?>

<div class="overflow">
<table class="table table-striped">
<thead><tr>
<?php  
	foreach ($columnHeader as $header) { echo CHtml::tag('th', ['style' => 'text-align: right;'], $header); } ?>
	<th>DoI5/Target</th>
	<th># Projects</th>
</tr></thead>
<tbody>
<?php
// generate the body of the table
// compute the sum of columns
$sum_row = array_fill(0, 7, 0);

foreach ($division as $i => $d) {
    echo "<tr>";
    echo CHtml::tag('td', [], $i);

    foreach ($d as $c)
        echo CHtml::tag('td', ['style' => 'text-align: right;'], number_format($c, 2));

    // add custom column for computed achievement rate
    if ($d[0] != 0.0)
        $value = number_format($d[6]/$d[0]*100, 2)." %";
    else
        $value = "N/A";
    echo CHtml::tag('td', ['style' => 'text-align: right;'], $value);

    // add custom column with number of projects. we need to count here as this is not part of the breakDownSavingsDoi function
    $sql = "";
    $plant_ids = Plants::filterColumn($i, 'id', Plants::plant);
    if (count($plant_ids) > 0)
        $sql =" AND plant_id IN (".implode(",", $plant_ids).")";

    $cnt = Projects::model()->count(array(
        'with' => ['plant'],
        'together' => true,
        'condition' => "projects_types_id IN (".implode(", ",$project_types).")".$sql,
    ));
    echo CHtml::tag('td', ['style' => 'text-align: right;'], number_format($cnt));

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