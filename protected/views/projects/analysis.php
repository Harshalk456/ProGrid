<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects' => ['index'],
	'Analysis',
);
?>

<div class="pull-right">
	Filter
	<?php
		Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
		], ['filter' => $filter]);
		
		// create the plant selector
		$buttons = [];
		foreach (Plants::model()->active()->findAll(['order' => 'name ASC']) as $plant) {
			$button[] = ['label' => $plant->name, 'url' => ['projects/analyze', 'filter' => $plant->id]];
		}

		$this->widget('bootstrap.widgets.TbButtonGroup', array(
			'size' => 'small', // null, 'large', 'small' or 'mini'
			'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttons' => array(
				array('label' => 'Plants', 'url' => '#', 'active' => true, 'items' => $button),            
			),
		));
	?>
</div>

<h1><?php echo Pmp::getModelIconImg($this); ?> Project <small>Portfolio Analysis</small></h1>
<div class="overflow">
<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dataProvider,
	'type' => 'striped',
	'columns' => array(
		array(
			'name' => 'Plant',
			'value' => function($data) {echo $data->plant->name." (".$data->plant->divisionname.")"; },
		),
		array(
			'name' => 'Name',
			'value' => function($data) { 
				echo CHtml::link($data->name, array("projects/view","id" => $data->id)).' '; 
				echo CHtml::link('<i class="icon-pencil"></i>', array("projects/update","id" => $data->id)); 
			},
		),
		'doi',
		array(
			'name' => 'Status',
			'value' => function($data) { echo ProjectsMilestones::getStatusMarkup($data->status); },
		),
		'start_date',
		array(
			'name' => 'End Date',
			'header' => CHtml::link('End Date', ['projects/analyze', 'Projects_sort' => 'end_date', 'filter' => $_GET['filter'] ?? '']),
			'value' => function($data) {
				if ($data->doi >= 4)
					echo Ytk::EncodeInfo($data->end_date);
				else if (strtotime($data->end_date) > time() && $data->doi < 4)
					echo Ytk::EncodeSuccess($data->end_date);
				else
					echo Ytk::EncodeImportant($data->end_date);
			}
		),
		array(
			'name' => 'Report Date',
			'header' => CHtml::link('Report Date', array('projects/analyze', 'Projects_sort' => 'changed_date', 'filter' => $_GET['filter'] ?? '')),
			'value' => function($data) {
				if ($data->doi >=5)
					echo Ytk::EncodeInfo($data->change_date);
				else if (strtotime($data->change_date) < time() - 5184000 )	// 60 days
					echo Ytk::EncodeImportant($data->change_date);
				else if (strtotime($data->change_date) < time() - 2592000)	// 30 days
					echo Ytk::EncodeWarning($data->change_date);
				else
					echo Ytk::EncodeSuccess($data->change_date);
			}
		),		
	),
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
	],
)); ?>
</div>