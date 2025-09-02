<?php
/* @var $this PlantsController */
/* @var $dataProvider CActiveDataProvider */

?>

<table class="table table-view"><thead><tr>
<?php 
    // 1) get all division names
    $divisions = Plants::model()->findAll(Plants::filter("all", Plants::division));

    // create the header
    foreach ($divisions as $division) {
        $cnt = Plants::model()->count(Plants::filter($division->name, Plants::plant)->addColumnCondition(['purpose' => 'SPS']));
        $cnt2 = Plants::model()->count(Plants::filter($division->name, Plants::plant)->addColumnCondition(['purpose' => 'MPS']));
        $icon = Pmp::getPlantsIconImg($division->id);
        echo CHtml::tag('td', [], CHtml::tag('b', [], "$icon $division->name ($cnt+$cnt2)" ));
    }

    echo '</tr></thead><tbody><tr>';

    // local function to avoid code repeat
    function listPlants($plants) {
        foreach ($plants as $plant) {
            if ($plant->orga_level_id != Plants::plant)
                continue;
            echo Pmp::getPlantsIconImg($plant->id);
            echo CHtml::link($plant->name, array('plants/view', 'id' => $plant->id))."<br>\n";
        }        
    }

    // 2) loop through the divisions and list the plants with hyperlink
    foreach ($divisions as $division) {
        echo '<td style="vertical-align: top;" width=20%>';
        if ($division->id == 75) { // special handling of Farm Technologies as they have this hygiene BU
            $plants = Plants::model()->findAllByAttributes(['parent_plants_id' => 92, 'active' => 1]);
            listPlants($plants);
            echo "<h6>Hygiene</h6>";
            $plants = Plants::model()->findAllByAttributes(['parent_plants_id' => 98, 'active' => 1]);
            listPlants($plants);
        } else {    // other divisions but FT
            $plants = Plants::model()->findAll(Plants::filter($division->name, Plants::plant)->addColumnCondition(['purpose' => 'SPS']));
            listPlants($plants);
            $plants = Plants::model()->findAll(Plants::filter($division->name, Plants::plant)->addColumnCondition(['purpose' => 'MPS']));
            if (count($plants) > 0)
                echo CHtml::tag('h6', [], 'MPS');
            listPlants($plants);
        }
        echo "</td>\n";
    }
?>
</tr></tbody></table>