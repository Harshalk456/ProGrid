<h3>Machines Depreciation Value Expressed in Euro</h3></br>
<div class="span10">
    <canvas id="machinesDepreciationValue"></canvas>
</div>

<script type="text/javascript">
    var machinesDepreciationLabels = <?php echo json_encode(array_keys($machinesDepreciation)); ?>;
	var machinesDepreciationData = <?php echo json_encode(array_values($machinesDepreciation)); ?>;
</script>
