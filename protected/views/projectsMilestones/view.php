<?php
/* @var $this ProjectsMilestonesController */
/* @var $model ProjectsMilestones */

$this->breadcrumbs = array(
	'Projects Milestones' => ['index'],
	$model->id,
);

$this->menu = array(
	array('label' => 'List Project Milestones', 'url' => ['index']),
	array('label' => 'Create Project Milestones', 'url' => ['create']),
	array('label' => 'Update Project Milestone', 'url' => array('update', 'id' => $model->id)),
	array('label' => 'Delete Project Milestone', 'url' => '#', 'linkOptions' => array('submit' => array('delete','id' => $model->id),'confirm' => 'Are you sure you want to delete this item?')),
	array('label' => 'Manage Project Milestones', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> View Projects Milestone #<?php echo $model->id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'id',
		'project.name',
		'milestone_no',
		'deliverables',
		'target',
		'expected',
		'status',
		'changed',
	),
)); ?>
