<?php
/* @var $this UserSettingsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'User Settings',
];

$this->getMenu();
?>

<h1>User Settings</h1>

<?php $this->widget('bootstrap.widgets.TbListView', [
	'dataProvider' => $dataProvider,
	'template' => Ytk::paginationTemplate(),
	'itemView' => '_view',
]); ?>
