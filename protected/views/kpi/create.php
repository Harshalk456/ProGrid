<?php
/* @var $this KpiController */
/* @var $model Kpi */

$this->breadcrumbs = array(
	'KPIs' => ['index'],
	'Create',
);

$this->menu = array(
	array('label' => 'List KPI', 'url' => ['index']),
	array('label' => 'Overview', 'url' => ['overview']),
	array('label' => 'Manage KPI', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create KPI</h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>