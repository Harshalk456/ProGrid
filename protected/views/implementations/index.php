<?php
/* @var $this ImplementationsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Implementations',
);

$this->getMenu();?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Implementations</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
		'itemView' => '_view',
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	],
)); ?>