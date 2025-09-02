<?php
/* @var $this UserPoliciesController */
/* @var $model UserPolicies */

$this->breadcrumbs = array(
	'User Policies' => ['index'],
	$model->user_policies_id => array('view', 'id' => $model->user_policies_id),
	'Update',
);

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Update User Policy <?php echo $model->user_policies_id; ?></h1>

<?php echo $this->renderPartial('_form', array('model' => $model)); ?>