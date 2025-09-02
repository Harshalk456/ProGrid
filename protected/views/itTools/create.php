<?php
/* @var $this ItToolsController */
/* @var $model ItTools */

$this->breadcrumbs = array(
	'IT Tools' => array('index'),
	'Create',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create IT Tool</h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>