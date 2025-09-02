<h3>Capex Projects</h3>

<table class="table table-striped">
    <thead>
        <colgroup>
            <col style="width:15%">
            <col style="width:40%">
            <col style="width:10%">
            <col style="width:10%">
            <col style="width:10%">
        </colgroup>  
        <tr>
            <th><b>Project Id</b></th>
            <th><b>Description</b></th>
            <th><b>Total Estimated Value</b></th>
            <th><b>Approval Status</b></th>
            <th><b>Monthly Report</b></th>
        </tr>
    </thead>
    <?php foreach ($model->capex_projects as $capexProject): ?>
        <tr>
            <td><?php echo CHtml::link(CHtml::decode('Capex Project #' . $capexProject->capex_project_id), array('/capexProjects/view', 'id' => $capexProject->capex_project_id));?></td>
            <td><?php echo $capexProject->project_description; ?></td>
            <td><?php echo $capexProject->sum_estimate; ?></td>
            <td><b><?php echo $capexProject->approval_status; ?></b></td>
            <td><?php echo ($capexProject->approval_status === CapexProjectsService::CAPEX_STATUS_ACTIVE) ? CHtml::link('Add', array('/capexProjects/createMonthly', 'id' => (int)$capexProject->capex_project_id), ['class' => 'btn btn-small']) : '';?></td>
        </tr>
    <?php endforeach; ?>
</table>
