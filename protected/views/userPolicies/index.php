<?php
/* @var $this UserPoliciesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'User Policies',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> User Policies</h1>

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
