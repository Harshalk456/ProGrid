<?php
/* @var $this UserSettingsController */
/* @var $model UserSettings */

$this->breadcrumbs = [
	'User Settings' => ['index'],
	$model->user_settings_id,
];

$this->getMenu($model);
?>

<h1>View UserSettings #<?php echo $model->user_settings_id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', [
	'data' => $model,
	'attributes' => [
		'user_settings_id',
		'user_id',
		'category',
		'settings:array',
	],
]); ?>
