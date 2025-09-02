<?php
/* @var $this CapexProjectsController */
/* @var $model CapexProjects */

$this->breadcrumbs = array(
	'Capex Projects' => ['index'],
	'Project #' . $model->capex_project_id => array('view', 'id' => $model->capex_project_id),
	'Update',
);

$this->menu = array(
    array('label' => 'CAPEX Projects', 'url' => ['index']),
    array('label' => 'Plants Status', 'url' => ['capexPlants']),
    array('label' => 'Projects Status and Approval', 'url' => ['createYearly']),
    array('label' => 'Add 5 years Report', 'url' => ['createFiveYears']),
    array('label' => 'Add Monthly Report', 'url' => array('createMonthly', 'id' => $model->capex_project_id), 'visible' => $model->approval_status === CapexProjectsService::CAPEX_STATUS_ACTIVE),
);

$updateTitle = !empty($model->project_internal_id) ? (' - ' . $model->project_internal_id) : ''; ?>

<h1>Update Capex Project #<?php echo $model->capex_project_id . $updateTitle; ?></h1>

<?php $this->renderPartial('_updateForm', array('model' => $model, 'budgetEntries' => $budgetEntries, 'documentationUrls' => $documentationUrls)); ?>
