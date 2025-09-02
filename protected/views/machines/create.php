<?php
/* @var $this MachinesController */
/* @var $model Machines */

    //Allow only logged in users to see the breadcrumbs and menu
    if (!Yii::app()->user->isGuest) {
        $this->breadcrumbs = array(
            'Machines' => ['index'],
            'Create',
        );

        $this->menu = array(
            array('label' => 'Create Machine', 'url' => ['create']),
            array('label' => 'List Machines', 'url' => ['index']),
            array('label' => 'Manage Machines', 'url' => ['admin']),
            array('label' => 'Machines Charts', 'url' => ['technicalCharts']),
        );
    }
?>

<h1><?php echo Pmp::getModelIconImg($this)." Add a new Machine"; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model, 'machineDetailsModel' => $machineDetailsModel));?>
