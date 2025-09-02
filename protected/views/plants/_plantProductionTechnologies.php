<?php  
$dataProvider = new CArrayDataProvider($plantData, ['keyField' => 'production_technology_id']);

$this->widget('bootstrap.widgets.TbGridView', array(
    'dataProvider' => $dataProvider,
    'type' => 'striped',
    'columns' => array(
        array(
            'name' => 'Activity name',
            'value' => function($plantData){
                return $plantData['activity_name'];
            },
        ),
        array(
            'name' => 'Booked hours for activity',
            'value' => function($plantData){
                return $plantData['total_booked_hours'];
            },
        ),
    )
));
?>
