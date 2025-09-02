<?php
/* @var $this MachinesController */
/* @var $model Machines */

$this->breadcrumbs = array(
	'Machines' => ['index'],
	$model->machine_name => array('view', 'id' => $model->machine_id),
	'Update',
);

$this->menu = array(
	array('label' => 'List Machines', 'url' => ['index']),
	array('label' => 'Create Machines', 'url' => ['create']),
	array('label' => 'Manage Machines', 'url' => ['admin']),
	array('label' => 'Machines Charts', 'url' => ['technicalCharts']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update Machines <?php echo $model->machine_id; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>
