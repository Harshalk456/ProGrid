<?php
/* @var $this UserSettingsController */
/* @var $model UserSettings */

$this->breadcrumbs = [
	'User Settings' => ['index'],
	$model->user_settings_id => ['view', 'id' => $model->user_settings_id],
	'Update',
];

$this->getMenu($model);
?>

<h1>Update UserSettings <?php echo $model->user_settings_id; ?></h1>

<?php echo $this->renderPartial('_form', ['model' => $model]); ?>