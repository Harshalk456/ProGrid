<?php
/* @var $this GprController */
/* @var $data nested array with data to be rendered  */

$this->breadcrumbs = [
	'GPR' => ['index'],
	'L3 View',
];
?>

<?php
// render the data provider

$L2ID = $_GET['L2ID'] ?? 102;
$year = $_GET['year'] ?? Pmp::currentYear;
$VType = $_GET['VType'] ?? 'actual';
$dirindir = $_GET['dirindir'] ?? 'both';
?>

<div class="pull-right">
<?php
	$this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
            array(
                'label' => 'Dir/Indir', 
                'items' => [
                    array('label' => 'both',      'url' => array('gpr/gprL3view', 'dirindir' => 'both', 'L2ID' => $L2ID, 'year' => $year, 'VType' => $VType)),
                    array('label' => 'direct',    'url' => array('gpr/gprL3view', 'dirindir' => 'dir',  'L2ID' => $L2ID, 'year' => $year, 'VType' => $VType)),
                    array('label' => 'indirect',  'url' => array('gpr/gprL3view', 'dirindir' => 'indir','L2ID' => $L2ID, 'year' => $year, 'VType' => $VType)),
                ],
            ),
		),
    ));

	$this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
            array(
                'label' => 'VType', 
                'items' => [
                    array('label' => 'actual',   'url' => ['gpr/gprL3view', 'dirindir' => $dirindir, 'L2ID' => $L2ID, 'year' => $year, 'VType' => 'actual']),
                    array('label' => 'acttotyy', 'url' => ['gpr/gprL3view', 'dirindir' => $dirindir, 'L2ID' => $L2ID, 'year' => $year, 'VType' => 'acttotyy']),
                    array('label' => 'budget',   'url' => ['gpr/gprL3view', 'dirindir' => $dirindir, 'L2ID' => $L2ID, 'year' => $year, 'VType' => 'budget']),
                ],
            ),
		),
    ));

    // populate years selector
    $buttons = [];
    $year_range = Gprraw::model()->findAll(['select' => 'year', 'distinct' => true]); 
    foreach ($year_range as $y) 
        $buttons[] = array('label' => $y->year, 'url' => array('gpr/gprL3view', 'dirindir' => $dirindir, 'L2ID' => $L2ID, 'year' => $y->year, 'VType' => $VType));

    $this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
            array(
                'label' => 'Year', 
                'items' => $buttons,
            ),
		),
    ));

    // populate plants selector
	$opts = CHtml::listdata(Plants::model()->active()->findAll(), 'L2ID', 'name' );
	$plant_buttons = [];
	foreach ($opts as $id => $tag) {
		array_push($plant_buttons, array('label' => $tag, 'url' => array('gpr/gprL3view', 'dirindir' => $dirindir, 'L2ID' => $id, 'year' => $year, 'VType' => $VType)));
	}    
	$this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
			array(
				'label' => 'Plant', 
				'items' => $plant_buttons,
			),
		),
	));
?>
</div>

<h1>GPR View <small><?php echo "$L2ID ({$opts[$L2ID]}), $year, $VType, $dirindir"; ?></small></h1>
<div>
<?php
$dirindirselector = '';
if ($dirindir=="dir")
    $dirindirselector = ' AND `dirindir`="Dir"';
if ($dirindir=="indir")
    $dirindirselector = ' AND `dirindir`="Ind"';
// compute the monthly sum of layer-4 kpis that we find in the database
$criteria = new CDbCriteria(array(
    'select' => 'month, kpi, sum(value) as v, value, min(value) as minv, max(value) as maxv, avg(value) as avgv',		// put the aggregation function and mapped variable names here
    // 'join' => 'LEFT JOIN Plants ON Plants.id=plants_id',							// in this case, we additionally need to define search conditions on joined tables
    'condition' => 'year='.$year.' AND VType="'.$VType.'" AND layer=4 AND `layerid` regexp "^'.$L2ID.'"'.$dirindirselector,
    'group' => 'kpi, month',											// for this query, we can even let the database group the search results by DoI
));

// we need to use the models command builder as enforce reference to the model's database connection
$rows = Gprraw::model()->commandBuilder->createFindCommand(Gprraw::model()->tableSchema, $criteria)->queryAll();
// reformat the output as basis of a visualization


// define the KPI's to be reported in GPR style in a data strcture
// with kv... a scaling factor and rnd... the number of digits to be shown in the table
$config = [];
$config['KFGDe_HpSh']    =['kv' => 1.0,    'agg' => 'value', 'rnd' => 0];
$config['KFGDe_FTEs']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHc_Tmps']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFGDe_Days']    =['kv' => 1.0,    'agg' => 'value', 'rnd' => 0];
$config['SEP1-------']   =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFAHc_ThAt']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHe_Vaca']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHe_Sick']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHc_norAtte'] =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHe_Boro']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHe_Over']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHc_ownAtte'] =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHe_Hire']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['Attend_h']      =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHc_SicP']    =['kv' => 100,    'agg' => 'value', 'rnd' => 2]; // still buggy aggregation on percentage numbers
$config['SEP2------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPCe_CCCo']    =['kv' => 0.001,  'agg' => 'sum', 'rnd' => 2];
$config['END-------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];  // this entry will stop the table generation and ignore the rest
$config['KFAHc_Effi']    =['kv' => 100/12, 'agg' => 'sum', 'rnd' => 2];
$config['KFAHc_FlxP']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['3---------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['Own_Attend_dir']=['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['boro_h_dir']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['Overtime_dir']  =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['4---------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['Hired_h_dir']   =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['5---------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFAHc_Effi_dir']=['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['6---------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHe_Book']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['Booked_h_dir']  =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['BookiTime']     =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHe_Budg']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHc_UtilPct'] =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHe_PrPl']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHe_PrPl']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHe_Plan']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHe_Maxi']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHe_Outs']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['KFPHc_Prod']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
$config['-end------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];


$table = [];
foreach ($config as $k => $v)
    $table[$k] = [];

foreach (array_unique(array_column($rows,'kpi')) as $r) {

    $table[$r] = array_fill(1,12,'N/A');
    $table[$r]['id'] = $r;
}

foreach ($rows as $r) {
    // map the entries of $r into the local namespace
    extract($r);
    if (array_key_exists($kpi, $config)) {
        extract($config[$kpi]);
        if (!isset($agg))
            $table[$kpi][$month] = number_format($kv * $v, $rnd);
        else {
            if ($agg=="value")
                $table[$kpi][$month] = number_format($kv * $value, $rnd);
            else if ($agg=="sum")
                $table[$kpi][$month] = number_format($kv * $v, $rnd);
            else if ($agg=="min")
                $table[$kpi][$month] = number_format($kv * $minv, $rnd);
        }
    }
    else
        $table[$kpi][$month] = number_format($v, 2);
}

// print_r($table);
?>

<?php

// $adp = new CArrayDataProvider($table, ['pagination' => false]);
// $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => $adp]); 

echo "<table class='table table-striped'><thead><tr>";
foreach (range(0,13) as $x)
    echo CHtml::tag('td', [], $x);
echo "</tr></thead><tbody>";
foreach ($table as $key => $row) {
    if (substr($key,0,3) == "END") 
        break;
    if (substr($key,0,3) != "SEP") {
        echo "<tr>";
        echo CHtml::tag('td', [], $key);
        foreach ($row as $col) {
            echo CHtml::tag('td', [], $col);
        }
        echo "</tr>".PHP_EOL;
    }
    else
        echo CHtml::tag('tr', ['class' => 'info'], CHtml::tag('td', ['colspan' => 14], $key));

}
echo "</tbody></table>";


?>
</div>