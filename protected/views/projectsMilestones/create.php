<?php
/* @var $this ProjectsMilestonesController */
/* @var $model ProjectsMilestones */

$this->breadcrumbs = array(
	'Projects Milestones' => ['index'],
	'Create',
);

$this->menu = array(
	array('label' => 'List Project Milestones', 'url' => ['index']),
	array('label' => 'Manage Project Milestones', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create Project Milestones</h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>