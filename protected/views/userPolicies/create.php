<?php
/* @var $this UserPoliciesController */
/* @var $model UserPolicies */

$this->breadcrumbs = array(
	'User Policies' => ['index'],
	'Create',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Create User Policy</h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>