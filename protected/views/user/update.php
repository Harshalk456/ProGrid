<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs = array(
	'Users' => ['index'],
	$model->id => array('view','id' => $model->id),
	'Update',
);

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update User <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>