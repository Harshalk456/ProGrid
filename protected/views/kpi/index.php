<?php
/* @var $this KpiController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'KPIs',
);

$this->menu = array(
	array('label' => 'Overview', 'url' => ['overview']),
	array('label' => 'Create KPI', 'url' => ['create']),
	array('label' => 'Manage KPIs', 'url' => ['admin']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this)." KPIs"; ?></h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
	'template' => Ytk::paginationTemplate(),
	'pager' => array(
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	),
	'itemView' => '_view',
)); ?>
