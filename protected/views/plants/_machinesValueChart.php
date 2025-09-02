<h3>Machines Value as Expressed by Original CAPEX Value</h3></br>
<div class="span10">
    <canvas id="machinesCapexValue"></canvas>
</div>

<script type="text/javascript">
    var machinesCapexValueLabels = <?php echo json_encode(array_keys($machinesCapexValue)); ?>;
	var machinesCapexValueData = <?php echo json_encode(array_values($machinesCapexValue)); ?>;
</script>