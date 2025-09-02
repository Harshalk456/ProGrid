<?php
// Render the saving five saving widgets: we need six parameters
//    $scope_title (1. widget)
//    $scope_subtitle (1. widget)
//    $project_cnt     (2. widget)
//    $plan, $realize  (3. widget)
//    $total_saving    (4. widget)
//    $year            (4. widget)
//    $saving_target   (5. widget)
?>

<div class="row-fluid">
  <div class="span2 offset1 chart site-charter-chart" style="position:static; height:130px;">
	<h3><?php echo $scope_title;?></h3>
    <p><?php echo $scope_subtitle;?></p>
  </div>

  <div class="span2 chart site-charter-chart" style="position:static; height:130px;">
	<h3><?php echo $project_cnt; ?></h3>
    <p>Projects</p>
  </div>

  <div class="span2 chart site-charter-chart" style="position:static; height:130px;">
	<h3><?php echo number_format($validated_savings, 2); ?> €</h3>
    <p>DoI5 Savings with Approval</p>
  </div>

  <div class="span2 chart site-charter-chart" style="position:static; height:130px;">
	<h3><?php 
		echo number_format($total_saving,2);
	?> €</h3>
    <p>Total Saving Potential <?php echo $year;?></p>
  </div>

  <div class="span2 chart site-charter-chart" style="position:static; height:130px;">
	<h3><?php 
		echo number_format($saving_target,2);
	?> €</h3>
    <p>Saving Target <?php echo $year;?></p>
  </div>
</div>