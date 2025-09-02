<?php $this->breadcrumbs = array(
    'Capex Projects',
); ?>
<h1>Plants Reporting Status</h1>
<?php $this->menu = array(
    array('label' => 'CAPEX Projects', 'url' => ['index']),
    array('label' => 'Plants Status', 'url' => ['capexPlants']),
    array('label' => 'Projects Status and Approval', 'url' => ['createYearly']),
    array('label' => 'Add 5 years Report', 'url' => ['createFiveYears']),
); ?>

<!-- Filtering data according to division -->
<div class="pull-right capex-filter">
    <span><b>Filter by Divison </b></span>
    <?php 
        Pmp::createFilterButtons([
            'filter' => Plants::getDivisionsFilter(),
        ], ['filter' => $filter]);
    ?>
</div>
<?php
    // Defining success/error messages
    $successMessage = '<span class="alert alert-success">Has projects added</span>';
    $errorMessage = '<span class="alert alert-error">No projects added</span>';
?>
<!-- Displaying plant related data -->
<table class="table table-striped reporting-table">
    <colgroup>
        <col style="width:20%">
        <col style="width:20%">
        <col style="width:15%">
        <col style="width:20%">
        <col style="width:10%">
    </colgroup>
    <thead>
        <tr>
            <th>Plant Name</th>
            <th>Status</th>
            <th>Number of Projects</th>
            <th>Contact</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php 
        // Displaying data from CapexProjectsService
        foreach ($plantStatusData as $plantData):?>
            <tr>
                <td>
                <?php echo CHtml::link($plantData['plants'], array('/plants/view', 'id' => $plantData['plant_id'])); ?>
                </td>
                <td>
                    <?php echo ((int) $plantData['projectCount'] === 0) ? $errorMessage : $successMessage; ?>
                </td>
                <td>
                    <?php echo $plantData['projectCount']; ?>
                </td>
                <td>
                    <?php echo !empty($plantData['contacts']) ? $plantData['contacts'] : 'No contact'; ?>
                </td>
                <td>
                    <?php echo !empty($plantData['contacts']) ? '<a href="mailto:' . $plantData['contacts'] . '"><i class="icon-envelope"></i></a>' : '<i class=" icon-ban-circle"><i/>'; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
