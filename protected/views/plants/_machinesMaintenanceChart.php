<h3>Machines Average Yearly Maintenance Cost Expressed in Euro</h3></br>
<div class="span10">
    <canvas id="machinesMaintenanceValue"></canvas>
</div>

<script type="text/javascript">
    var machinesMaintenanceLabels = <?php echo json_encode(array_keys($machinesMaintenanceValue)); ?>;
	var machinesMaintenanceData = <?php echo json_encode(array_values($machinesMaintenanceValue)); ?>;
</script>