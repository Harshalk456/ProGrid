<?php
/* @var $this ImplementationsController */
/* @var $model Implementations */

$this->breadcrumbs = array(
	'Implementations' => ['index'],
	$model->name => array('view','id' => $model->implementations_id),
	'Update',
);

$this->getMenu($model);?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update Implementations <?php echo $model->implementations_id; ?></h1>

<?php echo $this->renderPartial('_form',array('model' => $model, 'planning_mode' => false)); ?>