<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	$model->name => array('view','id' => $model->id),
	'Update',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getPlantsIconImg($model->id)." Update Plant $model->name"; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>