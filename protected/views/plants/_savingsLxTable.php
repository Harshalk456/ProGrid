<?php
/* @var */
/* @var */
?>

<div class="overflow">
<table class="table table-striped">
<thead><tr>
<?php 
	$columnHeader[] = "DoI5/Target";
	foreach ($columnHeader as $header) { 
        echo CHtml::tag('th', ['style' => 'text-align: right;'], $header); 
    } 
?>
</tr></thead><tbody>
<?php 
	// render the table body with the nested array division and col_header
	
	// compute the sum of columns
	$sum_row = array_fill(0, 7, 0);

	foreach ($division as $i => $d) {
		// make "empty columns" less visisble
		if ($d[1]<=0.0 && $showempty==0)
			continue;
		if ($d[1]<=0.0) {
			echo '<tr class="muted">';
		}
		else
			echo "<tr>";
		// div mode
		$link = $i;
		$plant = Plants::model()->findByAttributes(['name' => $i]);
		if ($group === 'division') 
			$link = CHtml::link("$i", $urlHelper(['scope' => $plant->id, 'group' => 'plant'])); 
		if ($group === 'BU') 
			$link = CHtml::link("$i", $urlHelper(['scope' => $plant->id, 'group' => 'plant'])); 
		if ($group === 'plant') 
			$link = CHtml::link("$i", $urlHelper(['scope' => $plant->id, 'group' => 'plant'])); 
		echo CHtml::tag('td', [], $link);

		foreach ($d as $c)
			echo CHtml::tag('td', ['style' => 'text-align: right;'], number_format($c, 2));
		// add custom column for computed achievement rate
		if ($d[0] > 0 && $group != "tag")
			echo CHtml::tag('td', ['style' => 'text-align: right;'], number_format($d[6]/$d[0]*100, 2)." %");
		else
			echo CHtml::tag('td', ['style' => 'text-align: right;'], "N/A");

		// compute the sum of the number columns
		for ($i=0; $i<7; $i++)
			$sum_row[$i] += $d[$i];
		echo "</tr>";
	}
	echo '<tr><td><b>Total</b></td>';
	foreach ($sum_row as $c) 
		echo CHtml::tag('td', ['style' => 'text-align: right; font-weight: bold;'], number_format($c, 2));
?>
</tr></tbody></table>
</div>
