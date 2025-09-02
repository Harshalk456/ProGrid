<?php
    $this->breadcrumbs = array(
        'CAPEX Budget' => ['index'],
        'Project #' . $model->capex_project_id => array('view', 'id' => $model->capex_project_id)
    );

    $this->menu = array(
        array('label' => 'CAPEX Projects', 'url' => ['index']),
        array('label' => 'Plants Status', 'url' => ['capexPlants']),
        array('label' => 'Projects Status and Approval', 'url' => ['createYearly']),
        array('label' => 'Add 5 years Report', 'url' => ['createFiveYears']),
        array('label' => 'Add Monthly Report', 'url' => array('createMonthly', 'id' => $model->capex_project_id), 'visible' => $model->approval_status === CapexProjectsService::CAPEX_STATUS_ACTIVE),
        array('label' => 'Update CAPEX Report', 'url' => array('update', 'id' => $model->capex_project_id)),
    );

    $capexProjectsService = new CapexProjectsService;
    $updateTitle = !empty($model->project_internal_id) ? (' - ' . $model->project_internal_id) : ''; ?>
<div>
    <h1 class="pull-left">Capex Project # <?php echo $model->capex_project_id . $updateTitle; ?></h1>
    <!-- showing the approval_status for the project -->
    <span class="approval-label pull-right label label-<?php echo $capexProjectsService->getCssClassForApprovalStatus($model->approval_status)?>">
        <?php echo ucfirst($model->approval_status);?>
    </span>
</div>

<div class="clearfix"></div>

<!-- if the project is not cancelled or not finished, we show the finish and cancel buttons -->
<?php if($model->approval_status !== CapexProjectsService::CAPEX_STATUS_CANCELLED && $model->approval_status !== CapexProjectsService::CAPEX_STATUS_FINISHED):?>
    <div class="pull-right capex-action-buttons">
        <span><b>Change project status: </b></span>
        <?php
        // Showing the cancel button
        echo CHtml::ajaxButton('Cancel', Yii::app()->createUrl('capexProjects/cancel', array('id' =>  $model->capex_project_id)),
            array(
                'name' => 'cancel-button',
                'type' => 'POST',
                'data' => '',
                'beforeSend' => 'function () {
                    return (confirm("If you cancel this project you will not be able to edit it anymore. Are you sure you want to cancel?")) ? true : false;
                }',
                'success' => 'function () {
                $(".capex-action-buttons").remove(),
                location.reload()
                }'
            ),
            ['class' => 'btn btn-small btn-danger capex-cancel'],
        );

        // Showing the finish button
        echo CHtml::ajaxButton('Finish', Yii::app()->createUrl('capexProjects/finish', array('id' =>  $model->capex_project_id)),
            array(
                'name' => 'finish-button',
                'type' => 'POST',
                'data' => '',
                'beforeSend' => 'function () {                    
                    return (confirm("Are you sure you want to mark this project as finished?")) ? true : false;
                }',
                'success' => 'function () {
                    $(".capex-action-buttons").remove(),
                    location.reload()
                }'
            ),
            ['class' => 'btn btn-small btn-success'],
        );?>
    </div>
<?php endif; ?>


<?php $this->widget('bootstrap.widgets.TbDetailView', array(
    'data' => $model,
    'attributes' => array(
        array(
            'label' => 'Plant Name',
            'type' => 'raw',
            'value' => function ($data) {
                return CHtml::link($data->plant->name, array('/plants/view', 'id' => $data->plant->id));
            },
        ),
        array(
            'label' => 'Capex Project Internal ID',
            'type' => 'raw',
            'value' => function ($data) {
                return !empty($data->project_internal_id) ? $data->project_internal_id : ' - ';
            },
        ),
        'project_description',
        array(
            'label' => 'Status',
            'value' => function ($data) {
                return CapexProjectsService::CAPEX_PROJECT_STATUS[$data->status];
            },
        ),
        array(
            'label' => 'Approval Status',
            'value' => function ($data) {
                return ucfirst($data->approval_status);
            }
        ),
        array(
            'label' => 'Category',
            'value' => function ($data) {
                return CapexProjectsService::CAPEX_PROJECT_CATEGORY[$data->category];
            },
        ),
        array(
            'label' => 'Eapproval number',
            'value' => function ($data) {
                return !empty($data->eapproval_number) ? $data->eapproval_number : 'No eapproval number set';
            },
        ),
        'project_volume',
        array(
            'label' => 'Area',
            'value' => function ($data) {
                return !empty($data->area) ? $data->area : 'No area set';
            },
        ),
        array(
            'label' => 'Cost Center',
            'value' => function ($data) {
                return !empty($data->cost_center) ? $data->cost_center : 'No cost center set';
            },
        ),
        array(
            'label' => 'Comment',
            'value' => function ($data) {
                return !empty($data->comment) ? $data->comment : '-';
            },
        ),
        array(
            'label' => 'Priority',
            'value' => function ($data) {
                return !empty($data->priority) ? $data->priority : 'No priority set';
            },
        ),
        "sum_estimate",
        'created_at',
        'updated_at',
    ),
));

if (!empty($model->documentation_url)) {
    // Showing the technical documentation URLs
    echo '<h4>Technical documentation links</h4>';
    $documentationUrls = json_decode($model->documentation_url, true);
    $counter = 1;

    foreach ($documentationUrls as $key => $documentationUrl) {
        if (!empty($documentationUrl)) {
            echo CHtml::link('Technical documentation URL ' . $counter, $documentationUrl) . '<br/>';
            $counter++;
        }
    }
}

// Showing the budget entries related to this project
$budgetEntries = CapexBudgets::model()->findAll('project_id = :project_id', array('project_id' => $model->capex_project_id));

if (!is_null($budgetEntries)): ?>
    <div class="detail-view-capex">
        <h4>Budget values for CAPEX project</h4>
        <table class="table table-striped reporting-table">
            <thead>
                <th>Month</th>
                <th>Year</th>
                <th>Actual</th>
                <th>Budgeted</th>
                <th>Estimated</th>
                <th>Commited</th>
            </thead>
            <tbody>
                <?php foreach ($budgetEntries as $budgetEntry): ?>
                    <tr>
                        <td><?php echo !empty($budgetEntry['month']) ? date('F', mktime(0, 0, 0, $budgetEntry['month'])) : '-'; ?></td>
                        <td><?php echo !empty($budgetEntry['year']) ? CHtml::decode($budgetEntry['year']) : '-' ; ?></td>
                        <td><?php echo !empty($budgetEntry['actual']) ? CHtml::decode($budgetEntry['actual']) : '-'; ?></td>
                        <td><?php echo !empty($budgetEntry['budgeted']) ? CHtml::decode($budgetEntry['budgeted']) : '-'; ?></td>
                        <td><?php echo !empty($budgetEntry['estimated']) ? CHtml::decode($budgetEntry['estimated']) : '-'; ?></td>
                        <td><?php echo !empty($budgetEntry['committed']) ? CHtml::decode($budgetEntry['committed']) : '-'; ?></td>
                    </tr>
                <?php endforeach;?>
            </tbody>
        </table>
    </div>
<?php endif;?>
