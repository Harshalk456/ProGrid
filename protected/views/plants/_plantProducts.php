<?php   
$dataProvider = new CActiveDataProvider('ProductPlants', array(
    'criteria' => array(
        'condition' => "plant_id='" . $model->id . "'",
    ),
    'pagination' => array(
        'pageSize' => 10,
    ),
));

$this->widget('bootstrap.widgets.TbGridView', array(
    'dataProvider' => $dataProvider,
    'type' => 'striped',
    'columns' => array(
        array(
            'name' => 'Product name',
            'value' => function ($data) {
                echo CHtml::link(CHtml::encode($data->product->name), array('products/view', 'id' => $data->product->id));
            },
        ),
        array(
            'name' => 'Quantity',
            'value' => function ($data) {
                echo $data->product->quantity;
            },
        ),
        array(
            'name' => 'Yearly booked hours',
            'value' => function ($data) {
                echo $data->product->yearly_booked_hours;
            },
        ),
    ),
));
?>
