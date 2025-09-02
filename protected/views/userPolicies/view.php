<?php
/* @var $this UserPoliciesController */
/* @var $model UserPolicies */

$this->breadcrumbs = array(
	'User Policies' => ['index'],
	$model->user_policies_id,
);

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> View User Policy #<?php echo $model->user_policies_id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'user_policies_id',
		'user:linkview:username',
		'assets:array',
		'data:array',
	),
)); ?>
