<h3>Quantity Overview in Tech-Matrix</h3></br>
<div class="span10">
    <canvas id="productsQuantities"></canvas>
</div>

<script type="text/javascript">
    var productQuantitiesLabels = <?php echo json_encode(array_keys($productQuantities)); ?>;
    var productQuantitiesData = <?php echo json_encode(array_values($productQuantities)); ?>;
</script>
