<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs = array(
	'Users' => ['index'],
	$model->username,
);

$this->getMenu($model);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> View User #<?php echo $model->id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'id',
		'username',
		[
			'name' => 'password',
			'visible' => UserIdentity::hasRole("superadmin"),	// we additionally double check that the password is only visible for superadmins
		],
		'email',
		'roleJson',
		'settings',
		[
			'label' => 'Invite User', 
			'type' => 'raw',
			'value' => function ($data) {
				return UserHelper::createInviteLink($data);
			},			
		]
	),
)); 

echo CHtml::tag('h2', [], 'Policies');

$this->widget('bootstrap.widgets.TbGridView', [
	'dataProvider' => new CActiveDataProvider('UserPolicies', ['criteria' => ['condition' => "user_id=$model->id"]]),
	'columns' => [
		'user_policies_id',
		'assets:array',
		'data:array',
		[
			'class' => 'bootstrap.widgets.TbButtonColumn',
			'viewButtonUrl' => 'Yii::app()->createUrl("/userPolicies/view", array("id" => $data->user_policies_id))',
			'deleteButtonUrl' => 'Yii::app()->createUrl("/userPolicies/delete", array("id" => $data->user_policies_id))',
			'updateButtonUrl' => 'Yii::app()->createUrl("/userPolicies/update", array("id" => $data->user_policies_id))',
		],
	],
]);

$this->widget('bootstrap.widgets.TbButton', [
	'label' => 'add Policy',
	'type' => 'primary',
	'url' => ['userpolicies/create', 'user_id' => $model->id],
]);
?>