<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs = array(
	'Users' => ['index'],
	'Create',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create User</h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>