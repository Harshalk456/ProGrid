<?php
/* @var $this PlantKpiController */
/* @var $model PlantKpi */

$this->breadcrumbs = array(
	'Plant KPI' => ['index'],
	'Create',
);

$this->menu = array(
	array('label' => 'List Plant KPI', 'url' => ['index']),
	array('label' => 'Manage Plant KPI', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create PlantKpi</h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>