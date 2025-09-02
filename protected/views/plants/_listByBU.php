<?php
/* @var $this PlantsController */
/* @var $dataProvider CActiveDataProvider */

?>

<div>
<table class="table table-striped table-view">
<thead><tr><td><b>BU</b></td><td><b>Division</b></td><td><b>Name</b></td></tr>
</thead>
<?php
    $bus = Plants::model()->findAll(Plants::filter("all", Plants::BU));
    foreach ($bus as $bu) {
        echo "<tr>";
        $icon = Pmp::getPlantsIconImg($bu->id, ['width' => 24]);
        echo CHtml::tag('td', [], " $icon ".CHtml::link($bu->name, ['plants/view', 'id' => $bu->id])." (".Plants::model()->count(Plants::filter($bu->name, Plants::plant)).")"); 
        echo CHtml::tag('td', [], CHtml::link($bu->getDivision()->name, ['plants/view', 'id' => $bu->getDivision()->id]));
        echo "<td>";
        foreach ($bu->children as $plant) 
            if ($plant->active == 1)
                echo CHtml::link($plant->name, ['plants/view', 'id' => $plant->id]).", "; 
        echo "</td></td>\n";
    } 
?>
</table>
</div>