<?php
/* @var $this ProjectsMilestonesController */
/* @var $model ProjectsMilestones */

$this->breadcrumbs = array(
	'Projects Milestones' => ['index'],
	$model->id => array('view','id' => $model->id),
	'Update',
);

$this->menu = array(
	array('label' => 'List Project Milestones', 'url' => ['index']),
	array('label' => 'Create Project Milestone', 'url' => ['create']),
	array('label' => 'View Project Milestone', 'url' => array('view', 'id' => $model->id)),
	array('label' => 'Manage Project Milestones', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update Projects Milestones - #<?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>