<?php
/* @var $this PlantsController */
/* @var $dataProvider CActiveDataProvider */

?>

<?php
    $order_type = Plants::getOrderTypes();
    $cost_level = Plants::getCostLevelTypes();
?>

<table class="table table-striped table-view">
<thead><tr><td></td>
<?php foreach ($cost_level as $ct) echo CHtml::tag('td', [], "<b>$ct</b>"); ?>
</tr>
</thead>

<?php
    // fill a matrix structure table with the name of the factories
    foreach ($order_type as $ot) {
    echo '<tr>';
    echo CHtml::tag('td', [], "<b>$ot</b>");
        foreach ($cost_level as $cl) {
            echo '<td>';
            $items = CHtml::listData(Plants::model()->active()->findAllByAttributes(['order_type' => $ot, 'cost_level' => $cl]), 'id', 'name');
            $sep = "";
            foreach ($items as $id => $plant) {
                echo $sep.CHtml::link($plant, array('plants/view', 'id' => $id));
                $sep = ", ";
            }
            echo "</td>";
        }
        echo '</tr>';
    }
?>
</table>

Categorize plants by Order Processing Type and Cost Level.