<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects' => ['/projects'],
	'Savings Global' => ['/plants/savingsLx'], 
	$group
);

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
$project_type_json = json_encode($project_types);

$saving_kpis = Pmp::getSavingKpiFromProgram($project_types);
$achievement_kpis = Pmp::getSavingAchievementKpiFromProgram($project_types);
// prepare the data
extract(Projects::computeSavings($dataProvider, $project_types, $saving_kpis));				// <----- @TODO: We can add Kpi::cogs_target here to show cogs target instead of productivity target
extract(Projects::breakDownSavingsDoi($projects, $group, $saving_kpis, $showmps));

// form the url with parameter passing where all parameters are standard but a given key-value is overwritten
// we define a closure as local helper function
$urlHelper = function(array $keyvalues ) use ($scope, $group, $project_type_json, $showempty, $showmps) : array {
	// populate url with standard values
	$url = ['plants/savingsLx', 'scope' => $scope, 'group' => $group, 'project_types' => $project_type_json, 'showempty' => $showempty, 'showmps' => $showmps];
	// overwrite the selected one
	foreach ($keyvalues as $key => $value) {
		if ($key !== null)
			$url[$key] = $value;
	}
	return $url;
};

$isScopeAll = ($scope === "" || $scope === "division") ? true : false;
$scopePlant = Plants::model()->findByPk($scope);
$div_btns = [];
foreach (Plants::filterKeyValue('all', 'id', 'name', Plants::division) as $k => $v) {
	$div_btns[] = ['label' => $v, 'url' => $urlHelper(['scope' => $k])];
}
$isScopeDivision = ($scopePlant && $scopePlant->orga_level_id == Plants::division) ? true : false;

$bu_btns = [];
foreach (Plants::filterKeyValue('all', 'id', 'name', Plants::BU) as $k => $v) {
	$bu_btns[] = ['label' => $v, 'url' => $urlHelper(['scope' => $k])];
}
$isScopeBu = ($scopePlant && $scopePlant->orga_level_id == Plants::BU) ? true : false;

$plt_btns = [];
foreach (Plants::filterKeyValue('all', 'id', 'name', Plants::plant) as $k => $v) {
	$plt_btns[] = ['label' => $v, 'url' => $urlHelper(['scope' => $k])];
}
$isScopePlant = ($scopePlant && $scopePlant->orga_level_id == Plants::plant) ? true : false;

// render the page

// render the filter buttons
echo '<div class="pull-right"> Drill ';
$this->widget('bootstrap.widgets.TbButtonGroup', array(
    'size' => 'small', 
    'htmlOptions' => ['class' => 'filter-btn'],
    'buttons' => array(
        array('label' => 'all', 
			'url' => $urlHelper(['scope' => 'division']),
			'htmlOptions' => $isScopeAll ? ['class' => 'disabled'] : []),
        array('label' => 'div', 'items'=>
            $div_btns,
			'htmlOptions' => $isScopeDivision ? ['class' => 'disabled'] : []),
        ),
    ),
);

$this->widget('bootstrap.widgets.TbButtonGroup', array(
    'size' => 'small', 
    'htmlOptions' => ['class' => 'filter-btn'],
    'buttons' => array(
        array('label' => 'BU', 'items' => $bu_btns,
		'htmlOptions' => $isScopeBu ? ['class' => 'disabled'] : []),
    ),
));
$this->widget('bootstrap.widgets.TbButtonGroup', array(
    'size' => 'small', 
    'htmlOptions' => ['class' => 'filter-btn'],
    'buttons' => array(
        array('label' => 'plant', 'items' => $plt_btns,
		'htmlOptions' => $isScopePlant ? ['class' => 'disabled'] : []),
    ),
));

echo " Group ";
$this->widget('bootstrap.widgets.TbButtonGroup', array(
    'size' => 'small', 
    'htmlOptions' => ['class' => 'filter-btn'],
    'buttons' => [
        ['label' => 'division', 'url' => $urlHelper(['group' => 'division']), 'htmlOptions' => $group==='division'?['class' => 'disabled']:[]],
        ['label' => 'BU', 'url' => $urlHelper(['group' => 'BU']), 'htmlOptions' => $group==='BU'?['class' => 'disabled']:[]],
        ['label' => 'plant', 'url' => $urlHelper(['group' => 'plant']), 'htmlOptions' => $group==='plant'?['class' => 'disabled']:[]],
        ['label' => 'tag', 'url' => $urlHelper(['group' => 'tag']), 'htmlOptions' => $group==='tag'?['class' => 'disabled']:[]],
		['label' => '', 'htmlOptions' => ['class' => 'invisible']],
		['label' => 'show empty', 'url' => $urlHelper(['showempty' => 1]), 'visible' => $showempty==='1'?false:true],
		['label' => 'hide empty', 'url' => $urlHelper(['showempty' => 0]), 'visible' => $showempty==='0'?false:true],
		['label' => 'include MPS', 'url' => $urlHelper(['showmps' => 1]), 'visible' => $showmps==='1'?false:true],
		['label' => 'exclude MPS', 'url' => $urlHelper(['showmps' => 0]), 'visible' => $showmps==='0'?false:true],
    ],
));

echo " ";
Pmp::createProgramButtons($urlHelper);

echo '</div>'; 
// determine the data for the widget
$scope_subtitle = 'GEA';
$scope_title = 'world wide';
$llevel = "L1";
$scope_plant = Plants::model()->findByPk($scope);
if ($scope_plant) {
	$scope_subtitle = $scope_plant->name;
	$scope_title = $scope_plant->orga_level->name;
	if ($scope_plant->orga_level_id == Plants::enterprise)
		$llevel = "L1";
	else if ($scope_plant->orga_level_id == Plants::division)
		$llevel = "L2";
	else if ($scope_plant->orga_level_id == Plants::BU)
		$llevel = "L2";
	else if ($scope_plant->orga_level_id == Plants::plant)
		$llevel = "L3";
}
$program_str = "all";
if (is_array($project_types)) {
	$program_str = "";
	if (in_array(1, $project_types))
		$program_str.= "Productivity ";
	if (in_array(2, $project_types))
		$program_str.= "FoF ";
	if (in_array(7, $project_types))
		$program_str.= "Cost Center ";
	if (in_array(9, $project_types))
		$program_str.= "COGS ";
	// beautify the string
	if ($program_str == "")
		$program_str = "N/A";
	else
		$program_str = trim($program_str);
}

// Render the header
echo "<br><h1>Saving Projects <small>Summary ($scope_title, $llevel, $program_str)</small></h1>";

// render the widgets

$this->renderPartial('_savingsLwidget', array(
	'scope_title' => $scope_title,    
	'scope_subtitle' => $scope_subtitle,
	'project_cnt' => $project_cnt,
	'validated_savings' => $validated_savings,
	'plan' => $plan,
	'realize' => $realize,
	'total_saving' => $potential_by_year,
	'year' => '2020-'.Pmp::currentYear, // note that year is used as a string lable (not a number)
	'saving_target' => $saving_target,
));

// render the table 
// did we receive data in terms of $columnHeader from Projects::breakDownSavingsDoi
if (isset($columnHeader)) {
	$this->renderPartial('_savingsLxTable', [
		'columnHeader' => $columnHeader, 
		'division' => $division, 
		'showempty' => $showempty, 
		'group' => $group, 
		'urlHelper' => $urlHelper
	]);?>
	<button id="copy" class="btn btn-primary" onclick="copyTableToClipboard()"><i class="icon-file icon-white"></i> Copy</button>
	<?php
} else {
	echo "NO TABLE"; 
}

$model = Plants::model()->findByPk($scope);
if ($model && count($model->projects)) {
	echo "<h2>Projects in $model->name</h2>";

	// we use an array data provider as we have already extracted the project list
	$dataProv = new CArrayDataProvider($projects);

	$this->widget('bootstrap.widgets.TbGridView', array(
		'id' => 'projects-grid2',
		'dataProvider' => $dataProv,
		'type' => 'striped',
		'columns' => array(
			'id',
			array(
				'name' => 'name',
				'value' => function($data) { echo CHtml::link($data->name, array('projects/view', 'id' => $data->id)); },
			),
			'doi',
			'savingsValue:cur:Cost Reduction',
			'end_date:date:End Date',
			array(
				'name' => 'Approval',
				'value' => function($data) {
					foreach ($data->tags as $tag) {
						if ($tag->category == 'approval')
							echo Ytk::EncodeSuccess("DoI$tag->tag");

					}
				},
			),		
	)));
}?>

<?php 
// get all selected plant ids as array
$criteria = $dataProvider->getCriteria();
$plants = Plants::model()->findAll($criteria);
$scope_ids = array_column($plants, 'id');
$saving_baseline = PlantKpi::getKpiAggregation('sum', $achievement_kpis, $scope_ids, Pmp::lastYear) ?? 0;			// <-- we need to select the right achievement kpi 
if (false) { // modify the data by removing the baseline to show only the part since the given baseline
	// cut the achievement from the two abolute numbers
	$doi['total'] -= $saving_baseline;
	$doi['DoI5'] -= $saving_baseline;
	// cut the achievement from the offsets of the "flying" bars
	foreach (range(1,4) as $i) {
		$offset[$i] -= $saving_baseline;
	}
	// cut the offset of target and baseline itself
	$saving_target -= $saving_baseline;
	$saving_baseline -= $saving_baseline;
}
// render the waterfall
$this->renderPartial('_savingsLwaterfall', array(
	'doi' => $doi,
	'offset' => $offset,
	'saving_target' => $saving_target,
	'saving_achievement' => $saving_baseline,
));?>
