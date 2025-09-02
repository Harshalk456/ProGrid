<?php
/* @var $this ProjectsKpiController */
/* @var $model ProjectsKpi */

$this->breadcrumbs = array(
	'Project KPIs' => ['index'],
	'Create',
);

$this->getMenu($model);
?>

<h1>Create Project KPI</h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>