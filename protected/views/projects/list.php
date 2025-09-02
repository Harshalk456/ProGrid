<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Projects' => ['index'],
	'List',
];

$this->getMenu();
?>

<div class="pull-right">
	Filter: 
	<?php
	$filterparams = ['sort' => $sort, 'asc' => $asc, 'filter' => $filter, 'type' => $type, 'tag' => $tag, 'mindoi' => $mindoi, 'maxdoi' => $maxdoi];
	Pmp::createFilterButtons([
		'filter' => Plants::getDivisionsFilter(),
		'type' => [],
		'mindoi' => [],
		'maxdoi' => [],
		'sort' => [],
		'tag' => [],
		'asc' => [],
	], $filterparams, false, null, null, false);

	echo "<br>\n";

	// create the new super filter with all options for selection and soring in one widget
	Pmp::createFilterButtons([
		'tag' => CHtml::listdata(ProjectsTags::model()->findAll(), 'tag', 'tag' ),
		'sort' => ['Project Name' => 't.name', 'Plant Name' => 'plant.name', 'End Date' => 'end_date', 'Start Date' => 'start_date', 'DoI' => 'doi'],
		'asc' => ['ascending' => '1', 'descending' => '0'],
		'mindoi' => ['1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'],
		'maxdoi' => ['1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'],
		'type' => array_merge(['all' => 'all'], CHtml::listdata(ProjectsTypes::model()->findAll(), 'name', 'projects_types_id')),
		'filter' => [], // silent attribute
	], $filterparams, true, null, null, false);
	?>
</div>

<h1><?php echo Pmp::getModelIconImg($this); ?> Projects</h1>

<?php $this->widget('bootstrap.widgets.TbListView', [
	'dataProvider' => $dataProvider,
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	], 	
	'itemView' => '_view',
]); ?>
