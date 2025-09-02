<?php
/* @var $this ProjectsKpiController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Project KPIs',
);

$this->getMenu();
?>

<h1>Project KPIs</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
	'itemView' => '_view',
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	],
)); ?>
