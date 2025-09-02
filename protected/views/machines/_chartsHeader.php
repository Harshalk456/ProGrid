<?php
    $this->breadcrumbs = array(
        'Machines' => ['index'],
        'Machines Charts',
    );
    // load plugin required for this page
    Yii::app()->ytk->register('chartjs');
?>

<div class="row-fluid">
    <h1 class="span6"><?php echo Pmp::getModelIconImg($this); ?> Machines Charts</h1>

    <div class="pull-right">
        <?php $this->widget('bootstrap.widgets.TbButtonGroup', array(
            'size' => 'small',
            'type' => 'null',
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => array(
                array('label' => 'Technical Chart', 'url' => ['machines/technicalCharts'], 'htmlOptions' => ['class' => $this->getAction()->getId() === 'technicalCharts' ?  'disabled': '']),
                array('label' => 'Operational Chart', 'url' => ['machines/operationalCharts'], 'htmlOptions' => ['class' => $this->getAction()->getId() === 'operationalCharts' ?  'disabled': '']), 
            ),
        ));?>
    </div>
</div>

<div class="row-fluid">
    <div class="chart span6" style="position:static;">
        <h3>CAPEX Machines value / Division</h3>
        <?php 
            $machinesCapexPerDivision = $machinesService->getMachineValuePerDivision('original_capex');

            foreach ($machinesCapexPerDivision as $key => $machine) {
                echo '<p class="span3"><b>' . $key . '</b></br>' . Yii::app()->format->formatEur($machine) . '</p>';
            } 
        ?>
    </div>

    <div class="chart span6" style="position:static;">
        <h3>Machines Maintenance cost / Division</h3>
        <?php 
            $maintenanceCostPerDivision = $machinesService->getMachineValuePerDivision('avg_yearly_maintenance_cost');
        
            foreach ($maintenanceCostPerDivision as $key => $cost) {
                echo '<p class="span3"><b>' . $key . '</b></br> ' . Yii::app()->format->formatEur($cost) . '</p>';
            } 
        ?>
    </div>
</div><br>
<div class="row-fluid">
    <div class="chart span6" style="position:static;">
        <h3>Amount of remaining booked value / Division</h3>
        <?php
            $bookedValuePerDivision = $machinesService->getMachineValuePerDivision('remaining_booked_value');
        
            foreach ($bookedValuePerDivision as $key => $bookedValue) {
                echo '<p class="span3"><b>' . $key . '</b></br> ' . Yii::app()->format->formatEur($bookedValue) . '</p>';
            } 
        ?>
    </div>
    <div class="chart span6" style="position:static;">
        <h3>Total number of machines / Division</h3>
        <?php
            $machinesPerDivsion = $machinesService->getMachinesCountPerDivision();
                
            foreach ($machinesPerDivsion as $key => $machineCount) {
                echo '<p class="span3"><b>' . $key . '</b></br> ' . $machineCount . '</p>';
            } 
        ?>
    </div>
</div>
