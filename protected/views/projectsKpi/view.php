<?php
/* @var $this ProjectsKpiController */
/* @var $model ProjectsKpi */

$this->breadcrumbs = array(
	'Project KPIs' => ['index'],
	$model->id,
);

$this->getMenu($model);
?>

<h1>View Project KPI #<?php echo $model->id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'id',
		'projects.name',
		'kpi',
		'initial',
		'target',
		'achieved',
		'updated',
	),
)); ?>
