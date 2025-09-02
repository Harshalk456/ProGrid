<h3>Yearly Booked Hours Overview in Tech-Matrix</h3></br>
<div class="span10">
    <canvas id="productsYearlyHours"></canvas>
</div>

<script type="text/javascript">
    var productYearlyHoursLabels = <?php echo json_encode(array_keys($productYearlyHours)); ?>;
    var productYearlyHoursData = <?php echo json_encode(array_values($productYearlyHours)); ?>;
</script>
