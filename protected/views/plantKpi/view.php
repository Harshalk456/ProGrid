<?php
/* @var $this PlantKpiController */
/* @var $model PlantKpi */

$this->breadcrumbs = array(
	'Plant KPI' => ['index'],
	$model->id,
);

$this->menu = array(
	array('label' => 'List PlantKpi', 'url' => ['index']),
	array('label' => 'Create PlantKpi', 'url' => ['create']),
	array('label' => 'Update PlantKpi', 'url' => array('update', 'id' => $model->id)),
	array('label' => 'Delete PlantKpi', 'url' => '#', 'linkOptions' => array('submit' => array('delete','id' => $model->id),'confirm' => 'Are you sure you want to delete this item?')),
	array('label' => 'Manage PlantKpi', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> View PlantKpi #<?php echo $model->id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'id',
		'plants_id',
		'kpi_id',
		'year',
		'month',
		'value',
	),
)); ?>
