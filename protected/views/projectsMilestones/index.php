<?php
/* @var $this ProjectsMilestonesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects Milestones',
);

$this->menu = array(
	array('label' => 'Create Project Milestone', 'url' => ['create']),
	array('label' => 'Manage Project Milestones', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Projects Milestones</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
	'itemView' => '_view',
)); ?>
