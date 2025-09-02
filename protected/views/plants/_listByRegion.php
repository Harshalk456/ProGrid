<?php
/* @var $this PlantsController */
/* @var $dataProvider CActiveDataProvider */

?>

<div>
<table class="table table-striped table-view">
<thead><tr><td><b>Region</b></td><td><b>Plants</b></td></tr>
</thead>
<?php
    $regions = CHtml::listData(Plants::model()->findAll(array(
        'distinct' => true,	// remove double entries from the list
    )), 'region', 'region');    
    foreach ($regions as $region) {
        $plants = Plants::model()->active()->findAllByAttributes(['region' => $region, 'orga_level_id' => Plants::plant]);
        if (count($plants) == 0)
            continue;
        echo "<tr>";
        echo CHtml::tag('td',[], $region);
        echo "<td>";
        foreach ($plants as $plant) 
            echo CHtml::link($plant->name, array('plants/view','id' => $plant->id)).", "; 
        echo "</td></td>\n";
    } 
?>
</table>
</div>