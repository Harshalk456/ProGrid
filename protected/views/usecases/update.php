<?php
/* @var $this UsecasesController */
/* @var $model Usecases */

$this->breadcrumbs = array(
	'Usecases' => ['index'],
	$model->name => array('view','id' => $model->usecases_id),
	'Update',
);

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update Usecases <?php echo $model->usecases_id; ?></h1>

<?php echo $this->renderPartial('_form',array('model' => $model)); ?>