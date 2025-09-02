<h3>IT Landscape</h3>

<?php
$dataProvider = new CActiveDataProvider('ItTools', array(
    'criteria' => array(
        'condition' => "plants_id='" . $model->id . "'",
    ),
    'pagination' => array(
        'pageSize' => 10,
    ),
));

$this->widget('bootstrap.widgets.TbGridView', array(
    'dataProvider' => $dataProvider,
    'type' => 'striped',
    'columns' => array(
        'name',
        'longname',
        'category',
        array(
            'name' => 'ERP Integration',
            'value' => function ($data) {
                echo $data->erp_connected == 2 ? "ERP integrated" : "stand alone";
            },
        ),

    ),
));
