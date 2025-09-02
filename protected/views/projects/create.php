<?php
/* @var $this ProjectsController */
/* @var $model Projects */

	// allow only logged in users to see the menu and the breadcrumbs
	if (!Yii::app()->user->isGuest) {
		$this->breadcrumbs = array(
			'Projects' => ['index'],
			'Create',
		);

		$this->getMenu();
	}
?>

<h1><?php echo Pmp::getModelIconImg($this)." Project"; ?> Create Projects</h1>

<?php $this->renderPartial('_form', array('model' => $model)); ?>