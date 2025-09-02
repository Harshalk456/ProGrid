<h3>Number of Utilized Hours per Machines</h3></br>
<div class="span10">
    <canvas id="machinesUtilizedHours"></canvas>
</div>

<script type="text/javascript">
	var machinesUtilizedHoursLabels = <?php echo json_encode(array_keys($machinesUtilizedHours)); ?>;
	var machinesUtilizedHoursData = <?php echo json_encode(array_values($machinesUtilizedHours)); ?>;
</script>