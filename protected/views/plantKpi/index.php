<?php
/* @var $this PlantKpiController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Plant KPI',
);

$this->menu = array(
	array('label' => 'Create Plant KPI', 'url' => ['create']),
	array('label' => 'Create KPI Series', 'url' => ['kpiGenerator']),
	array('label' => 'Edit Lean Culture', 'url' => ['plantskpi']),
	array('label' => 'Manage Plant KPI', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Plant Kpis</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
	'itemView' => '_view',
	'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	), 
)); ?>
