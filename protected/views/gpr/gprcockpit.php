<?php
/* @var $this GprController */
/* @var $data nested array with data to be rendered  */

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

$this->breadcrumbs = [
	'GPR' => ['index'],
	'Cockpit',
];?>

<?php
// render the data provider

$L2ID = $_GET['L2ID'] ?? 102;
$year = $_GET['year'] ?? date('Y');
$month = $_GET['month'] ?? 10;
?>

<div class="pull-right">
<?php
    // populate years selector
    $buttons = [];
    $year_range = Gprraw::model()->findAll(['select' => 'year', 'distinct' => true]); 
    foreach ($year_range as $y) 
        $buttons[] = array('label' => $y->year, 'url' => array('gpr/gprcockpit', 'L2ID' => $L2ID, 'year' => $y->year));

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

    $buttons_month = [];
    $month_range = Gprraw::model()->findAll(['select' => 'month', 'distinct' => true]); 
    foreach ($month_range as $m) 
        $buttons_month[] = array('label' => $m->month, 'url' => array('gpr/gprcockpit', 'L2ID' => $L2ID, 'month' => $m->month, 'year' => $year));

    $this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
            array(
                'label' => 'month', 
                'items' => $buttons_month,
            ),
		),
    ));    

    // populate plants selector
	$opts = CHtml::listData(Plants::model()->active()->findAll(), 'L2ID', 'name' );
	$plant_buttons = [];
	foreach ($opts as $id => $tag) {
		array_push($plant_buttons, array('label' => $tag, 'url' => array('gpr/gprcockpit', 'L2ID' => $id, 'year' => $year)));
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

<h1>GPR Cockpit <small><?php echo "$L2ID, $year, $month"; ?></small></h1>
<div>
<?php

// compute the monthly sum of layer-4 kpis that we find in the database
$criteria = new CDbCriteria(array(
    'select' => 'month, kpi, sum(value) as v, value, min(value) as minv, max(value) as maxv, avg(value) as avgv',		// put the aggregation function and mapped variable names here
    // 'join' => 'LEFT JOIN Plants ON Plants.id=plants_id',							// in this case, we additionally need to define search conditions on joined tables
    'condition' => 'year='.$year.
        ' AND VType="actual"'.  //
        ' AND layer=4'.
        ' AND `layerid` regexp "^'.$L2ID.'"'.
        ' AND `dirindir`="Dir"',
    'group' => 'kpi, month',											// for this query, we can even let the database group the search results by DoI
));

// we need to use the models command builder as enforce reference to the model's database connection
$rows = Gprraw::model()->commandBuilder->createFindCommand(Gprraw::model()->tableSchema, $criteria)->queryAll();
// reformat the output as basis of a visualization


// define the KPI's to be reported in GPR style in a data strcture
// with kv... a scaling factor and rnd... the number of digits to be shown in the table

/** items in cockpit are
 * - booked hours
 * - budgeted hours
 * - Util of budget capacity
 * - FTE (own)
 * - Temps
 * - Eff. of total attendance
 * - Eff. of direct attendance
 * - Flexibility
 * - CCC (functional costs) [m€]
 * - Cost / booked hours [€]
 * - delivery performance (based on units)
 * - delivery performance (based on hours)
 * - cum Quality Cost Production [m€]
 * 
 * 
 * broken down to
 * 1) last three month with trend
 * 2) year-to-date for this year compared to last year and its delta
 * 3) fiscal year runrate, budget, Delta
 */

?>
</div>

<?php
// define the KPI's to be reported in GPR style in a data strcture
// with kv... a scaling factor and rnd... the number of digits to be shown in the table
$config = [];
// $config['KFGDe_HpSh']    =['kv' => 1.0,    'agg' => 'value', 'rnd' => 0];
// $config['KFGDe_FTEs']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
// $config['KFAHc_Tmps']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFGDe_Days']    =['kv' => 1.0,    'agg' => 'value', 'rnd' => 0];
// $config['SEP1-------']   =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFAHc_ThAt']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
// $config['KFAHe_Vaca']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
// $config['KFAHe_Sick']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHc_norAtte'] =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHe_Boro']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHe_Over']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
// $config['KFAHc_ownAtte'] =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['KFAHe_Hire']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
$config['Attend_h']      =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
// $config['KFAHc_SicP']    =['kv' => 100,    'agg' => 'value', 'rnd' => 2]; // still buggy aggregation on percentage numbers
// $config['SEP2------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPCe_CCCo']    =['kv' => 0.001,  'agg' => 'sum', 'rnd' => 2];
// $config['END-------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFAHc_Effi']    =['kv' => 100/12, 'agg' => 'sum', 'rnd' => 2];
// $config['KFAHc_FlxP']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['3---------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['Own_Attend_dir']=['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['boro_h_dir']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['Overtime_dir']  =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['4---------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['Hired_h_dir']   =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['5---------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFAHc_Effi_dir']=['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['6---------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHe_Book']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 0];
// $config['Booked_h_dir']  =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['BookiTime']     =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHe_Budg']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHc_UtilPct'] =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHe_PrPl']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHe_PrPl']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHe_Plan']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHe_Maxi']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHe_Outs']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['KFPHc_Prod']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];
// $config['-end------']    =['kv' => 1.0,    'agg' => 'sum', 'rnd' => 2];


$table = [];
foreach ($config as $k => $v)
    $table[$k] = [];

foreach (array_unique(array_column($rows,'kpi')) as $r) {

    $table[$r] = array_fill(1,12,0.0);
    // $table[$r]['id'] = $r;
}

foreach ($rows as $r) {
    // map the entries of $r into the local namespace
    extract($r);
    if (array_key_exists($kpi, $config)) {
        extract($config[$kpi]);
        if (!isset($agg))
            $table[$kpi][$month] = ($kv * $v);
        else {
            if ($agg=="value")
                $table[$kpi][$month] = ($kv * $value);
            else if ($agg=="sum")
                $table[$kpi][$month] = ($kv * $v);
            else if ($agg=="min")
                $table[$kpi][$month] = ($kv * $minv);
        }
    }
    else
        $table[$kpi][$month] = ($v);
}

// print_r($table);
?>

<h2>Cockpit Charts</h2>
<div class="row">
    <div class="span5 chart site-charter-chart"><h4>Total Flexibility</h4>
        <canvas id="totalflex" width="300" height="200" ></canvas>
    </div>
    <div class="span5 chart site-charter-chart"><h4>Direct Flexibility</h4>
        <canvas id="directflex" width="300" height="200" ></canvas>
    </div>
</div>

<div class="row">
    <div class="span5 chart site-charter-chart"><h4>Efficienycy of direct attendence</h4>
        <canvas id="effdiratt" width="300" height="200" ></canvas>
    </div>
    <div class="span5 chart site-charter-chart"><h4>Capacity Utilization</h4>
        <canvas id="capacityutil" width="300" height="200" ></canvas>
    </div>
</div>

<script>
	var chart = new Chart(document.getElementById("totalflex"), {
		// The type of chart we want to create
		type: 'bar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(range(1,12)); ?>,
			color: 'green',
			datasets: [
                {
				label: 'norAtte',
                borderColor: 'black',
                backgroundColor: "rgba(0,150,220,1.0)",

				borderWidth: 0,
                data: <?php echo json_encode(array_values($table['KFAHc_norAtte'])); ?>,
                stack: 'stack1'
            }
            ,
            {
				label: 'KFAHe_Boro',
                borderColor: 'black',
                backgroundColor: "rgba(0,150,220,0.8)",

				borderWidth: 0,
				data: <?php echo json_encode(array_values($table['KFAHe_Boro'])); ?>,
                stack: 'stack1'
            }
            ,
            {
				label: 'KFAHe_Over',
                borderColor: 'black',
                backgroundColor: "rgba(0,150,220,0.6)",

				borderWidth: 0,
				data: <?php echo json_encode(array_values($table['KFAHe_Over'])); ?>,
                stack: 'stack1'
            }
            ,
            {
				label: 'KFAHe_Hire',
                borderColor: 'black',
                backgroundColor: "rgba(0,150,220,0.4)",

				borderWidth: 0,
				data: <?php echo json_encode(array_values($table['KFAHe_Hire'])); ?>,
                stack: 'stack1'
            }
            ]
		},

		// Configuration options go here
		options: {
			plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
            },
            scales: {
                x: {
                    stacked: true,
                },
                y: {
                    stacked: true,
                }
            }
		}
	});

</script>

<pre>
<?php //print_r($rows); ?>
</pre>