<?php
/* @var $this MachinesTagsController */
/* @var $model MachinesTags */

$this->breadcrumbs = array(
	'Machine Tags' => ['index'],
	$model->machines_tags_id,
);

$this->getMenu($model);
?>

<h1>View Machine Tag #<?php echo $model->machines_tags_id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'machines_tags_id',
		[
			'type' => 'raw',
			'name' => 'Machine name',
			'value' => CHtml::link($model->machines->machine_name, ['machines/view', 'id' => $model->machines_id]),
		],
		'key',
		'value',
	),
)); ?>
