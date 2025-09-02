<?php
/* @var $this UserSettingsController */
/* @var $model UserSettings */

$this->breadcrumbs = [
	'User Settings' => ['index'],
	'Create',
];

$this->getMenu();
?>

<h1>Create UserSettings</h1>

<?php echo $this->renderPartial('_form', ['model' => $model]); ?>