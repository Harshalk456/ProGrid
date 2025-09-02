<?php
/* @var $this ItToolsController */
/* @var $model ItTools */

$this->breadcrumbs = array(
	'IT Tools' => array('index'),
	$model->name => array('view', 'id' => $model->id),
	'Update',
);

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update IT Tools <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>