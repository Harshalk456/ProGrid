<?php
//Allow only logged in users to see the breadcrumbs and menu
if (!Yii::app()->user->isGuest) {
    $this->breadcrumbs = array(
        'CAPEX' => ['index'],
        'Projects Status and Approval',
    );

    $this->menu = array(
        array('label' => 'CAPEX Projects', 'url' => ['index']),
        array('label' => 'Plants Status', 'url' => ['capexPlants']),
        array('label' => 'Projects Status and Approval', 'url' => ['createYearly']),
        array('label' => 'Add 5 years Report', 'url' => ['createFiveYears']),
    );    
} ?>

<h1>Projects Status and Approval</h1>
<!-- Filtering data according to division -->
<div class="capex-filter">
    <div><b>Filter by Approval Status:</b></div>
    <?php 
        //Due to styling reasons, we show the filter in 2 subgroups
        $this->widget('bootstrap.widgets.TbButtonGroup', array(
            'size' => 'mini',
            'type' => 'null',
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => array(
                array('label' => 'All', 'url' => ['capexProjects/approvalFilter', 'filter' => 'all'], 'htmlOptions' => $filter === 'all' ? ['class' => 'disabled'] : []),
                array('label' => 'Pending', 'url' => array('capexProjects/approvalFilter', 'filter' => CapexProjectsService ::CAPEX_STATUS_PENDING), 'htmlOptions' => $filter === CapexProjectsService ::CAPEX_STATUS_PENDING ? ['class' => 'disabled'] : []),
                array('label' => 'Documentation Available', 'url' => array('capexProjects/approvalFilter', 'filter' => CapexProjectsService ::CAPEX_STATUS_DOCUMENTATION_READY), 'htmlOptions' => $filter === CapexProjectsService ::CAPEX_STATUS_DOCUMENTATION_READY ? ['class' => 'disabled'] : []),
                array('label' => 'Documentation Revision', 'url' => array('capexProjects/approvalFilter', 'filter' => CapexProjectsService ::CAPEX_STATUS_DOCUMENTATION_REVISION), 'htmlOptions' => $filter === CapexProjectsService ::CAPEX_STATUS_DOCUMENTATION_REVISION ? ['class' => 'disabled'] : []),
                ),
        ));

        $this->widget('bootstrap.widgets.TbButtonGroup', array(
            'size' => 'mini',
            'type' => 'null',
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => array(
                array('label' => 'Eapproval Ready', 'url' => array('capexProjects/approvalFilter', 'filter' => CapexProjectsService ::CAPEX_STATUS_EAPPROVAL_READY), 'htmlOptions' => $filter === CapexProjectsService ::CAPEX_STATUS_EAPPROVAL_READY ? ['class' => 'disabled'] : []),
                array('label' => 'Active', 'url' => array('capexProjects/approvalFilter', 'filter' => CapexProjectsService ::CAPEX_STATUS_ACTIVE), 'htmlOptions' => $filter === CapexProjectsService ::CAPEX_STATUS_ACTIVE ? ['class' => 'disabled'] : []),
                array('label' => 'Cancelled', 'url' => array('capexProjects/approvalFilter', 'filter' => CapexProjectsService ::CAPEX_STATUS_CANCELLED), 'htmlOptions' => $filter === CapexProjectsService ::CAPEX_STATUS_CANCELLED ? ['class' => 'disabled'] : []),
                array('label' => 'Finished', 'url' => array('capexProjects/approvalFilter', 'filter' => CapexProjectsService ::CAPEX_STATUS_FINISHED), 'htmlOptions' => $filter === CapexProjectsService ::CAPEX_STATUS_FINISHED ? ['class' => 'disabled'] : []),
                ),
        ));
    ?>
</div>
<?php $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'capex-yearly-grid',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'htmlOptions' => ['class' => 'reporting-table'],
        'columns' => array(
            array(
                'name' => 'Plant Name',
                'type' => 'raw',
                'value' => function ($data) {
                    return CHtml::link($data->plant->name, array('/plants/view', 'id' => $data->plant->id));
                },
            ),
            array(
                'name' => 'Project Number',
                'type' => 'raw',
                'value' => function ($data) {
                    return CHtml::link('Capex Project #' . $data['capex_project_id'], array('/capexProjects/view', 'id' => $data['capex_project_id']));
                },
            ),
            array(
                'name' => 'Eapproval Number',
                'value' => function ($data) {
                    return isset($data['eapproval_number']) ? $data['eapproval_number'] : '-';
                }
            ),
            array(
                'name' => 'Approval Status',
                'type' => 'raw',
                'value' => ['CapexProjectsService', 'displayApprovalStatusLabel'],
            ),
            array(
                'name' => 'Contact',
                'type' => 'raw',
                'value' => ['CapexProjectsService', 'displayPlantContactGrid'],
            ),
            array(
                'name' => 'Operations',
                'type' => 'raw',
                'value' => ['CapexProjectsService', 'displayApprovalButton'],
            ),
        ),
        'pager' => array(
            'class' => 'bootstrap.widgets.TbPager',
            'displayFirstAndLast' => true,
        ), 
    )); ?>
<div class="clearfix"></div>
<h5 data-toggle="collapse" data-target="#approval-status-info">Understanding approval statuses <i class="icon-chevron-down"></i></h5>
<div id="approval-status-info" class="collapse">
    <table class="table table-striped reporting-table">
        <colgroup>
            <col style="width:20%">
            <col style="width:80%">
        </colgroup>  
        <thead>
            <th>Status</th>
            <th>Description</th>
        </thead>
        <tbody>
            <tr>
                <td><span class="label label-success">pending</span></td>
                <td><p>First stage of the approval process. The CAPEX project is awaiting for first approval.</p></td>
            </tr>                     
            <tr>
                <td><span class="label label-success">documentation ready</span></td>
                <td><p>The project was reviewed and approved by controlling. The project contains technical documentation available.</p></td>
            </tr>
            <tr>
                <td><span class="label label-warning">documenation revision</span></td>
                <td>
                    <p>The project was reviewed and approved by controlling. The project needs to have technical documentation added.</p>
                    <p>Or, the technical documentation submitted was rejected. New documentation needs to be added and project must be reviewed by GP Strategy team.</p>
                </td>
            </tr>            
            <tr>
                <td><span class="label label-success">eapproval ready</span></td>
                <td><p>The technical documentation was approved and the project needs to have the eapproval number added.</p></td>
            </tr>            
            <tr>
                <td><span class="label label-success">active</span></td>
                <td><p>The project has an eapproval number and reporting is done monthly.</p></td>
            </tr>            
            <tr>
                <td><span class="label label-important"><?php echo CapexProjectsService::CAPEX_STATUS_CANCELLED; ?></span></td>
                <td><p>The project was cancelled.</p></td>
            </tr>            
            <tr>
                <td><span class="label label-success"><?php echo CapexProjectsService::CAPEX_STATUS_FINISHED; ?></span></td>
                <td><p>The project was finished.</p></td>
            </tr>
        </tbody>
    </table>
</div>
