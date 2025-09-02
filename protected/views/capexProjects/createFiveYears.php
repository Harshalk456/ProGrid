<?php
//Allow only logged in users to see the breadcrumbs and menu
if (!Yii::app()->user->isGuest) {
    $this->breadcrumbs = array(
        'CAPEX' => ['index'],
        'Create Five Years Report',
    );

    $this->menu = array(
        array('label' => 'CAPEX Projects', 'url' => ['index']),
        array('label' => 'Plants Status', 'url' => ['capexPlants']),
        array('label' => 'Projects Status and Approval', 'url' => ['createYearly']),
        array('label' => 'Add 5 years Report', 'url' => ['createFiveYears']),
    );
}
?>

<h1>Create Five Years CAPEX Report</h1>

<?php $this->renderPartial('_formYearly', array('model' => $model, 'capexBudgetModel' => $capexBudgetModel));?>
