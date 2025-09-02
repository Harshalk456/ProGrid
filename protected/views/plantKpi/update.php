<?php
/* @var $this PlantKpiController */
/* @var $model PlantKpi */

$this->breadcrumbs = array(
	'Plant KPI' => ['index'],
	$model->id => array('view','id' => $model->id),
	'Update',
);

$this->menu = array(
	array('label' => 'List Plant KPI', 'url' => ['index']),
	array('label' => 'Create Plant KPI', 'url' => ['create']),
	array('label' => 'View Plant KPI', 'url' => array('view', 'id' => $model->id)),
	array('label' => 'Manage Plant KPI', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update Plant KPI <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>