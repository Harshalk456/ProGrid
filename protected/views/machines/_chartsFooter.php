<div class="span12">
        <canvas id="machinesCharts"></canvas>
    </div>
</div>

<script type="text/javascript">
    var filteredMachinesLabel = <?php echo json_encode(array_column($machinesForChart, 'machine_name')); ?>;
	var filteredMachinesAvgMaintenanceCost = <?php echo json_encode(array_column($machinesForChart, 'avg_yearly_maintenance_cost')); ?>;
	var filteredMachinesAge = <?php echo json_encode(array_column($machinesForChart, 'fabrication_year')); ?>;    
</script>

<script src="js/machines/machineIndexCharts.js"></script>
