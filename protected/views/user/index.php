<?php
/* @var $this UserController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Users',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Users</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
	'itemView' => '_view',
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	],
)); ?>
