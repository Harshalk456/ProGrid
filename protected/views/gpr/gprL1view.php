<?php
/* @var $this GprController */
/* @var $data nested array with data to be rendered  */

$this->breadcrumbs = [
	'GPR' => ['index'],
	'L1 View',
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
                    array('label' => 'both',      'url' => array('gpr/gprL1view', 'dirindir' => 'both', 'L2ID' => $L2ID, 'year' => $year, 'VType' => $VType)),
                    array('label' => 'direct',    'url' => array('gpr/gprL1view', 'dirindir' => 'dir',  'L2ID' => $L2ID, 'year' => $year, 'VType' => $VType)),
                    array('label' => 'indirect',  'url' => array('gpr/gprL1view', 'dirindir' => 'indir','L2ID' => $L2ID, 'year' => $year, 'VType' => $VType)),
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
                    array('label' => 'actual',   'url' => ['gpr/gprL1view', 'dirindir' => $dirindir, 'L2ID' => $L2ID, 'year' => $year, 'VType' => 'actual']),
                    array('label' => 'acttotyy', 'url' => ['gpr/gprL1view', 'dirindir' => $dirindir, 'L2ID' => $L2ID, 'year' => $year, 'VType' => 'acttotyy']),
                    array('label' => 'budget',   'url' => ['gpr/gprL1view', 'dirindir' => $dirindir, 'L2ID' => $L2ID, 'year' => $year, 'VType' => 'budget']),
                ],
            ),
		),
    ));

    // populate years selector
    $buttons = [];
    $year_range = Gprraw::model()->findAll(['select' => 'year', 'distinct' => true]); 
    foreach ($year_range as $y) 
        $buttons[] = array('label' => $y->year, 'url' => array('gpr/gprL1view', 'dirindir' => $dirindir, 'L2ID' => $L2ID, 'year' => $y->year, 'VType' => $VType));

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
		array_push($plant_buttons, array('label' => $tag, 'url' => array('gpr/gprL1view', 'dirindir' => $dirindir, 'L2ID' => $id, 'year' => $year, 'VType' => $VType)));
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
<p>At first, a playground to compare GprLoader computation (from plain SharePoint and JSON buffering) with the structured data pipelining over Gprraw and Gpr model</p>

Evaluation notes
<li>Booked hours from Gprraw gives the same results as GprLoader</li>
<?php
$dirindirselector = '';
if ($dirindir=="dir")
    $dirindirselector = ' AND `dirindir`="Dir"';
if ($dirindir=="indir")
    $dirindirselector = ' AND `dirindir`="Ind"';
// compute the monthly sum of layer-4 kpis that we find in the database
$criteria = new CDbCriteria(array(
    'select' => 'year, kpi, sum(value) as v',		
    'condition' => 'VType="'.$VType.'" AND kpi="KFPCe_CCCo" AND layer=4 AND `layerid` regexp "^'.$L2ID.'"'.$dirindirselector,
    'group' => 'year',											// for this query, we can even let the database group the search results by DoI
));

// we need to use the models command builder as enforce reference to the model's database connection
$rows = Gprraw::model()->commandBuilder->createFindCommand(Gprraw::model()->tableSchema, $criteria)->queryAll();
// reformat the output as basis of a visualization

echo CHtml::tag('pre',[],print_r($rows,true));



// compute the monthly sum of layer-4 kpis that we find in the database
$criteria = new CDbCriteria(array(
    'select' => 'year, gprkpi_id, sum(value) as v',		
    'condition' => '`gprkpi_id`=26 AND  `layer_id` regexp "^'.$L2ID.'"',
    'group' => 'year',											// for this query, we can even let the database group the search results by DoI
));

// we need to use the models command builder as enforce reference to the model's database connection
$rows = Gpr::model()->commandBuilder->createFindCommand(Gpr::model()->tableSchema, $criteria)->queryAll();
// reformat the output as basis of a visualization

echo CHtml::tag('pre',[],print_r($rows,true));
?>