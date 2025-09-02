<?php
/* @var $this UsecasesUsecasesController */
/* @var $model UsecasesUsecases */

$this->breadcrumbs = array(
	'Usecase Relation' => ['index'],
	'Create',
);

$this->menu = array(
	array('label' => 'List Usecase Relations', 'url' => ['index']),
	array('label' => 'Manage Usecase Relations', 'url' => ['admin']),
);
?>

<h1>Create Usecase Relation</h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>