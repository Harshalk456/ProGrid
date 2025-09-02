<?php
/* @var $this MachinesTagsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Machine Tags',
);

$this->getMenu();
?>

<h1>Machine Tags</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
	'template' => Ytk::paginationTemplate(),
	'itemView' => '_view',
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	],
)); ?>
