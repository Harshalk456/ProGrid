<?php
//Allow only logged in users to see the breadcrumbs and menu
if (!Yii::app()->user->isGuest) {
    $this->breadcrumbs = array(
        'CAPEX' => ['index'],
        'Create Monthly Report',
    );

    $this->menu = array(
        array('label' => 'CAPEX Projects', 'url' => ['index']),
        array('label' => 'Plants Status', 'url' => ['capexPlants']),
        array('label' => 'Projects Status and Approval', 'url' => ['createYearly']),
        array('label' => 'Add 5 years Report', 'url' => ['createFiveYears']),
    );
}
?>

<h1>Create Monthly CAPEX Report</h1>

<?php $this->renderPartial('_formMonthly', array('model' => $model, 'capexBudgetModel' => $capexBudgetModel));?>
