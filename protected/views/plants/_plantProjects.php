<?php
$dp_projects = new CActiveDataProvider('Projects', [
	'criteria' => [
		'condition' => "plant_id=$model->id AND doi IN (1,2,3,4)",
		'order' => 'end_date DESC',
	],
	'pagination' => ['pageSize' => 10]
]);
?>

<h3>Ongoing Project</h3>
<div class="overflow">
<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dp_projects,
	'type' => 'striped',
	'template' => Ytk::paginationTemplate(),
	'columns' => array(
		array(
			'name' => 'Name',
			'value' => function($data) { 
				echo CHtml::link($data->name, array("projects/view","id" => $data->id)).' '; 
				echo CHtml::link('<i class="icon-pencil"></i>', array("projects/update", "id" => $data->id)); 
			},
		),
		'projectsTypes.letterCode:text:Type',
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

<?php
echo CHtml::tag('h3', [], "Plant's Project");
echo CHtml::link('All Projects', array('projects/download', 'download' => 1, 'plants_id' => $model->id), ['class' => 'btn btn-progrid-primary pull-right']);

$dataProvider = new CActiveDataProvider('Projects', array(
    'criteria' => array(
        'condition' => "plant_id='" . $model->id . "' AND doi>0",
    ),
    'pagination' => array(
        'pageSize' => 10,
    ),
));

$this->widget('bootstrap.widgets.TbGridView', array(
    'dataProvider' => $dataProvider,
	'type' => 'striped',
	'template' => Ytk::paginationTemplate(),
    'columns' => array(
		'id',
		array(
			'name' => 'Name',
			'value' => function($data) {
				echo CHtml::link($data->name, array('projects/view', 'id' => $data->id));
			},
		),
		'doi',
		'projectsTypes.name:text:Type',
		'savingsValue:cur',
    ),
));
