<?php
/* @var $this PlantsController */
/* @var $model Plants */

    // allow only logged in users to see the menu and the breadcrumbs
    if (!Yii::app()->user->isGuest) {
        $this->breadcrumbs = array(
            'Plants' => ['index'],
            'Create',
        );
        
        $this->getMenu();
    }
?>

<h1><?php echo Pmp::getModelIconImg($this)." Create Plant"; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model));?>