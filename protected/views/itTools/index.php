<?php
/* @var $this ItToolsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'IT Tools',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> IT Tools</h1>

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
	'template' => Ytk::paginationTemplate(),
	'itemView' => '_view',
)); ?>
