<h3>Machines Age in Years to Date</h3></br>
<div class="span10">
    <canvas id="machinesAge"></canvas>
</div>

<script type="text/javascript">
    var machinesAgeLabels = <?php echo json_encode(array_keys($machinesAge)); ?>;
    var machinesAgeData = <?php echo json_encode(array_values($machinesAge)); ?>;
</script>