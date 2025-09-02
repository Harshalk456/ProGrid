<?php
/* @var $this ProjectsController */
/* @var $model Projects */

$this->breadcrumbs = array(
	'Projects' => ['index'],
	$model->name => array('view','id' => $model->id),
	'Update',
);

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update Project <?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>