<?php
    $dataProvider = new CActiveDataProvider('Machines', [
        'criteria' => [
            'condition' => "plant_id='" . $model->id . "'",
        ],
        'pagination' => [
            'pageSize' => 10,
        ],
    ]);

    $this->widget('bootstrap.widgets.TbGridView', array(
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'columns' => array(
            array(
                'name' => 'Machine name',
                'value' => function ($data) {
                    echo CHtml::link(CHtml::encode($data->machine_name), array('machines/view', 'id' => $data->machine_id));
                },
            ),
            array(
                'name' => 'Fabrication year',
                'value' => function ($data) {
                    echo $data->fabrication_year;
                },
            ),
            'control_type',
            array(
                'name' => 'Original CAPEX Value',
                'value' => function ($data) {
                    echo $data->original_capex . ' ' . Machines::model()::SYMBOL_CURRENCY_EURO;
                },
            ),
        ),
        'pager' => array(
            'class' => 'bootstrap.widgets.TbPager',
            'displayFirstAndLast' => true,
        ), 
    ));
?>