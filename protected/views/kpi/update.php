<?php
/* @var $this KpiController */
/* @var $model Kpi */

$this->breadcrumbs = array(
	'KPIs' => ['index'],
	$model->name => array('view','id' => $model->id),
	'Update',
);

$this->menu = array(
	array('label' => 'List KPIs','url' => ['index']),
	array('label' => 'Overview', 'url' => ['overview']),
	array('label' => 'Create KPI','url' => ['create']),
	array('label' => 'View KPI','url' => array('view','id' => $model->id)),
	array('label' => 'Manage KPIs','url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update KPI <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form',array('model' => $model)); ?>